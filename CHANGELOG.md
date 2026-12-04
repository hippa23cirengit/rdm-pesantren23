# Catatan Perubahan (Changelog)

Seluruh perubahan penting pada proyek **RDM Internal MTs Persis 23** dicatat pada berkas ini.
Proyek ini mengikuti [Semantic Versioning 2.0.0](https://semver.org/lang/id/) dan panduan pada [Standar Versioning & Rilis](docs/standards/versioning-dan-rilis.md).

## [Belum Dirilis]

## [1.0.0] - 2026-12-04

Rilis perdana siap operasional madrasah dengan dokumentasi SemVer, `CHANGELOG.md`, dan penandaan versi aplikasi.

### Ditambahkan
- Standar Semantic Versioning & SOP rilis pada [docs/standards/versioning-dan-rilis.md](docs/standards/versioning-dan-rilis.md).
- Konfigurasi `config('app.version')` di `config/app.php` serta tampilan versi di sidebar aplikasi dan halaman login.
- Pengujian unit `AppVersionTest` untuk memastikan format SemVer dan sinkronisasi catatan rilis.

## [0.1.9] - 2026-12-04

Penguatan validasi input nilai, pengelolaan ekstrakurikuler, dan konsistensi pindah kelas santri.

### Ditambahkan
- Fitur hapus ekstrakurikuler beserta sinkronisasi otomatis role `pembina_ekskul` saat koordinator berubah (#45).
- Validasi kelengkapan komponen berbobot (> 0%) pada `SubmitAssignmentScoresAction` sebelum nilai dikirim/dikunci (#44).

### Diperbaiki
- Penanganan pindah rombel lintas kelas dalam satu tingkat beserta pemindahan nilai, sumatif, dan data wali kelas (#46).
- Konsistensi impor Excel saat `getRealPath()` mengembalikan `false` pada lingkungan Windows Temp (#44, #46).

## [0.1.8] - 2026-12-04

Dukungan satu master mata pelajaran lintas tingkat VII–IX dan dashboard guru terdedikasi.

### Ditambahkan
- Skema tabel `subject_grade_levels` dan model `SubjectGradeLevel` untuk mendukung 1 master mapel lintas tingkat VII–IX dengan KKM per tingkat (#39, #42).
- Penggabungan otomatis mapel lama per tingkat (`Tafsir7/8/9` → `Tafsir`) saat migrasi, form multi-tingkat, impor/ekspor Excel multi-tingkat, serta backup/restore `.rdm` (#39, #42).
- `TeacherDashboardQuery` dan pembaruan dashboard khusus mode guru & wali kelas (#43).

## [0.1.7] - 2026-12-04

Manajemen multi-kurikulum per angkatan serta siklus penuh tahun pelajaran & arsip rapor.

### Ditambahkan
- Skema tabel `curriculums` beserta relasi `curriculum_id` pada `subject_groups`, `subjects`, dan `classrooms` (#38).
- CRUD Master Kurikulum, pemisahan kelompok/mapel/pengampu per kurikulum, serta pewarisan kurikulum per angkatan (#41).
- Master Tahun Pelajaran, pindah semester otomatis (*carry-forward* rombel, santri, dan pengampu), Buka Tahun Ajaran Baru (`TransitionAcademicYearAction`), sinkronisasi role per periode, pensiun jalur naik kelas lama, serta mode arsip rapor & leger *read-only* (#40).

## [0.1.6] - 2026-12-04

Standardisasi komponen antarmuka pengguna, ikon SVG terpusat, dan penyempurnaan tata letak cetak F4.

### Diubah
- Penambahan komponen `<x-ui.icon>` serta penyelarasan seluruh komponen `<x-ui.*>`, token `app.css`, dan shell layout `app`/`guest` (#37).
- Penyempurnaan template PDF leger & sampul F4 serta ekspor `XlsxWorkbook` (#37).
- Pembersihan berkas draf awal di folder `DOKUMEN/` (#37).

## [0.1.5] - 2026-12-03

Penyelarasan cetak rapor RDM Kemenag ukuran F4 dan pengaturan kop/logo global.

### Ditambahkan
- Kolom pengaturan template cetak global pada `school_profiles` (#24).
- Halaman **Pengaturan Cetak Global** (`/rapor/pengaturan-cetak`) untuk logo kiri/kanan, kop surat (sinkron profil vs manual), titimangsa, label tanda tangan, dan kustomisasi judul dokumen (#26).
- Seluruh template PDF ukuran F4 (`215mm × 330mm`) untuk sampul, identitas, nilai, rapor 2 halaman, rekap 6 semester VII–IX, lampiran 3 halaman, dan leger kelas (#26).

## [0.1.4] - 2026-12-03

Penguncian akun Super Admin tunggal berbasis NPSN, peran Admin RDM, dan dukungan NIP Kepala Madrasah.

### Ditambahkan
- Kunci akun Super Admin tunggal berbasis NPSN sekolah dan penambahan peran operasional `admin` (Admin RDM) (#18).
- Kolom `mudir_nip` pada `school_profiles` beserta input NIP Kepala Madrasah pada Profil Madrasah dan cetakan rapor (#20, #22).

## [0.1.3] - 2026-12-03

Aktivasi seluruh modul inti aplikasi secara langsung (*live*) beserta backup/restore `.rdm`.

### Ditambahkan
- Fitur penuh modul **Akademik**, **Santri**, **Penilaian Guru**, **Wali Kelas**, **Rapor & Leger**, serta impor/ekspor Excel (.xlsx) (#15).
- Pemisahan dashboard admin, pengalih mode kerja multi-peran (*admin* / *guru*), manajemen admin & peran, serta fitur cadangan/pulihkan data berformat `.rdm` (#16).

## [0.1.2] - 2026-12-03

Skema database domain RDM, model Eloquent, seeder data fiktif, dan mesin pembantu Excel.

### Ditambahkan
- Dokumen analisis *reverse engineering* e-Rapor `.xlsb` madrasah (#9).
- Seluruh migration inti (`academic_tables`, `students_tables`, `grading_tables`, `homeroom_and_activity_tables`, biodata santri), model Eloquent, `SchoolDataSeeder`, `CleanSetupSeeder`, serta helper `XlsxWorkbook` dan `TerbilangHelper` (#13).

## [0.1.1] - 2026-12-03

Autentikasi multi-identitas, kontrol akses granular (RBAC), tema `rdm`, dan kerangka UI modul.

### Ditambahkan
- Skema database identitas pengguna dan RBAC berbasis permission granular (`roles`, `permissions`, `role_user`, `permission_role`) (#6).
- Login dengan Email/NUPTK/NIK, reset kata sandi, dan tema daisyUI `rdm` (#7).
- Kerangka halaman seluruh modul RDM dan sidebar dinamis berbasis permission (#8).

## [0.1.0] - 2026-12-03

Inisialisasi pondasi arsitektur proyek, tata kelola mekanis, dokumentasi Diataxis, dan CI MariaDB.

### Ditambahkan
- Struktur Modular Monolith Laravel 13, daisyUI 5, Tailwind CSS v4, skrip verifikasi `composer check` (Pint + Guardrails + Pest), dan GitHub Actions CI.
- Dokumentasi awal (`README.md`, `AGENTS.md`, PRD, ADR, Roadmap, panduan lokal) serta konfigurasi CI & dokumentasi ke MariaDB (#5).
