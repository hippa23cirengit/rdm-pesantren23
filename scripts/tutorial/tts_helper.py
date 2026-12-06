import asyncio
import hashlib
import json
import os
import re
import subprocess
import sys
import wave
from pathlib import Path

import edge_tts
import imageio_ffmpeg


SAMPLE_RATE = 48000
CHANNELS = 1
BYTES_PER_SAMPLE = 2


def get_ffmpeg_exe() -> str:
    env_ff = os.environ.get("RDM_FFMPEG")
    if env_ff and Path(env_ff).is_file():
        return env_ff
    return imageio_ffmpeg.get_ffmpeg_exe()


def measure_duration_ms(mp3_path: Path, ffmpeg_exe: str) -> int:
    proc = subprocess.run(
        [ffmpeg_exe, "-i", str(mp3_path), "-f", "null", "-"],
        capture_output=True,
        text=True,
        encoding="utf-8",
        errors="replace",
        check=False,
    )
    matches = re.findall(r"Duration:\s*(\d+):(\d+):(\d+(?:\.\d+)?)", proc.stderr)
    if matches:
        hrs, mins, secs = matches[-1]
        return max(300, int(round((int(hrs) * 3600 + int(mins) * 60 + float(secs)) * 1000)))
    # Fallback jika metadata durasi tidak terbaca: ukur dari PCM hasil decode
    pcm = decode_mp3_to_pcm(mp3_path, ffmpeg_exe)
    return max(300, int(round((len(pcm) / (SAMPLE_RATE * CHANNELS * BYTES_PER_SAMPLE)) * 1000)))


def decode_mp3_to_pcm(mp3_path: Path, ffmpeg_exe: str) -> bytes:
    proc = subprocess.run(
        [
            ffmpeg_exe,
            "-y",
            "-i",
            str(mp3_path),
            "-vn",
            "-ac",
            str(CHANNELS),
            "-ar",
            str(SAMPLE_RATE),
            "-f",
            "s16le",
            "pipe:1",
        ],
        capture_output=True,
        check=True,
    )
    return proc.stdout


async def synth_all(segments: list[dict], out_dir: Path, voice: str, rate: str) -> dict:
    out_dir.mkdir(parents=True, exist_ok=True)
    ffmpeg_exe = get_ffmpeg_exe()
    sem = asyncio.Semaphore(5)

    async def synth_one(seg: dict) -> tuple[str, dict]:
        seg_id = seg["id"]
        text = seg["text"].strip()
        seg_voice = seg.get("voice", voice)
        seg_rate = seg.get("rate", rate)
        digest = hashlib.sha1(f"{seg_voice}|{seg_rate}|{text}".encode("utf-8")).hexdigest()[:12]
        mp3_path = out_dir / f"{seg_id}-{digest}.mp3"

        if not mp3_path.exists() or mp3_path.stat().st_size == 0:
            async with sem:
                comm = edge_tts.Communicate(text=text, voice=seg_voice, rate=seg_rate)
                await comm.save(str(mp3_path))

        duration_ms = measure_duration_ms(mp3_path, ffmpeg_exe)
        return seg_id, {
            "path": str(mp3_path),
            "durationMs": duration_ms,
            "text": text,
        }

    results = await asyncio.gather(*(synth_one(s) for s in segments))
    return dict(results)


def build_wav_from_timeline(timeline: list[dict], total_duration_ms: int, wav_path: Path, ffmpeg_exe: str) -> None:
    total_samples = max(
        SAMPLE_RATE,
        int(round((total_duration_ms / 1000.0) * SAMPLE_RATE)) + SAMPLE_RATE,
    )
    mix_buf = bytearray(total_samples * CHANNELS * BYTES_PER_SAMPLE)
    mv = memoryview(mix_buf).cast("h")

    for item in timeline:
        mp3_path = Path(item["audioPath"])
        if not mp3_path.is_file():
            continue
        start_sample = max(0, int(round((float(item["startMs"]) / 1000.0) * SAMPLE_RATE)))
        pcm_bytes = decode_mp3_to_pcm(mp3_path, ffmpeg_exe)
        # Trim ke panjang genap BYTES_PER_SAMPLE
        valid_len = len(pcm_bytes) - (len(pcm_bytes) % BYTES_PER_SAMPLE)
        clip_samples = memoryview(pcm_bytes[:valid_len]).cast("h")

        limit = min(len(clip_samples), len(mv) - start_sample)
        for i in range(limit):
            combined = mv[start_sample + i] + clip_samples[i]
            if combined > 32767:
                combined = 32767
            elif combined < -32768:
                combined = -32768
            mv[start_sample + i] = combined

    wav_path.parent.mkdir(parents=True, exist_ok=True)
    with wave.open(str(wav_path), "wb") as wf:
        wf.setnchannels(CHANNELS)
        wf.setsampwidth(BYTES_PER_SAMPLE)
        wf.setframerate(SAMPLE_RATE)
        wf.writeframes(mix_buf)


def get_video_duration_ms(video_path: Path, ffmpeg_exe: str) -> int:
    proc = subprocess.run(
        [ffmpeg_exe, "-i", str(video_path), "-f", "null", "-"],
        capture_output=True,
        text=True,
        encoding="utf-8",
        errors="replace",
        check=False,
    )
    matches = re.findall(r"Duration:\s*(\d+):(\d+):(\d+(?:\.\d+)?)", proc.stderr)
    if matches:
        hrs, mins, secs = matches[-1]
        return max(1000, int(round((int(hrs) * 3600 + int(mins) * 60 + float(secs)) * 1000)))
    return 60000


def cmd_synth(args: list[str]) -> None:
    manifest_in = Path(args[0])
    out_dir = Path(args[1])
    manifest_out = Path(args[2])
    voice = args[3] if len(args) > 3 else "id-ID-GadisNeural"
    rate = args[4] if len(args) > 4 else "+6%"

    segments = json.loads(manifest_in.read_text(encoding="utf-8"))
    result = asyncio.run(synth_all(segments, out_dir, voice, rate))
    manifest_out.parent.mkdir(parents=True, exist_ok=True)
    manifest_out.write_text(json.dumps(result, ensure_ascii=False, indent=2), encoding="utf-8")


def cmd_mux(args: list[str]) -> None:
    video_path = Path(args[0])
    timeline_path = Path(args[1])
    output_mp4 = Path(args[2])
    ffmpeg_exe = get_ffmpeg_exe()

    timeline = json.loads(timeline_path.read_text(encoding="utf-8"))
    video_ms = get_video_duration_ms(video_path, ffmpeg_exe)
    last_audio_ms = max((int(item["startMs"]) + int(item["durationMs"]) for item in timeline), default=0)
    total_ms = max(video_ms, last_audio_ms + 400)

    wav_path = timeline_path.with_suffix(".wav")
    build_wav_from_timeline(timeline, total_ms, wav_path, ffmpeg_exe)

    output_mp4.parent.mkdir(parents=True, exist_ok=True)
    subprocess.run(
        [
            ffmpeg_exe,
            "-y",
            "-i",
            str(video_path),
            "-i",
            str(wav_path),
            "-c:v",
            "libx264",
            "-preset",
            "medium",
            "-crf",
            "20",
            "-pix_fmt",
            "yuv420p",
            "-c:a",
            "aac",
            "-b:a",
            "160k",
            "-movflags",
            "+faststart",
            "-shortest",
            str(output_mp4),
        ],
        check=True,
    )


def cmd_concat(args: list[str]) -> None:
    output_mp4 = Path(args[0])
    inputs = [Path(p) for p in args[1:]]
    ffmpeg_exe = get_ffmpeg_exe()

    list_file = output_mp4.with_suffix(".concat.txt")
    list_file.write_text(
        "\n".join(f"file '{str(p.resolve()).replace(chr(39), chr(39) + chr(92) + chr(39) + chr(39))}'" for p in inputs),
        encoding="utf-8",
    )
    try:
        output_mp4.parent.mkdir(parents=True, exist_ok=True)
        subprocess.run(
            [
                ffmpeg_exe,
                "-y",
                "-f",
                "concat",
                "-safe",
                "0",
                "-i",
                str(list_file),
                "-c",
                "copy",
                "-movflags",
                "+faststart",
                str(output_mp4),
            ],
            check=True,
        )
    finally:
        list_file.unlink(missing_ok=True)


if __name__ == "__main__":
    cmd = sys.argv[1]
    if cmd == "synth":
        cmd_synth(sys.argv[2:])
    elif cmd == "mux":
        cmd_mux(sys.argv[2:])
    elif cmd == "concat":
        cmd_concat(sys.argv[2:])
    else:
        raise SystemExit(f"Perintah tidak dikenal: {cmd}")
