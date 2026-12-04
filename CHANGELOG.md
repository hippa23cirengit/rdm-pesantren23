# Catatan Perubahan (Changelog)

Seluruh perubahan penting pada proyek **RDM Internal MTs Persis 23** dicatat pada berkas ini mengikuti [Semantic Versioning 2.0.0](https://semver.org/lang/id/) dan [Standar Versioning & Rilis](docs/standards/versioning-dan-rilis.md).

## 1.1.0 (2026-12-05)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v1.0.0...v1.1.0)

### Features

* **release-notes:** hadirkan halaman khusus Catatan Rilis (`/catatan-rilis`) berbahasa Indonesia yang sinkron dengan `resources/data/release-notes.json` serta tautkan badge versi di sidebar, menu profil, dan Dashboard Admin ([#53](https://github.com/hippa23cirengit/rdm-pesantren23/issues/53))
* **backup:** sertakan metadata `app_version` pada berkas cadangan `.rdm` di `CreateBackupAction` ([#53](https://github.com/hippa23cirengit/rdm-pesantren23/issues/53))

### Miscellaneous Chores

* **governance:** kunci aturan tampilan versi UI dari `config('app.version')`, larangan *hardcode* versi di `scripts/guardrails.php`, serta standar SemVer pada `AGENTS.md` dan `AdminDashboardQuery` ([#53](https://github.com/hippa23cirengit/rdm-pesantren23/issues/53))

## 1.0.0 (2026-12-04)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.9...v1.0.0)

### Features

* **academic:** dukung satu master mata pelajaran lintas tingkat VII–IX dengan KKM per tingkat agar data mapel tidak menumpuk (mis. `Tafsir7`/`Tafsir8`/`Tafsir9` → `Tafsir`), impor/ekspor Excel multi-tingkat, serta backup/restore `.rdm` ([#42](https://github.com/hippa23cirengit/rdm-pesantren23/pull/42))

### Miscellaneous Chores

* **schema:** tambahkan tabel `subject_grade_levels` dan model `SubjectGradeLevel` beserta penggabungan otomatis mapel lama per tingkat saat migrasi ([#39](https://github.com/hippa23cirengit/rdm-pesantren23/pull/39))
* **release:** tambahkan standar Semantic Versioning, `CHANGELOG.md` dari `v0.1.0`–`v1.0.0`, konfigurasi `config('app.version')`, serta tampilan versi di sidebar dan halaman login ([#48](https://github.com/hippa23cirengit/rdm-pesantren23/pull/48), [#50](https://github.com/hippa23cirengit/rdm-pesantren23/pull/50))

## 0.1.9 (2026-12-04)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.8...v0.1.9)

### Features

* **homeroom:** tambahkan fitur hapus ekstrakurikuler dan sinkronisasi otomatis peran `pembina_ekskul` saat koordinator berubah ([#45](https://github.com/hippa23cirengit/rdm-pesantren23/pull/45))

### Bug Fixes

* **grading:** validasi kelengkapan komponen berbobot (> 0%) sebelum kirim/kunci nilai dan perbaiki pembobotan komponen aktif ([#44](https://github.com/hippa23cirengit/rdm-pesantren23/pull/44))
* **students:** perbaiki pindah rombel lintas kelas dalam satu tingkat beserta migrasi nilai/catatan wali kelas dan tangani unggah Excel di Windows Temp ([#46](https://github.com/hippa23cirengit/rdm-pesantren23/pull/46))

## 0.1.8 (2026-12-04)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.7...v0.1.8)

### Features

* **access-control:** sediakan `TeacherDashboardQuery` dan tampilan dashboard guru serta wali kelas terdedikasi ([#43](https://github.com/hippa23cirengit/rdm-pesantren23/pull/43))

## 0.1.7 (2026-12-04)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.6...v0.1.7)

### Features

* **academic:** hadirkan siklus tahun pelajaran, pindah semester otomatis (*carry-forward* rombel/santri/pengampu), Buka Tahun Ajaran Baru, dan arsip rapor *read-only* ([#40](https://github.com/hippa23cirengit/rdm-pesantren23/pull/40))
* **academic:** tambahkan Master Kurikulum, isolasi kelompok/kode mapel per kurikulum, dan pewarisan kurikulum per angkatan ([#41](https://github.com/hippa23cirengit/rdm-pesantren23/pull/41))

### Miscellaneous Chores

* **schema:** tambahkan tabel `curriculums` beserta relasi `curriculum_id` pada tabel akademik ([#38](https://github.com/hippa23cirengit/rdm-pesantren23/pull/38))

## 0.1.6 (2026-12-04)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.5...v0.1.6)

### Miscellaneous Chores

* **ui:** tambahkan komponen `<x-ui.icon>`, selaraskan komponen `<x-ui.*>`, token `app.css`, shell layout `app`/`guest`, template PDF F4, dan bersihkan draf awal ([#37](https://github.com/hippa23cirengit/rdm-pesantren23/pull/37))

## 0.1.5 (2026-12-03)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.4...v0.1.5)

### Features

* **report-cards:** samakan cetak rapor RDM Kemenag ukuran F4 (`215mm × 330mm`) dan hadirkan halaman Pengaturan Cetak Global untuk kop serta logo madrasah ([#26](https://github.com/hippa23cirengit/rdm-pesantren23/pull/26))

### Miscellaneous Chores

* **schema:** tambahkan kolom konfigurasi template cetak global pada tabel `school_profiles` ([#24](https://github.com/hippa23cirengit/rdm-pesantren23/pull/24))

## 0.1.4 (2026-12-03)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.3...v0.1.4)

### Features

* **access-control:** kunci akun Super Admin tunggal berbasis NPSN sekolah dan tambahkan peran operasional `admin` (Admin RDM) ([#18](https://github.com/hippa23cirengit/rdm-pesantren23/pull/18))
* **academic:** tambahkan input NIP Kepala Madrasah pada Profil Madrasah dan cetakan rapor ([#22](https://github.com/hippa23cirengit/rdm-pesantren23/pull/22))

### Miscellaneous Chores

* **schema:** tambahkan kolom `mudir_nip` pada tabel `school_profiles` ([#20](https://github.com/hippa23cirengit/rdm-pesantren23/pull/20))

## 0.1.3 (2026-12-03)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.2...v0.1.3)

### Features

* **rdm:** aktifkan secara penuh modul Akademik, Santri, Penilaian Guru, Wali Kelas, Rapor & Leger, serta impor/ekspor Excel (`.xlsx`) ([#15](https://github.com/hippa23cirengit/rdm-pesantren23/pull/15))
* **access-control:** pisahkan dashboard admin, mode kerja multi-peran (*admin* / *guru*), manajemen admin & peran, serta backup/restore `.rdm` ([#16](https://github.com/hippa23cirengit/rdm-pesantren23/pull/16))

## 0.1.2 (2026-12-03)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.1...v0.1.2)

### Miscellaneous Chores

* **docs:** tambahkan dokumen analisis *reverse engineering* e-Rapor `.xlsb` madrasah ([#9](https://github.com/hippa23cirengit/rdm-pesantren23/pull/9))
* **schema:** tambahkan skema database inti RDM, model Eloquent, seeder data fiktif, dan mesin pembantu `XlsxWorkbook` ([#13](https://github.com/hippa23cirengit/rdm-pesantren23/pull/13))

## 0.1.1 (2026-12-03)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/compare/v0.1.0...v0.1.1)

### Features

* **access-control:** tambahkan skema database identitas guru dan kontrol akses granular berbasis permission ([#6](https://github.com/hippa23cirengit/rdm-pesantren23/pull/6))
* **access-control:** implementasikan login Email/NUPTK/NIK, reset kata sandi, dan tema daisyUI `rdm` ([#7](https://github.com/hippa23cirengit/rdm-pesantren23/pull/7))
* **ui:** tambahkan kerangka halaman prototipe modul RDM dan sidebar dinamis berbasis permission ([#8](https://github.com/hippa23cirengit/rdm-pesantren23/pull/8))

## 0.1.0 (2026-12-03)

[Full Changelog](https://github.com/hippa23cirengit/rdm-pesantren23/commits/v0.1.0)

### Miscellaneous Chores

* **foundation:** inisialisasi fondasi arsitektur Modular Monolith Laravel 13, daisyUI 5, skrip `composer check`, dan dokumentasi Diataxis (`a517458`..`286c361`)
* **ci:** alihkan konfigurasi CI dan dokumentasi proyek dari PostgreSQL ke MariaDB ([#5](https://github.com/hippa23cirengit/rdm-pesantren23/pull/5))
