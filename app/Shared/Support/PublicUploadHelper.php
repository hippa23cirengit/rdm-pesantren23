<?php

namespace App\Shared\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PublicUploadHelper
{
    /**
     * Simpan file unggahan ke disk public dengan fallback getPathname() bila realpath() gagal.
     */
    public static function store(string $directory, UploadedFile $file): ?string
    {
        $realPath = $file->getRealPath();
        $sourcePath = (is_string($realPath) && $realPath !== '') ? $realPath : $file->getPathname();

        if (! is_string($sourcePath) || $sourcePath === '' || ! is_file($sourcePath)) {
            return null;
        }

        // Kirim path string agar FilesystemAdapter tidak memanggil getRealPath() ulang yang bisa mengembalikan false pada temp dir terbatas.
        $storedPath = Storage::disk('public')->putFileAs($directory, $sourcePath, $file->hashName());

        return is_string($storedPath) && $storedPath !== '' ? $storedPath : null;
    }

    /**
     * Hapus file lama dari disk public bila masih tersimpan.
     */
    public static function delete(?string $path): void
    {
        if (is_string($path) && $path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
