import { execFileSync, spawn } from 'node:child_process';
import fs from 'node:fs';
import http from 'node:http';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright-core';
import { OVERLAY_INIT_SCRIPT, TutorialDirector } from './tutorial-director.mjs';
import { resolveLogoFile } from '../e2e/lib/helpers.mjs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const repoRoot = path.resolve(__dirname, '../..');
const pythonExe = 'C:\\laragon\\bin\\python\\python-3.13\\python.exe';
const ttsHelperPath = path.join(__dirname, 'tts_helper.py');
const defaultOutputDir = 'C:\\laragon\\www\\DOKUMEN';
const defaultLogoPath = 'D:\\Logo PPI 23.png';

const SEGMENTS = [
    // === VIDEO 1: ADMIN, PROKTOR & MUDIR ===
    {
        id: 'adm_01_intro',
        text: 'Assalamualaikum warahmatullahi wabarakatuh. Selamat datang di panduan interaktif Rapor Digital Pesantren versi dua titik dua titik nol untuk Admin, Proktor, dan Mudir.',
    },
    {
        id: 'adm_02_setup_school',
        text: 'Ketika aplikasi baru terpasang dengan database kosong, sistem otomatis mengarahkan ke halaman Aktivasi Awal Lembaga. Sebagai contoh, kita isi nama madrasah MTs Persis dua puluh tiga Cirengit, lalu lengkapi NPSN, NSM, dan alamat lembaga.',
    },
    {
        id: 'adm_03_setup_logo',
        text: 'Selanjutnya kita unggah logo resmi madrasah agar otomatis tampil di halaman masuk, sidebar, ikon tab browser, dan dokumen rapor.',
    },
    {
        id: 'adm_04_setup_superadmin',
        text: 'Pada bagian kanan, kita buat akun sistem Super Admin. Penting diingat, gunakan akun sistem lembaga seperti Administrator RDM di sini, dan bukan nama guru pengampu mapel.',
    },
    {
        id: 'adm_05_setup_submit',
        text: 'Klik tombol Aktifkan Aplikasi. Seketika halaman setup terkunci permanen dan kita langsung diarahkan ke Dashboard Admin.',
    },
    {
        id: 'adm_06_profile',
        text: 'Di menu Profil Madrasah, kita bisa menyempurnakan data pimpinan, NIP Kepala Madrasah, sebutan istilah lembaga, hingga kata sandi bawaan untuk akun guru baru.',
    },
    {
        id: 'adm_07_academic',
        text: 'Berikutnya masuk ke menu Pengaturan Akademik. Kita tambahkan Tahun Pelajaran dua ribu dua puluh enam dua ribu dua puluh tujuh lalu aktifkan agar siap dipakai.',
    },
    {
        id: 'adm_08_subjects',
        text: 'Sekarang ke menu Mata Pelajaran dan KKM. Di kelompok mata pelajaran, kita buat kelompok Umum terlebih dahulu, lalu tambahkan mata pelajaran Informatika lintas kelas tujuh sampai sembilan sekaligus dengan tombol Samakan KKM.',
    },
    {
        id: 'adm_09_classrooms',
        text: 'Selanjutnya di menu Kelas atau Rombel, kita tambahkan rombel tujuh A dan tujuh B untuk menampung peserta didik aktif.',
    },
    {
        id: 'adm_10_users_add',
        text: 'Sekarang kita masuk ke menu Data Guru dan Akun untuk mendaftarkan guru pengampu dan pimpinan. Sebagai contoh, saya daftarkan Ustadzah Dewi Contoh sebagai guru Informatika dan Wali Kelas, serta Ustadz Fulan Mudir sebagai pimpinan.',
    },
    {
        id: 'adm_11_users_reveal',
        text: 'Di tabel pengguna versi terbaru ini, Admin dapat mengklik ikon mata untuk melihat kata sandi akun guru apabila ada yang lupa sandi, atau meresetnya lewat menu Ubah Data.',
    },
    {
        id: 'adm_12_roles',
        text: 'Di menu Kelola Admin dan Peran, kita bisa menugaskan peran tambahan seperti Admin RDM, Proktor Kepala TU, atau Mudir secara langsung dengan mencentang kolom peran yang sesuai.',
    },
    {
        id: 'adm_13_walas_mapel',
        text: 'Kemudian kita tetapkan Ustadzah Dewi Contoh sebagai Wali Kelas tujuh A, lalu di menu Pengampu Mengajar kita pasangkan beliau mengampu Informatika tujuh A dan Ustadz Fulan Mudir mengampu Informatika tujuh B sebagai contoh Mudir sambil mengajar.',
    },
    {
        id: 'adm_14_ekskul',
        text: 'Pada menu Rapor Ekstrakurikuler, kita tambahkan kegiatan Pramuka dan langsung memilih pembina ekstrakurikulernya.',
    },
    {
        id: 'adm_15_student_fulanah',
        text: 'Sekarang kita masuk ke Data Santri dan klik Tambah Santri. Sebagai contoh, saya input santri baru pada rombel tujuh A atas nama Fulanah Binti Ayah Fulan.',
    },
    {
        id: 'adm_16_student_more',
        text: 'Untuk data dalam jumlah banyak, tersedia juga fitur Download Template dan Import Excel. Di sini saya tambahkan juga Fulan Bin Ayah Fulan di tujuh A serta Santri Contoh Tiga di tujuh B sebagai data simulasi.',
    },
    {
        id: 'adm_17_print_settings',
        text: 'Masuk ke Pengaturan Cetak Rapor. Di sini kita atur logo kop surat kiri dan kanan, tempat dan tanggal rapor, serta pratinjau kop surat langsung sebelum menyimpan.',
    },
    {
        id: 'adm_18_mudir_demo',
        text: 'Mari kita lihat keunikan Mudir rangkap mengajar di versi dua titik dua ini. Setelah Ustadz Fulan Mudir masuk, di Mode Guru beliau langsung melihat mata pelajaran yang diampu sekaligus menu Monitoring Pimpinan untuk memantau Status Nilai dan Leger seluruh kelas.',
    },
    {
        id: 'adm_19_backup',
        text: 'Terakhir bagi Proktor, menu Backup dan Restore kini sudah memakai zona waktu Indonesia Barat, serta otomatis menandai berkas cadangan terbaru dengan badge hijau agar tidak salah unduh saat hendak memulihkan data.',
    },
    {
        id: 'adm_20_outro',
        text: 'Demikian panduan singkat untuk Admin, Proktor, dan Mudir. Semoga membantu pengelolaan rapor madrasah menjadi lebih cepat dan tertib.',
    },

    // === VIDEO 2: GURU MAPEL, PEMBINA EKSKUL & WALI KELAS ===
    {
        id: 'guru_01_intro',
        text: 'Assalamualaikum Bapak dan Ibu Guru. Mari kita ikuti panduan praktis pengisian nilai sampai cetak rapor di Rapor Digital versi dua titik dua titik nol.',
    },
    {
        id: 'guru_02_login',
        text: 'Pada halaman masuk, ketik email, NUPTK, atau NIK Anda beserta kata sandi. Gunakan ikon lampu di sebelah kanan kolom untuk memastikan kata sandi sudah benar, lalu klik Masuk.',
    },
    {
        id: 'guru_03_password',
        text: 'Setelah masuk di Dashboard Guru, apabila ingin mengganti kata sandi secara mandiri, klik nama Anda di pojok kanan atas lalu pilih Ubah Kata Sandi.',
    },
    {
        id: 'guru_04_bobot',
        text: 'Sekarang kita kembali ke Dashboard dan pilih kelas yang kita ampu, yaitu Informatika kelas tujuh A. Pertama kita buka tab Bobot untuk mengatur persentase nilai harian empat puluh persen, PTS dua puluh persen, dan PAS empat puluh persen, lalu klik Simpan.',
    },
    {
        id: 'guru_05_sumatif_open',
        text: 'Berikutnya kita buka tab Penilaian lalu masuk ke Sumatif Harian dan klik Tambah Nilai untuk menambahkan tujuan pembelajaran pertama.',
    },
    {
        id: 'guru_06_sumatif_tp',
        text: 'Isi nomor TP ke satu, kemudian ketik ringkasan materi, misalnya Berpikir Komputasional dan Algoritma, serta tentukan nilai batas ketercapaian tujuh puluh lima.',
    },
    {
        id: 'guru_07_sumatif_fulanah',
        text: 'Sebagai contoh, saya input nilai Fulanah Binti Ayah Fulan sebesar sembilan puluh, dan Fulan Bin Ayah Fulan sebesar delapan puluh lima, lalu klik Simpan.',
    },
    {
        id: 'guru_08_sumatif_result',
        text: 'Nilai tersimpan seketika lengkap dengan lencana tuntas dan capaiannya. Kita juga bisa mengedit, mengunduh, atau mengimpor nilai lewat menu Excel.',
    },
    {
        id: 'guru_09_sas',
        text: 'Selanjutnya kita buka halaman PAS atau SAS untuk menginput nilai PTS delapan puluh delapan dan nilai PAS sembilan puluh dua pada Fulanah Binti Ayah Fulan, lalu klik Simpan.',
    },
    {
        id: 'guru_10_capaian_kirim',
        text: 'Di halaman ringkasan Penilaian, Nilai Rapor dan Capaian Kompetensi sudah otomatis terhitung sesuai bobot. Setelah yakin lengkap, klik Kirim Nilai agar nilai terkunci rapi dan masuk ke rapor.',
    },
    {
        id: 'guru_11_ekskul',
        text: 'Jika Bapak atau Ibu juga bertugas sebagai Pembina Ekstrakurikuler, buka menu Tugas Tambahan Ekstrakurikuler, daftarkan santri lewat Tambah Peserta, lalu isi nilai misalnya sembilan puluh dua dengan predikat Sangat Baik.',
    },
    {
        id: 'guru_12_walas_status',
        text: 'Sekarang untuk tugas Wali Kelas tujuh A. Di Status dan Nilai Kelas, wali kelas dapat memantau mata pelajaran mana saja yang sudah dikirim guru, bahkan membuka kunci nilai jika ada guru yang perlu merevisi angka.',
    },
    {
        id: 'guru_13_walas_absensi',
        text: 'Lanjut ke menu Absensi Santri. Sebagai contoh, kita catat izin satu hari pada Fulanah Binti Ayah Fulan, lalu klik Simpan Absensi.',
    },
    {
        id: 'guru_14_walas_prestasi',
        text: 'Di menu Prestasi Santri, kita tambahkan capaian Fulanah Binti Ayah Fulan, misalnya Juara satu KSM Informatika Tingkat Kota.',
    },
    {
        id: 'guru_15_walas_catatan',
        text: 'Kemudian pada Catatan Wali Kelas, ketik motivasi belajar untuk masing-masing santri binaan lalu simpan catatan.',
    },
    {
        id: 'guru_16_walas_rapor',
        text: 'Terakhir, buka menu Leger dan Cetak Rapor. Wali kelas dapat langsung mengunduh Legger Excel atau mencetak rapor PDF per santri seperti rapor Fulanah Binti Ayah Fulan berikut ini.',
    },
    {
        id: 'guru_17_outro',
        text: 'Tampak rapor kertas F4 sudah siap cetak lengkap dengan kop logo madrasah, nilai, rata-rata, peringkat, absensi, ekskul, catatan, dan tanda tangan. Terima kasih, wassalamualaikum warahmatullahi wabarakatuh.',
    },
];

function parseArgs(argv) {
    const opts = {
        port: 8018,
        db: 'rdm_pesantren_tutorial',
        browser: 'auto',
        voice: 'id-ID-GadisNeural',
        rate: '+5%',
        outputDir: defaultOutputDir,
        logo: defaultLogoPath,
    };
    for (const arg of argv) {
        if (arg.startsWith('--port=')) opts.port = Number(arg.slice(7)) || 8018;
        else if (arg.startsWith('--db=')) opts.db = arg.slice(5).trim();
        else if (arg.startsWith('--browser=')) opts.browser = arg.slice(10).trim();
        else if (arg.startsWith('--voice=')) opts.voice = arg.slice(8).trim();
        else if (arg.startsWith('--rate=')) opts.rate = arg.slice(7).trim();
        else if (arg.startsWith('--output=')) opts.outputDir = arg.slice(9).trim();
        else if (arg.startsWith('--logo=')) opts.logo = arg.slice(7).trim();
    }
    return opts;
}

function readEnvFile() {
    const envPath = path.join(repoRoot, '.env');
    const env = {};
    for (const rawLine of fs.readFileSync(envPath, 'utf8').split(/\r?\n/)) {
        const line = rawLine.trim();
        if (!line || line.startsWith('#') || !line.includes('=')) continue;
        const eqIdx = line.indexOf('=');
        const key = line.slice(0, eqIdx).trim();
        let val = line.slice(eqIdx + 1).trim();
        if ((val.startsWith('"') && val.endsWith('"')) || (val.startsWith("'") && val.endsWith("'"))) {
            val = val.slice(1, -1);
        }
        env[key] = val;
    }
    return env;
}

function ensureDatabaseExists({ host, port, username, password, database }) {
    const phpCode = `
        $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', getenv('RDM_DB_HOST'), getenv('RDM_DB_PORT'));
        $pdo = new PDO($dsn, getenv('RDM_DB_USER'), getenv('RDM_DB_PASS'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS \`' . getenv('RDM_DB_NAME') . '\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    `;
    execFileSync('php', ['-r', phpCode], {
        cwd: repoRoot,
        env: {
            ...process.env,
            RDM_DB_HOST: host,
            RDM_DB_PORT: String(port),
            RDM_DB_USER: username,
            RDM_DB_PASS: password,
            RDM_DB_NAME: database,
        },
        stdio: 'inherit',
    });
}

function waitForHttpReady(url, timeoutMs = 15000) {
    const started = Date.now();
    return new Promise((resolve, reject) => {
        const probe = () => {
            const req = http.get(url, (res) => {
                res.resume();
                resolve();
            });
            req.on('error', () => {
                if (Date.now() - started > timeoutMs) {
                    reject(new Error(`Server tidak merespons di ${url}`));
                    return;
                }
                setTimeout(probe, 250);
            });
        };
        probe();
    });
}

async function launchBrowser(browserPref) {
    const opts = { headless: true, slowMo: 30 };
    const attempts =
        browserPref === 'auto'
            ? [{ ...opts, channel: 'chrome' }, { ...opts, channel: 'msedge' }, opts]
            : [{ ...opts, channel: browserPref }];
    let lastErr;
    for (const o of attempts) {
        try {
            return await chromium.launch(o);
        } catch (err) {
            lastErr = err;
        }
    }
    throw new Error(`Gagal membuka browser: ${lastErr?.message}`);
}

function snapshotFiles(dirs) {
    const files = new Set();
    for (const dir of dirs) {
        if (!fs.existsSync(dir)) continue;
        for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
            if (entry.isFile()) files.add(path.join(dir, entry.name));
        }
    }
    return files;
}

function cleanupNewFiles(dirs, initialSnapshot) {
    for (const dir of dirs) {
        if (!fs.existsSync(dir)) continue;
        for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
            if (!entry.isFile()) continue;
            const fullPath = path.join(dir, entry.name);
            if (!initialSnapshot.has(fullPath)) fs.rmSync(fullPath, { force: true });
        }
    }
}

async function main() {
    const opts = parseArgs(process.argv.slice(2));
    const dotenv = readEnvFile();
    const baseUrl = `http://127.0.0.1:${opts.port}`;
    const trackedDirs = [
        path.join(repoRoot, 'storage/app/public/app-logos'),
        path.join(repoRoot, 'storage/app/public/print-logos'),
        path.join(repoRoot, 'storage/app/backups'),
    ];
    const initialStorageSnapshot = snapshotFiles(trackedDirs);
    const tmpDir = path.join(repoRoot, 'storage/app/tutorial-tmp');
    const audioDir = path.join(repoRoot, 'storage/app/tutorial-cache/audio');
    const videoRawDir = path.join(tmpDir, 'video');
    fs.mkdirSync(audioDir, { recursive: true });
    fs.mkdirSync(videoRawDir, { recursive: true });
    fs.mkdirSync(opts.outputDir, { recursive: true });

    const manifestInPath = path.join(tmpDir, 'segments.json');
    const manifestOutPath = path.join(tmpDir, 'audio-map.json');
    fs.writeFileSync(manifestInPath, JSON.stringify(SEGMENTS, null, 2), 'utf8');

    console.log('\n[1/4] Mensintesis audio narasi Indonesia (id-ID-GadisNeural)...');
    execFileSync(
        pythonExe,
        [ttsHelperPath, 'synth', manifestInPath, audioDir, manifestOutPath, opts.voice, opts.rate],
        { cwd: repoRoot, stdio: 'inherit' },
    );
    const audioMap = JSON.parse(fs.readFileSync(manifestOutPath, 'utf8'));

    const serverEnv = {
        ...process.env,
        APP_URL: baseUrl,
        DB_CONNECTION: dotenv.DB_CONNECTION || 'mariadb',
        DB_HOST: dotenv.DB_HOST || '127.0.0.1',
        DB_PORT: dotenv.DB_PORT || '3306',
        DB_DATABASE: opts.db,
        DB_USERNAME: dotenv.DB_USERNAME || 'root',
        DB_PASSWORD: dotenv.DB_PASSWORD || '',
        MAIL_MAILER: 'log',
        CACHE_STORE: 'database',
        SESSION_DRIVER: 'database',
    };

    ensureDatabaseExists({
        host: serverEnv.DB_HOST,
        port: serverEnv.DB_PORT,
        username: serverEnv.DB_USERNAME,
        password: serverEnv.DB_PASSWORD,
        database: opts.db,
    });

    console.log(`\n[2/4] Menyiapkan database tutorial terisolasi "${opts.db}" (migrate:fresh)...`);
    execFileSync('php', ['artisan', 'config:clear'], { cwd: repoRoot, env: serverEnv, stdio: 'inherit' });
    execFileSync('php', ['artisan', 'view:clear'], { cwd: repoRoot, env: serverEnv, stdio: 'inherit' });
    execFileSync('php', ['artisan', 'migrate:fresh', '--force'], { cwd: repoRoot, env: serverEnv, stdio: 'inherit' });

    const serveProc = spawn('php', ['artisan', 'serve', '--host=127.0.0.1', `--port=${opts.port}`, '--no-reload'], {
        cwd: repoRoot,
        env: serverEnv,
        stdio: ['ignore', 'pipe', 'pipe'],
    });

    const stopServer = () => {
        if (!serveProc.killed && serveProc.pid) {
            if (process.platform === 'win32') {
                try {
                    execFileSync('taskkill', ['/F', '/T', '/PID', String(serveProc.pid)], { stdio: 'ignore' });
                } catch {}
            } else {
                serveProc.kill('SIGTERM');
            }
        }
    };

    let browser;
    let adminContext;
    let guruContext;
    let activePage;
    const logoFile = resolveLogoFile(opts.logo, path.join(tmpDir, 'logo.png'), [0, 84, 44]);

    try {
        await waitForHttpReady(baseUrl);
        browser = await launchBrowser(opts.browser);

        // ============================================================
        // REKAM VIDEO 1: ADMIN, PROKTOR & MUDIR
        // ============================================================
        console.log('\n[3/4] Merekam Video 1 (Admin, Proktor, & Mudir)...');
        adminContext = await browser.newContext({
            viewport: { width: 1280, height: 720 },
            recordVideo: { dir: videoRawDir, size: { width: 1280, height: 720 } },
            acceptDownloads: true,
        });
        await adminContext.addInitScript(OVERLAY_INIT_SCRIPT);
        const adminPage = await adminContext.newPage();
        activePage = adminPage;
        const adminStartMs = Date.now();
        const d1 = new TutorialDirector({ page: adminPage, baseUrl, audioMap, recordStartMs: adminStartMs });

        d1.setChapter('Aktivasi Awal Lembaga (/setup)');
        await d1.goto('/setup');
        await d1.narrate('adm_01_intro', async () => {
            await d1.page.waitForTimeout(800);
        });

        await d1.narrate(
            'adm_02_setup_school',
            async (dur) => {
                await d1.typeVisual(d1.page.locator('input[name="name"]'), 'MTs Persis 23 Cirengit', dur * 0.45);
                await d1.selectVisual(d1.page.locator('select[name="school_type"]'), 'mts');
                await d1.page.locator('input[name="npsn"]').fill('00000001');
                await d1.page.locator('input[name="nsm"]').fill('000000000001');
                await d1.page.locator('input[name="app_name"]').fill('RDM MTs Persis 23');
                await d1.page.locator('input[name="address"]').fill('Jl. Pendidikan Contoh No. 1, Kec. Simulasi, Kab. Contoh');
            },
            d1.page.locator('input[name="name"]'),
        );

        await d1.narrate(
            'adm_03_setup_logo',
            async () => {
                await d1.page.locator('input[name="app_logo_file"]').setInputFiles(logoFile);
            },
            d1.page.locator('input[name="app_logo_file"]'),
        );

        await d1.narrate(
            'adm_04_setup_superadmin',
            async () => {
                await d1.typeVisual(d1.page.locator('input[name="admin_name"]'), 'Administrator Sistem');
                await d1.page.locator('input[name="admin_email"]').fill('admin@contoh.sch.id');
                await d1.page.locator('input[name="admin_password"]').fill('Admin#2026');
                await d1.page.locator('input[name="admin_password_confirmation"]').fill('Admin#2026');
            },
            d1.page.locator('input[name="admin_name"]'),
        );

        await d1.narrate(
            'adm_05_setup_submit',
            async () => {
                await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]'));
            },
            d1.page.locator('button[type="submit"]'),
        );

        d1.setChapter('Profil & Pengaturan Akademik');
        await d1.narrate('adm_06_profile', async () => {
            await d1.goto('/lembaga/profil');
            await d1.page.locator('input[name="mudir"]').fill('Ustadz H. Fulan Mudir, M.Pd');
            await d1.page.locator('input[name="mudir_nip"]').fill('000000000000000001');
            await d1.page.locator('input[name="default_user_password"]').fill('Madrasah#2026');
            await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]:has-text("Simpan Profil")'));
        });

        await d1.narrate('adm_07_academic', async () => {
            await d1.goto('/akademik?tab=tahun-pelajaran');
            await d1.clickVisual(d1.page.locator('button:has-text("Tambah Tahun Pelajaran")'));
            const mTa = d1.page.locator('#modal-tambah-ta');
            await mTa.waitFor({ state: 'visible' });
            await mTa.locator('input[name="academic_year"]').fill('2026/2027');
            await mTa.locator('select[name="semester"]').selectOption('ganjil');
            await d1.clickAndWaitNav(mTa.locator('button[type="submit"]:has-text("Simpan ke Master")'));
            const rowTa = d1.page.locator('tr', { hasText: '2026/2027' }).first();
            if (await rowTa.locator('button[type="submit"]:has-text("Aktifkan")').count()) {
                await d1.clickAndWaitNav(rowTa.locator('button[type="submit"]:has-text("Aktifkan")'));
            }
        });

        d1.setChapter('Mata Pelajaran & Kelas');
        await d1.narrate('adm_08_subjects', async () => {
            await d1.goto('/lembaga/mapel?tab=kelompok');
            await d1.clickVisual(d1.page.locator('button:has-text("Tambah Kelompok")'));
            const mGrp = d1.page.locator('#modal-tambah-kelompok');
            await mGrp.waitFor({ state: 'visible' });
            await mGrp.locator('input[name="name"]').fill('Kelompok A (Umum)');
            await mGrp.locator('input[name="sort_order"]').fill('1');
            await d1.clickAndWaitNav(mGrp.locator('form[method="POST"] button[type="submit"]'));

            await d1.goto('/lembaga/mapel');
            await d1.clickVisual(d1.page.locator('button:has-text("Tambah Mata Pelajaran")'));
            const mSub = d1.page.locator('#modal-tambah-mapel');
            await mSub.waitFor({ state: 'visible' });
            await mSub.locator('input[name="code"]').fill('INF');
            const optGrp = await mSub.locator('select[name="subject_group_id"] option', { hasText: 'Kelompok A' }).getAttribute('value');
            await mSub.locator('select[name="subject_group_id"]').selectOption(optGrp);
            await d1.typeVisual(mSub.locator('input[name="name"]'), 'Informatika');
            await mSub.locator('input[name="kkm_by_level[VII]"]').fill('75');
            await d1.clickVisual(mSub.locator('button:has-text("Samakan KKM")'));
            await d1.clickAndWaitNav(mSub.locator('button[type="submit"]:has-text("Simpan")'));
        });

        await d1.narrate('adm_09_classrooms', async () => {
            await d1.goto('/lembaga/kelas');
            for (const roomName of ['VII-A', 'VII-B']) {
                await d1.clickVisual(d1.page.locator('button:has-text("Tambah Rombel")'));
                const mKls = d1.page.locator('#modal-tambah-kelas');
                await mKls.waitFor({ state: 'visible' });
                await mKls.locator('select[name="grade_level"]').selectOption('VII');
                await d1.typeVisual(mKls.locator('input[name="name"]'), roomName);
                await d1.clickAndWaitNav(mKls.locator('form[method="POST"] button[type="submit"]'));
            }
        });

        d1.setChapter('Data Guru, Peran & Penugasan');
        await d1.narrate('adm_10_users_add', async () => {
            await d1.goto('/pengguna');
            for (const userItem of [
                { name: 'Ustadzah Dewi Contoh', email: 'guru.contoh@contoh.sch.id', nuptk: '0000000000000001', nik: '0000000000000101', pass: 'Guru#2026' },
                { name: 'Ustadz Fulan Mudir', email: 'mudir.contoh@contoh.sch.id', nuptk: '0000000000000002', nik: '0000000000000102', pass: 'Mudir#2026' },
            ]) {
                await d1.clickVisual(d1.page.locator('button:has-text("Tambah Pengguna")'));
                const mUser = d1.page.locator('#modal-tambah-pengguna');
                await mUser.waitFor({ state: 'visible' });
                await d1.typeVisual(mUser.locator('input[name="name"]'), userItem.name);
                await mUser.locator('input[name="email"]').fill(userItem.email);
                await mUser.locator('input[name="nuptk"]').fill(userItem.nuptk);
                await mUser.locator('input[name="nik"]').fill(userItem.nik);
                await mUser.locator('input[name="password"]').fill(userItem.pass);
                await mUser.locator('input[name="password_confirmation"]').fill(userItem.pass);
                await d1.clickAndWaitNav(mUser.locator('button[type="submit"]:has-text("Simpan Akun")'));
            }
        });

        await d1.narrate('adm_11_users_reveal', async () => {
            const dewiRow = d1.page.locator('tr', { hasText: 'Ustadzah Dewi Contoh' }).first();
            const eyeBtn = dewiRow.locator('button[title="Lihat kata sandi"], button[aria-label="Lihat kata sandi"]');
            await d1.clickVisual(eyeBtn);
            await d1.page.waitForTimeout(1000);
        });

        await d1.narrate('adm_12_roles', async () => {
            await d1.goto('/administrasi/peran');
            const headers = await d1.page.locator('table').first().locator('thead th').allInnerTexts();
            const mudirCol = headers.findIndex((h) => h.includes('Mudir') || h.includes('Kepala Madrasah') || h.includes('Kepala Sekolah'));
            const mudirRow = d1.page.locator('tr', { hasText: 'Ustadz Fulan Mudir' }).first();
            await d1.clickVisual(mudirRow.locator('td').nth(mudirCol).locator('input[type="checkbox"]'));
            await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]:has-text("Simpan Pengaturan Admin & Peran")'));
        });

        await d1.narrate('adm_13_walas_mapel', async () => {
            await d1.goto('/lembaga/kelas');
            const row7a = d1.page.locator('tr', { hasText: 'VII-A' }).first();
            const optDewiWalas = await row7a.locator('select[name^="homerooms["] option', { hasText: 'Ustadzah Dewi Contoh' }).getAttribute('value');
            await d1.selectVisual(row7a.locator('select[name^="homerooms["]'), optDewiWalas);
            await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]:has-text("Simpan Pengaturan Rombel")'));

            await d1.goto('/guru/mengajar');
            const infRow7a = d1.page.locator('tr', { hasText: 'Informatika' }).first();
            const optDewiInf = await infRow7a.locator('select[name^="teachers["] option', { hasText: 'Ustadzah Dewi Contoh' }).getAttribute('value');
            await d1.selectVisual(infRow7a.locator('select[name^="teachers["]'), optDewiInf);
            await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]:has-text("Simpan Pengampu")'));

            const opt7B = await d1.page.locator('select[name="kelas"] option', { hasText: 'VII-B' }).getAttribute('value');
            await Promise.all([
                d1.page.waitForNavigation({ waitUntil: 'networkidle' }),
                d1.page.locator('select[name="kelas"]').selectOption(opt7B),
            ]);
            const infRow7b = d1.page.locator('tr', { hasText: 'Informatika' }).first();
            const optMudirInf = await infRow7b.locator('select[name^="teachers["] option', { hasText: 'Ustadz Fulan Mudir' }).getAttribute('value');
            await d1.selectVisual(infRow7b.locator('select[name^="teachers["]'), optMudirInf);
            await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]:has-text("Simpan Pengampu")'));
        });

        await d1.narrate('adm_14_ekskul', async () => {
            await d1.goto('/rapor/ekstrakurikuler');
            await d1.clickVisual(d1.page.locator('button:has-text("Tambah Ekstrakurikuler")'));
            const mEks = d1.page.locator('#modal-tambah-ekskul');
            await mEks.waitFor({ state: 'visible' });
            await d1.typeVisual(mEks.locator('input[name="name"]'), 'Pramuka');
            const optCoord = await mEks.locator('select[name="coordinator_id"] option', { hasText: 'Ustadzah Dewi Contoh' }).getAttribute('value');
            await mEks.locator('select[name="coordinator_id"]').selectOption(optCoord);
            await mEks.locator('input[name="schedule"]').fill('Sabtu, 14.00 WIB');
            await d1.clickAndWaitNav(mEks.locator('form[method="POST"] button[type="submit"]'));
        });

        d1.setChapter('Data Santri & Pengaturan Cetak');
        await d1.narrate('adm_15_student_fulanah', async (dur) => {
            await d1.goto('/santri');
            await d1.clickVisual(d1.page.locator('button:has-text("Tambah Santri")'));
            const mSt = d1.page.locator('#modal-tambah-santri');
            await mSt.waitFor({ state: 'visible' });
            await mSt.locator('input[name="nis"]').fill('000001');
            await mSt.locator('input[name="nisn"]').fill('0000000001');
            const opt7a = await mSt.locator('select[name="classroom_id"] option', { hasText: 'VII-A' }).getAttribute('value');
            await mSt.locator('select[name="classroom_id"]').selectOption(opt7a);
            await d1.typeVisual(mSt.locator('input[name="name"]'), 'Fulanah Binti Ayah Fulan', dur * 0.45);
            await d1.selectVisual(mSt.locator('select[name="gender"]'), 'P');
            await mSt.locator('input[name="birth_place"]').fill('Kota Contoh');
            await mSt.locator('input[name="birth_date"]').fill('2013-01-01');
            await mSt.locator('input[name="father_name"]').fill('Ayah Fulan');
            await mSt.locator('input[name="mother_name"]').fill('Ibu Fulan');
            await d1.clickAndWaitNav(mSt.locator('button[type="submit"]:has-text("Simpan")'));
        });

        await d1.narrate('adm_16_student_more', async () => {
            for (const st of [
                { nis: '000002', nisn: '0000000002', name: 'Fulan Bin Ayah Fulan', gender: 'L', room: 'VII-A' },
                { nis: '000003', nisn: '0000000003', name: 'Santri Contoh Tiga', gender: 'L', room: 'VII-B' },
            ]) {
                await d1.page.locator('button:has-text("Tambah Santri")').click();
                const mSt = d1.page.locator('#modal-tambah-santri');
                await mSt.waitFor({ state: 'visible' });
                await mSt.locator('input[name="nis"]').fill(st.nis);
                await mSt.locator('input[name="nisn"]').fill(st.nisn);
                const opt = await mSt.locator('select[name="classroom_id"] option', { hasText: st.room }).getAttribute('value');
                await mSt.locator('select[name="classroom_id"]').selectOption(opt);
                await mSt.locator('input[name="name"]').fill(st.name);
                await mSt.locator('select[name="gender"]').selectOption(st.gender);
                await mSt.locator('input[name="birth_place"]').fill('Kota Contoh');
                await mSt.locator('input[name="birth_date"]').fill('2013-02-02');
                await Promise.all([
                    d1.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    mSt.locator('button[type="submit"]:has-text("Simpan")').click(),
                ]);
            }
        });

        await d1.narrate('adm_17_print_settings', async () => {
            await d1.goto('/rapor/pengaturan-cetak');
            await d1.page.locator('select[name="print_logo_left_mode"]').selectOption('custom');
            await d1.page.locator('input[name="print_logo_left_file"]').setInputFiles(logoFile);
            await d1.page.locator('select[name="print_logo_right_mode"]').selectOption('custom');
            await d1.page.locator('input[name="print_logo_right_file"]').setInputFiles(logoFile);
            await d1.page.locator('input[name="report_place"]').fill('Kota Contoh');
            await d1.page.locator('input[name="report_date"]').fill('2026-12-19');
            await d1.clickAndWaitNav(d1.page.locator('main button[type="submit"]:has-text("Simpan Pengaturan Cetak")'));
        });

        d1.setChapter('Mudir Rangkap Jabatan & Backup WIB');
        await d1.narrate('adm_18_mudir_demo', async () => {
            await d1.logout();
            await d1.login('mudir.contoh@contoh.sch.id', 'Mudir#2026');
            await d1.page.locator('main:has-text("Monitoring Pimpinan")').waitFor({ state: 'visible' });
            await d1.focusTarget(d1.page.locator('main:has-text("Monitoring Pimpinan")'));
            await d1.goto('/rapor');
        });

        await d1.narrate('adm_19_backup', async () => {
            await d1.logout();
            await d1.login('admin@contoh.sch.id', 'Admin#2026');
            await d1.goto('/administrasi/backup-restore');
            await d1.clickAndWaitNav(d1.page.locator('button[type="submit"]:has-text("Buat Backup Sekarang")'));
            await d1.focusTarget(d1.page.locator('tr', { hasText: 'Terbaru' }).first());
        });

        await d1.narrate('adm_20_outro', async () => {
            await d1.page.waitForTimeout(600);
        });

        const adminVideoPath = await adminPage.video().path();
        await adminContext.close();

        const adminTimelinePath = path.join(tmpDir, 'timeline-admin.json');
        fs.writeFileSync(adminTimelinePath, JSON.stringify(d1.timeline, null, 2), 'utf8');
        const outAdminMp4 = path.join(opts.outputDir, 'tutorial-admin-proktor-mudir-v2.2.0.mp4');
        execFileSync(pythonExe, [ttsHelperPath, 'mux', adminVideoPath, adminTimelinePath, outAdminMp4], {
            cwd: repoRoot,
            stdio: 'inherit',
        });

        // ============================================================
        // REKAM VIDEO 2: GURU MAPEL, PEMBINA EKSKUL & WALI KELAS
        // ============================================================
        console.log('\n[4/4] Merekam Video 2 (Guru Mapel, Pembina Ekskul, & Wali Kelas)...');
        const guruContextLocal = await browser.newContext({
            viewport: { width: 1280, height: 720 },
            recordVideo: { dir: videoRawDir, size: { width: 1280, height: 720 } },
            acceptDownloads: true,
        });
        guruContext = guruContextLocal;
        await guruContext.addInitScript(OVERLAY_INIT_SCRIPT);
        const guruPage = await guruContext.newPage();
        activePage = guruPage;
        const guruStartMs = Date.now();
        const d2 = new TutorialDirector({ page: guruPage, baseUrl, audioMap, recordStartMs: guruStartMs });

        d2.setChapter('Masuk Akun Guru');
        await d2.goto('/masuk');
        await d2.narrate('guru_01_intro', async () => {
            await d2.page.waitForTimeout(700);
        });

        await d2.narrate('guru_02_login', async (dur) => {
            await d2.typeVisual(d2.page.locator('input[name="login"]'), '0000000000000001', dur * 0.3);
            await d2.typeVisual(d2.page.locator('input[name="password"]'), 'Guru#2026', dur * 0.3);
            const eyeBtn = d2.page.locator('button[aria-label*="kata sandi"], button[title*="sandi"]').first();
            if (await eyeBtn.count()) {
                await d2.clickVisual(eyeBtn);
            }
            await d2.clickAndWaitNav(d2.page.locator('button[type="submit"]:has-text("Masuk")'));
        });

        await d2.narrate('guru_03_password', async () => {
            await d2.clickVisual(d2.page.locator('header details.dropdown > summary'));
            await d2.clickAndWaitNav(d2.page.locator('header details.dropdown a:has-text("Ubah Kata Sandi")'));
            await d2.goto('/beranda');
        });

        d2.setChapter('Guru Mapel — Bobot, Sumatif, PAS & Kirim');
        await d2.narrate('guru_04_bobot', async () => {
            await d2.clickAndWaitNav(d2.page.locator('main a:has-text("Isi Nilai")').first());
            await d2.clickAndWaitNav(d2.page.locator('a:has-text("Bobot")').first());
            await d2.typeVisual(d2.page.locator('input[name="weight_nh"]'), '40');
            await d2.typeVisual(d2.page.locator('input[name="weight_pts"]'), '20');
            await d2.typeVisual(d2.page.locator('input[name="weight_pas"]'), '40');
            await d2.clickAndWaitNav(d2.page.locator('button[type="submit"]:has-text("Simpan")'));
        });

        await d2.narrate('guru_05_sumatif_open', async () => {
            await d2.clickAndWaitNav(d2.page.locator('a:has-text("Penilaian")').first());
            await d2.clickAndWaitNav(d2.page.locator('a:has-text("Sumatif")').first());
            await d2.clickVisual(d2.page.locator('button[data-sumatif-open-create]'));
            await d2.page.locator('#modal-tambah-nh').waitFor({ state: 'visible' });
        });

        await d2.narrate('guru_06_sumatif_tp', async (dur) => {
            const mNh = d2.page.locator('#modal-tambah-nh');
            await mNh.locator('input[name="tp_number"]').fill('1');
            await d2.typeVisual(mNh.locator('textarea[name="material_summary"]'), 'Berpikir Komputasional dan Algoritma', dur * 0.45);
            await mNh.locator('input[name="threshold_score"]').fill('75');
        });

        await d2.narrate('guru_07_sumatif_fulanah', async () => {
            const mNh = d2.page.locator('#modal-tambah-nh');
            await d2.typeVisual(mNh.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).locator('input[name^="scores["]'), '90');
            await d2.typeVisual(mNh.locator('tr', { hasText: 'Fulan Bin Ayah Fulan' }).locator('input[name^="scores["]'), '85');
            await d2.clickAndWaitNav(mNh.locator('button[type="submit"]:has-text("Simpan")'));
        });

        await d2.narrate('guru_08_sumatif_result', async () => {
            await d2.focusTarget(d2.page.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).first());
        });

        await d2.narrate('guru_09_sas', async () => {
            await d2.goto('/penilaian/sas?mapel=INF&kelas=VII-A');
            const fulRow = d2.page.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).first();
            await d2.typeVisual(fulRow.locator('input[name^="pts["]'), '88');
            await d2.typeVisual(fulRow.locator('input[name^="pas["]'), '92');
            const ful2Row = d2.page.locator('tr', { hasText: 'Fulan Bin Ayah Fulan' }).first();
            await ful2Row.locator('input[name^="pts["]').fill('84');
            await ful2Row.locator('input[name^="pas["]').fill('88');
            await d2.clickAndWaitNav(d2.page.locator('button[name="action"][value="save"]').last());
        });

        await d2.narrate('guru_10_capaian_kirim', async () => {
            await d2.goto('/penilaian?mapel=INF&kelas=VII-A');
            await d2.clickVisual(d2.page.locator('button:has-text("Capaian Kompetensi")'));
            const mCap = d2.page.locator('#modal-capaian-kompetensi');
            await mCap.waitFor({ state: 'visible' });
            await d2.page.waitForTimeout(1000);
            await d2.clickVisual(mCap.locator('button[type="button"]:has-text("Tutup"), button[aria-label="Tutup"]').first());
            await d2.clickVisual(d2.page.getByRole('button', { name: 'Kirim Nilai', exact: true }));
            const mKirim = d2.page.locator('#modal-kirim-nilai');
            await mKirim.waitFor({ state: 'visible' });
            await d2.clickAndWaitNav(mKirim.locator('form[method="POST"] button[type="submit"]'));
        });

        d2.setChapter('Pembina Ekstrakurikuler (Pramuka)');
        await d2.narrate('guru_11_ekskul', async () => {
            await d2.goto('/tugas-tambahan/ekstrakurikuler');
            await d2.clickVisual(d2.page.locator('button:has-text("Tambah Peserta")'));
            const mPes = d2.page.locator('#modal-tambah-peserta-ekskul');
            await mPes.waitFor({ state: 'visible' });
            await d2.clickVisual(mPes.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).locator('input[type="checkbox"]'));
            await d2.clickAndWaitNav(mPes.locator('button[type="submit"]:has-text("Daftarkan")'));

            const eksRow = d2.page.locator('main table').first().locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).first();
            await d2.typeVisual(eksRow.locator('input[name$="[score]"]'), '92');
            await d2.selectVisual(eksRow.locator('select[name$="[predicate]"]'), 'Sangat Baik');
            await d2.typeVisual(eksRow.locator('input[name$="[note]"]'), 'Aktif dalam kegiatan kepramukaan');
            await d2.clickAndWaitNav(d2.page.locator('button[type="submit"]:has-text("Simpan Nilai Ekskul")'));
        });

        d2.setChapter('Wali Kelas VII-A & Cetak Rapor');
        await d2.narrate('guru_12_walas_status', async () => {
            await d2.goto('/wali-kelas');
            await d2.focusTarget(d2.page.locator('tr', { hasText: 'Informatika' }).first());
        });

        await d2.narrate('guru_13_walas_absensi', async () => {
            await d2.goto('/wali-kelas/absensi-kepribadian');
            const absRow = d2.page.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).first();
            await d2.typeVisual(absRow.locator('input[name$="[sick]"]'), '0');
            await d2.typeVisual(absRow.locator('input[name$="[permission]"]'), '1');
            await d2.typeVisual(absRow.locator('input[name$="[absent]"]'), '0');
            await d2.clickAndWaitNav(d2.page.locator('button[type="submit"]:has-text("Simpan Absensi")'));
        });

        await d2.narrate('guru_14_walas_prestasi', async () => {
            await d2.goto('/wali-kelas/prestasi');
            await d2.clickVisual(d2.page.locator('button:has-text("Tambah Prestasi")'));
            const mPrest = d2.page.locator('#modal-tambah-prestasi');
            await mPrest.waitFor({ state: 'visible' });
            const optSt = await mPrest.locator('select[name="student_id"] option', { hasText: 'Fulanah Binti Ayah Fulan' }).getAttribute('value');
            await mPrest.locator('select[name="student_id"]').selectOption(optSt);
            await mPrest.locator('select[name="type"]').selectOption('Akademik');
            await d2.typeVisual(mPrest.locator('textarea[name="title"]'), 'Juara 1 KSM Informatika Tingkat Kota');
            await d2.clickAndWaitNav(mPrest.locator('form[method="POST"] button[type="submit"]'));
        });

        await d2.narrate('guru_15_walas_catatan', async () => {
            await d2.goto('/wali-kelas/catatan');
            const noteBox = d2.page.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).locator('textarea[name^="notes["]');
            await d2.typeVisual(noteBox, 'Pertahankan semangat belajar dan akhlak mulia, Fulanah.');
            await d2.clickAndWaitNav(d2.page.locator('button[type="submit"][form="form-catatan-walas"]'));
        });

        await d2.narrate('guru_16_walas_rapor', async () => {
            await d2.goto('/rapor');
            const raporHref = await d2.page.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).locator('a', { hasText: 'Rapor' }).first().getAttribute('href');
            await d2.focusTarget(d2.page.locator('tr', { hasText: 'Fulanah Binti Ayah Fulan' }).locator('a', { hasText: 'Rapor' }).first());
            await d2.goto(raporHref);
        });

        await d2.narrate('guru_17_outro', async () => {
            await d2.page.evaluate(() => window.scrollTo({ top: 320, behavior: 'smooth' }));
            await d2.page.waitForTimeout(1600);
            await d2.page.evaluate(() => window.scrollTo({ top: 680, behavior: 'smooth' }));
        });

        const guruVideoPath = await guruPage.video().path();
        await guruContext.close();

        const guruTimelinePath = path.join(tmpDir, 'timeline-guru.json');
        fs.writeFileSync(guruTimelinePath, JSON.stringify(d2.timeline, null, 2), 'utf8');
        const outGuruMp4 = path.join(opts.outputDir, 'tutorial-guru-walas-v2.2.0.mp4');
        execFileSync(pythonExe, [ttsHelperPath, 'mux', guruVideoPath, guruTimelinePath, outGuruMp4], {
            cwd: repoRoot,
            stdio: 'inherit',
        });

        const outFullMp4 = path.join(opts.outputDir, 'tutorial-rdm-pesantren-v2.2.0.mp4');
        execFileSync(pythonExe, [ttsHelperPath, 'concat', outFullMp4, outGuruMp4, outAdminMp4], {
            cwd: repoRoot,
            stdio: 'inherit',
        });

        console.log(`\n\x1b[32m============================================================\x1b[0m`);
        console.log(`\x1b[32m VIDEO TUTORIAL OTOMATIS BERHASIL DIBUAT!\x1b[0m`);
        console.log(`  1. Khusus Guru & Walas : ${outGuruMp4}`);
        console.log(`  2. Admin, Proktor, Mudir: ${outAdminMp4}`);
        console.log(`  3. Gabungan Lengkap    : ${outFullMp4}`);
        console.log(`\x1b[32m============================================================\x1b[0m\n`);
    } catch (err) {
        console.error(`\n[TUTORIAL GAGAL] ${err?.stack || err?.message || err}`);
        if (activePage) {
            try {
                await activePage.screenshot({ path: path.join(tmpDir, 'tutorial-failure.png'), fullPage: true });
                console.error(`Screenshot tersimpan di: ${path.join(tmpDir, 'tutorial-failure.png')}`);
            } catch {}
        }
        process.exitCode = 1;
    } finally {
        if (adminContext) {
            await adminContext.close().catch(() => {});
        }
        if (guruContext) {
            await guruContext.close().catch(() => {});
        }
        if (browser) {
            await browser.close().catch(() => {});
        }
        stopServer();
        cleanupNewFiles(trackedDirs, initialStorageSnapshot);
        if (process.exitCode !== 1) {
            try {
                fs.rmSync(tmpDir, { recursive: true, force: true, maxRetries: 5, retryDelay: 300 });
            } catch {}
        }
    }
}

main();
