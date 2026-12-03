# Panduan Prompt Google Stitch — UI Redesign RDM Internal MTs Persis 23 Cirengit

## Cara Pemakaian
1. Buka Google Stitch dan **upload file logo madrasah terlebih dahulu** di kolom lampiran gambar saat memasukkan **Prompt 0**.
2. Jalankan **Prompt 0** terlebih dahulu supaya seluruh palet warna dari logo dan kerangka App Shell (sidebar + navbar) seragam.
3. Lanjutkan copy-paste **Prompt 1 sampai Prompt 8** secara berurutan (isi di dalam blok kode tinggal di-copy mentah tanpa ubahan).
4. Setelah selesai di Stitch, simpan hasil export (HTML/CSS/Tailwind) ke satu folder di root project (misalnya `stitch-design/`), lalu minta asisten untuk mengimplementasikannya ke Blade/daisyUI aplikasi kita.

---

## PROMPT 0 — Project Base, Ekstraksi Warna Logo & App Shell (Jalankan Pertama)

```text
Design a clean, modern, high-legibility institutional school web application (Rapor Digital Madrasah / RDM) for "MTs Persis 23 Cirengit".
CRITICAL LOGO & COLOR RULE:
- Use the uploaded logo image as the primary brand logo in the sidebar header, login page, and school profile card.
- Extract the primary, secondary, and accent color palette directly from the uploaded logo (keep background light/clean warm off-white, high contrast dark slate text, soft borders, NO flashy gradients, NO glassmorphism blurs, NO emojis).
- Style: Refined Islamic educational ERP — crisp 1px borders, subtle rounded corners (8px-10px), compact dense data tables with sticky headers, clear hierarchy, generous whitespace inside modals.
- Language: ALL visible UI text, labels, buttons, badges, placeholders, and navigation MUST be in formal Bahasa Indonesia as written in quotes below.

GLOBAL APP SHELL (Desktop 1440px + Mobile Drawer):
- Left fixed sidebar (260px):
  - Top brand bar: Uploaded Logo + "RDM Internal" + subtitle "MTs Persis 23 Cirengit".
  - Two workspace menus (shown based on active mode):
    - Admin Mode menu: "Dashboard", "Profil Madrasah", group PENGATURAN -> "Lembaga" ("Pengaturan Akademik", "Mata Pelajaran & KKM", "Kelas / Rombel"), "Guru" ("Data Guru & Akun", "Mengajar (Pengampu)"), "Santri" ("Data Santri", "Pindah Kelas", "Naik Kelas", "Alumni & Mutasi Keluar"), "Rapor" ("Ekstrakurikuler", "Pengaturan Cetak", "Status Nilai", "Leger & Cetak Rapor"), group ADMINISTRASI -> "Kelola Admin & Peran", "Backup & Restore".
    - Guru Mode menu: "Dashboard", group MATA PELAJARAN DIAMPU -> expandable subject list (e.g. "Fiqih" -> "VII A [Terkirim]", "VIII A [Belum]"), group TUGAS TAMBAHAN -> "Ekstrakurikuler", "Wali Kelas (VII A)" ("Data Santri Kelas", "Status & Nilai Kelas", "Absensi & Kepribadian", "Prestasi Santri", "Catatan & Rapor Kelas").
  - Bottom sidebar footer: User name, NUPTK/email, and "Keluar" button.
- Top navbar (56px): Mobile menu trigger + Page Title on left; Workspace Mode Switcher segmented pill ["Mode Admin" | "Mode Guru"] + Badge "Periode: 2025/2026 • Ganjil" on right.
- Generate the Desktop App Shell frame and Design Token Sheet first using the uploaded logo.
```

---

## PROMPT 1 — Autentikasi (`/masuk`, `/lupa-password`, `/reset-password`)

```text
Using the established design system and uploaded logo:
Design 3 clean authentication screens in Bahasa Indonesia (centered card layout over subtle neutral canvas, no marketing hero bloat):
1. Login Page ("Masuk"):
   - Top of card displays the uploaded logo + "RDM Internal MTs Persis 23 Cirengit".
   - Heading: "Masuk ke Aplikasi", subtitle: "Gunakan Email, NUPTK, NIK, atau NPSN yang terdaftar".
   - Input 1: Label "Email, NUPTK, NIK, atau NPSN", placeholder "Contoh: 121232040168 atau nama@sekolah.sch.id".
   - Input 2: Label "Kata Sandi" (password field with eye toggle).
   - Row: Checkbox "Ingat saya di perangkat ini" on left + link "Lupa kata sandi?" on right.
   - Full-width primary button: "Masuk".
2. Forgot Password Page ("Lupa Kata Sandi"):
   - Title: "Reset Kata Sandi", subtitle: "Masukkan alamat email terdaftar untuk menerima tautan atur ulang sandi".
   - Input: "Alamat Email", primary button: "Kirim Tautan Reset", secondary link: "Kembali ke Halaman Masuk".
3. Reset Password Page ("Atur Ulang Kata Sandi"):
   - Inputs: "Alamat Email", "Kata Sandi Baru", "Konfirmasi Kata Sandi Baru", primary button: "Simpan Kata Sandi Baru".
```

---

## PROMPT 2 — Dashboard Admin & Dashboard Guru (`/beranda`)

```text
Using the established App Shell and color palette from the uploaded logo, design TWO Dashboard screens in Bahasa Indonesia:
1. Dashboard Admin (when "Mode Admin" is active):
   - Top row: 4 clickable summary KPI cards in a 4-column grid:
     - "Guru" (count e.g. 24, subtitle "Pendidik & staf aktif", small badge "Master")
     - "Santri" (count e.g. 180, subtitle "Santri aktif VII–IX", small badge "Master")
     - "Kelas" (count e.g. 6, subtitle "Rombel periode aktif", small badge "Master")
     - "Ekstrakurikuler" (count e.g. 5, subtitle "Kegiatan terdaftar", small badge "Master")
   - Middle card: "Info RDM Internal — MTs Persis 23 Cirengit" with right badge "RDM Internal v1.0", subtitle "Periode Aktif: 2025/2026 • Semester Ganjil", short description paragraph, and quick action buttons: "Profil Madrasah", "Atur Pengampu", "Pantau Status Nilai".
   - Bottom card: "Aktivitas" (subtitle: "Catatan masuk sistem dan perubahan administrasi terbaru"), search input "Cari Aktivitas" + "Cari" button, and compact table with columns: "Pengguna & Aktivitas", "Level" (badge), "Status" (green "Berhasil" / red "Gagal"), "Waktu".
2. Dashboard Guru (when "Mode Guru" is active):
   - Top card: "Data Diri Guru & Hak Akses" showing Nama Pengguna, Email, NUPTK, NIK, and active role badges.
   - Middle card: "Input Nilai Mapel — Mata Pelajaran & Kelas yang Diampu" showing 2-column subject cards (e.g. "Fiqih", "Bahasa Arab") with clickable class pill buttons colored green for "(Terkirim)" and primary for "(Belum)".
   - Bottom card: "Tugas Tambahan — Wali Kelas & Pembina Ekstrakurikuler" with shortcut buttons: "Data Santri Kelas", "Status & Nilai Kelas", "Absensi & Kepribadian", "Prestasi Santri", "Catatan & Rapor Kelas".
```

---

## PROMPT 3 — Lembaga & Pengaturan Akademik

```text
Using the App Shell and logo palette, design 5 Institutional & Academic Setup screens in Bahasa Indonesia:
1. Profil Madrasah (`/lembaga/profil`):
   - Card "Identitas Lembaga & Pimpinan" displaying the uploaded logo on top beside live school name/NSM/NPSN preview.
   - 2-column form inputs: "Nama Madrasah / Pesantren", "Alamat Lengkap", "NSM", "NPSN", "Mudir / Kepala Madrasah", "Waka Kurikulum", "Nomor Telepon", and bottom-right primary button "Simpan Profil".
2. Pengaturan Akademik (`/akademik`):
   - Top 2-column summary cards: "Profil Madrasah" (with button "Ubah Profil" & "Atur Periode Aktif") and "Periode, Bobot & Syarat Kenaikan" (showing Tahun Pelajaran, Titimangsa Rapor, Bobot NH/PTS/PAS, Hadir Min %, Maks Mapel < KKM, Sikap Min).
   - Table 1: "Daftar Rombel & Wali Kelas" with button "Atur Pengampu" per row.
   - Table 2: "Daftar Mata Pelajaran & Guru Pengampu".
   - Also show the clean modal "Atur Periode Aktif & Kriteria Penilaian".
3. Mata Pelajaran & KKM (`/lembaga/mapel`):
   - Top tab bar: ["Daftar Mata Pelajaran" | "Kelompok Mapel"].
   - Header actions: "Kelola Kelompok", "Import Excel" (outline), "Tambah Mata Pelajaran" (primary).
   - Table columns: "Kode", "Mata Pelajaran", "Kelompok" (badge), "Tingkat", "KKM", "Aksi" ("Ubah").
   - Also show a clean modal "Import Mata Pelajaran & KKM via Excel" containing step 1 button "Download Template Excel" and step 2 file dropzone "Unggah File Excel (.xlsx / .csv)".
4. Kelas / Rombel (`/lembaga/kelas`):
   - Card "Daftar Rombongan Belajar & Wali Kelas" with top-right primary button "Tambah Rombel".
   - Table columns: "Nama Rombel", "Tingkat", "Jumlah Santri", and inline Select Dropdown column "Wali Kelas" per row + bottom-right primary button "Simpan Wali Kelas".
5. Mengajar / Pengampu (`/guru/mengajar`):
   - Card "Penugasan Guru Mengajar per Kelas".
   - Filter bar: Dropdown "Pilih Kelas / Rombel" + button "Tampilkan Mapel Kelas".
   - Table showing subjects for selected grade with columns: "Kode", "Mata Pelajaran", "Kelompok", "KKM", and inline Select Dropdown "Guru Pengampu" + bottom-right button "Simpan Pengampu".
```

---

## PROMPT 4 — Data Guru, Kelola Admin & Backup

```text
Using the App Shell and logo palette, design 4 Access Control & Administration screens in Bahasa Indonesia (IMPORTANT: NO role checkboxes inside User Create or User Edit forms):
1. Data Guru & Akun (`/pengguna`):
   - Header actions: "Import Excel" (outline) and "Tambah Pengguna" (primary).
   - Search bar: "Cari Guru / Staf" (Nama, email, NUPTK, atau NIK).
   - Table columns: "Nama", "Email", "NUPTK", "NIK", "Peran" (badges), "Status" (Aktif/Nonaktif badge), and compact dropdown button "Aksi" containing menu items: "Lihat Detail", "Ubah Data", "Nonaktifkan/Aktifkan".
   - Include clean modal "Tambah Akun Guru / Staf" with fields: Nama Lengkap, Alamat Email, NUPTK (Opsional), NIK (Opsional), info banner "Kata sandi bawaan otomatis disetel menjadi 123456@MTspersis23 jika dikosongkan", Kata Sandi (Opsional), Konfirmasi Kata Sandi, checkbox "Akun langsung aktif" (NO role checkboxes).
   - Include clean modal "Import Akun Guru & Staf via Excel" with "Download Template Excel" button + file upload input.
2. Detail & Ubah Akun (`/pengguna/{id}` & `/pengguna/{id}/edit`):
   - Detail card showing read-only profile fields + "Peran Aktif" badges + "Izin Granular" tags + bottom card "Ringkasan Penugasan Aktif" (Wali Kelas, Pembina Ekstrakurikuler, Mata Pelajaran Diampu).
3. Kelola Admin & Peran (`/administrasi/peran`):
   - Top card: "Penugasan Admin & Pimpinan Madrasah" — table listing all active teachers/staff with columns: "Nama Pengguna", "Identitas", "Tugas Akademik Aktif" (read-only badges), and 3 centered checkbox columns: "Super Admin", "Proktor / Kepala TU", "Mudir" + primary button "Simpan Pengaturan Admin & Peran".
   - Bottom card: "Daftar Peran & Izin Granular" (reference table of all roles and permission tags).
4. Backup & Restore (`/administrasi/backup-restore`):
   - 2-column layout (2/3 left, 1/3 right):
   - Left card: "Buat Cadangan Data (.rdm)" with primary button "Buat Backup Sekarang" and archive table ("Nama File Cadangan", "Waktu Dibuat", "Ukuran", "Dibuat Oleh", "Unduh" button).
   - Right card: "Restore Data" with file upload input ".rdm", warning alert banner, and full-width danger outline button "Pulihkan Data".
```

---

## PROMPT 5 — Data Santri Lengkap & Mutasi

```text
Using the App Shell and logo palette, design 5 Student Management screens in Bahasa Indonesia:
1. Data Santri (`/santri`):
   - Header actions: "Alumni & Mutasi", "Import Excel" (outline), "Tambah Santri" (primary).
   - Filter bar: Dropdown "Filter Rombel" + Search input "Cari Santri" + "Terapkan Filter".
   - Table columns: "NIS", "NISN", "Nama Santri", "L/P", "TTL", "Rombel" (badge), "Status" ("Aktif"), and compact dropdown button "Aksi" ("Lihat Detail", "Ubah Data").
   - Wide spacious modal (`max-w-5xl` / large modal) "Tambah Santri Baru" organized cleanly into 3 boxed sections without crowding:
     - Section "1. Identitas Pribadi Santri": NIS, NISN, Rombel Penempatan, Nama Lengkap Santri, Jenis Kelamin, Tempat Lahir, Tanggal Lahir, Agama, Status Keluarga, Anak Ke, Telpon Santri, Alamat Santri.
     - Section "2. Asal Sekolah & Penerimaan": Sekolah Nama Asal, Tanggal Diterima, Terima di Kelas.
     - Section "3. Data Orang Tua & Wali": Nama Ayah, Pekerjaan Ayah, Nama Ibu, Pekerjaan Ibu, Alamat Orang Tua, Nama Wali, Pekerjaan Wali, Alamat Wali.
   - Also show clean "Import Data Santri via Excel" modal with "Download Template Excel" button and file upload input.
2. Detail & Edit Biodata Santri (`/santri/{id}`):
   - Clean 2-column detail overview grouped into "Identitas Pribadi" and "Penerimaan & Keluarga" + bottom table "Riwayat Penempatan Kelas".
3. Pindah Kelas (`/santri/pindah-kelas`):
   - Top card form: Pilih Santri, Rombel Tujuan, Tanggal Pindah, Alasan Pindah + button "Proses Pindah Kelas".
   - Bottom table: "Riwayat Pindah Kelas".
4. Naik Kelas (`/santri/naik-kelas`):
   - Filter "Rombel Asal" + dropdown "Tujuan Kenaikan / Kelulusan" (including option "Lulus (Arsipkan ke Alumni)") + checklist table of students + button "Proses Kenaikan / Kelulusan".
5. Alumni & Mutasi Keluar (`/santri/alumni-mutasi`):
   - Table with category badges ("Alumni (Lulus)" vs "Pindah Keluar" vs "Berhenti") + top-right button "Catat Mutasi Keluar" opening modal.
```

---

## PROMPT 6 — Penilaian Guru Mapel & Status Nilai

```text
Using the App Shell and logo palette, design 5 Teacher Grading & Monitoring screens in Bahasa Indonesia:
1. Context Header Bar (shared on Penilaian screens):
   - Segmented navigation tabs: ["Beranda Kelas" | "Bobot" | "Penilaian"].
   - Right side: Subject-Classroom selector + badges "Fiqih • VII A", "KKM 75", and status badge "Terkirim" (green) or "Belum Dikirim" (amber).
2. Rekap Penilaian (`/penilaian`):
   - Header actions: "Sumatif (Harian)", "PAS / SAS", and green primary button "Kirim Nilai" (opens confirmation modal).
   - Table columns: "No", "NIS / NISN", "Nama Santri", "Rerata Sumatif", "PTS" (if active), "PAS / SAS", "Nilai Rapor" (bold primary), "Predikat", "Ketuntasan" ("Tuntas" green / "Belum Tuntas" red).
3. Bobot Penilaian (`/penilaian/bobot`):
   - Input "Jumlah Jam Perminggu" + boxed section "Bobot Nilai" with info alert and 3 numeric cards: "Sumatif / Nilai Harian (Rasio)" showing live %, "PTS (Rasio Opsional)", "PAS / SAS (Rasio)" + "Simpan Bobot" button.
4. Input Nilai Sumatif (`/penilaian/sumatif`):
   - Header actions: "Kembali", "Download Template / Export Excel", "Import Excel", "Tambah Nilai Harian".
   - Wide spreadsheet-style input table with columns: "No", "NISN", "Nama Santri", "L/P", dynamic columns "Sumatif 1", "Sumatif 2", "Sumatif 3" (compact numeric inputs), "Rerata (RPH)", plus column delete actions and bottom-right "Simpan Nilai Sumatif".
5. Input Nilai PAS / SAS (`/penilaian/sas`) & Status Nilai (`/rapor/status-nilai`):
   - On PAS/SAS: Bulk fill bar ("Isi Nilai PAS Massal" + "Terapkan ke Semua"), Export/Import Excel buttons, and student score input table ("Nilai PTS", "Nilai PAS / SAS").
   - On Status Nilai: Rombel selector + overall Progress Bar card ("Progres Kirim Nilai XX%") + table with "Mata Pelajaran", "Guru Pengampu", "Santri Terisi", "Status Nilai" ("Terkirim" / "Belum Dikirim"), and "Buka Kunci" action button.
```

---

## PROMPT 7 — Wali Kelas & Pembina Ekstrakurikuler

```text
Using the App Shell and logo palette, design 5 Homeroom & Extracurricular screens in Bahasa Indonesia:
1. Master & Penilaian Ekstrakurikuler (`/rapor/ekstrakurikuler` & `/tugas-tambahan/ekstrakurikuler`):
   - Master table of extracurriculars with Coordinator & Schedule + dropdown "Aksi".
   - Mentor scoring screen: Extracurricular selector + "Tambah Peserta" button + table with inline numeric Score, Predicate dropdown ("Sangat Baik", "Baik", "Cukup", "Kurang"), and Note input + "Simpan Nilai Ekskul".
2. Workspace Wali Kelas (`/wali-kelas`):
   - Top card: "Pantau Progres Setoran Nilai — Rombel VII A" with unlock button.
   - Bottom card: "Rekap Absensi, Ekstrakurikuler, Sikap & Catatan Wali Kelas" showing S/I/A, Ekskul, Rata Sikap, Belum Tuntas count, Catatan, and Kenaikan badge ("Memenuhi Syarat" / "Perlu Pembinaan").
3. Absensi & 6 Aspek Kepribadian (`/wali-kelas/absensi-kepribadian`):
   - Dense horizontal matrix table: Nama Santri + compact number inputs for "Sakit", "Izin", "Alpha", "Ibadah", "Akhlaq", "Kerajinan", "Disiplin", "Rapih", "Bersih" + "Simpan Absensi & Kepribadian".
4. Prestasi Santri (`/wali-kelas/prestasi`):
   - Table of academic/non-academic achievements with delete button + modal "Tambah Prestasi Santri".
5. Catatan Wali Kelas & Keputusan Kenaikan (`/wali-kelas/catatan`):
   - Table with Nama Santri, Belum Tuntas count, Rata Sikap, inline Textarea "Catatan Wali Kelas", and Status dropdown ("Otomatis" / "Naik / Lulus" / "Perlu Pembinaan") + "Buka Leger & Cetak Rapor" shortcut.
```

---

## PROMPT 8 — Pengaturan Cetak, Leger & Rapor

```text
Using the App Shell and logo palette, design 2 Report Card & Ledger screens in Bahasa Indonesia:
1. Pengaturan Cetak Rapor (`/rapor/pengaturan-cetak`):
   - Form card "Pengaturan Cetak Rapor & Leger" with inputs: "Tempat Cetak (Titimangsa)", "Tanggal Rapor", "Batas Peringkat Ditampilkan di Rapor", "Teks Watermark (Opsional)", checkbox "Tampilkan watermark pada halaman cetak PDF rapor", and primary button "Simpan Pengaturan Cetak".
2. Leger & Cetak Rapor (`/rapor`):
   - Top card: "Cetak Massal & Daftar Rapor Santri" with Rombel selector and action toolbar: "Cetak Sampul Massal", "Cetak Biodata Massal", "Leger PDF", "Leger Excel (.xlsx)", and primary button "Cetak Semua Rapor (Batch)". Student table has per-row buttons: "Pratinjau", "Sampul", "Biodata", "Rapor Nilai".
   - Middle card: "Leger Nilai Kelas" wide matrix table showing Peringkat (#1, #2...), NIS, Nama Santri, Subject columns (FQH, AQD, ARB, MTK, THF...), Jumlah, Rata-rata, S/I/A.
   - Bottom card: "Pratinjau Lembar Rapor Santri" displaying header metadata box, Subject scores table (with Nilai Angka, Nilai Huruf, Predikat, Rata Kelas), plus 2-column bottom grid for 6 Kepribadian aspects and Ekskul + Ketidakhadiran + Catatan Wali Kelas.
```
