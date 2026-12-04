# Skenario Testing Manual Seluruh Modul

Panduan langkah demi langkah untuk menguji seluruh alur aplikasi **RDM Internal MTs Persis 23** dari kondisi database kosong (`CleanSetupSeeder`) hingga cetak rapor, transisi tahun ajaran, dan cadangan/pemulihan data.

## Urutan Skenario Uji

1. **Login & Setup Awal Madrasah (Akun Super Admin)**
   Masuk menggunakan akun Super Admin (`121232040168`). Pada Dashboard Admin, periksa nomor versi aplikasi di sidebar dan dashboard lalu klik untuk memastikan halaman **Catatan Rilis** (`/catatan-rilis`) terbuka rapi. Lanjut ke menu **Profil Madrasah**, isi nama madrasah, NSM/NPSN, nama & NIP Kepala Madrasah, Waka Kurikulum, serta alamat lalu simpan dan pastikan notifikasi toast hijau muncul di pojok kanan atas. Buka **Pengaturan Akademik**, tambah Tahun Pelajaran baru (misal `2025/2026`), aktifkan **Semester Ganjil**, atur bobot bawaan (misal Sumatif 70%, PTS 0%, PAS 30%), lalu simpan.

2. **Kelola Akun Guru, Peran & Hapus Aman (Super Admin)**
   Buka **Data Guru & Akun**, tambahkan minimal 3 akun guru personal (kombinasi tambah manual dan **Import Excel**): **Guru A** (untuk merangkap Admin RDM + Pengampu), **Guru B** (untuk Pengampu + Wali Kelas + Pembina Ekskul), dan **Guru C** (untuk uji hapus). Uji fitur **Ubah Data**, **Nonaktifkan lalu Aktifkan**, serta **Hapus Akun Guru C** (pastikan modal konfirmasi tema RDM muncul, bukan popup bawaan browser). Buka **Kelola Admin & Peran**, berikan peran **Admin RDM** ke **Guru A**. Pastikan akun Super Admin terkunci dan tidak bisa dinonaktifkan atau dihapus.

3. **Kurikulum, Kelompok Mapel, Mata Pelajaran & KKM Multi-Tingkat (Admin / Super Admin)**
   Buka **Mata Pelajaran & KKM**. Di tab **Master Kurikulum**, uji tambah 1 kurikulum tambahan, ubah, lalu hapus. Di tab **Kelompok Mapel**, buat beberapa kelompok mapel, ubah urutannya, lalu uji hapus 1 kelompok kosong. Di tab **Daftar Mata Pelajaran**, tambahkan beberapa mata pelajaran (manual dan **Import Excel**), termasuk minimal 1 mata pelajaran **lintas tingkat** (VII–IX dengan KKM berbeda per tingkat). Tambahkan 1 mapel salah input lalu uji **Hapus Mapel** (berhasil bila belum dipakai).

4. **Rombel, Wali Kelas & Penugasan Mengajar (Admin / Super Admin)**
   Buka **Kelas / Rombel**, buat rombel `VII A`, `VIII A`, `IX A`, dan 1 rombel salah input `VII Z`. Pastikan akun **Super Admin tidak muncul** pada dropdown Wali Kelas. Tetapkan **Guru B** sebagai Wali Kelas `VII A`. Uji **Ubah Rombel** pada `VII Z` (ubah nama & tingkat) lalu **Hapus Rombel** `VII Z` (harus berhasil). Buka **Mengajar (Pengampu)**, pastikan **Super Admin tidak muncul** pada dropdown pengampu, lalu pasangkan **Guru A** dan **Guru B** pada mapel kelas `VII A`. Setelah terpasang, uji hapus `VII A`, mapel terpakai, dan akun **Guru B** — seluruhnya harus ditolak toast merah karena masih memiliki relasi.

5. **Data Santri (Wajib NISN / Opsional NIS), Pindah Kelas & Mutasi (Admin / Super Admin)**
   Buka **Data Santri**. Uji tambah santri **tanpa NISN** — harus ditolak validasi. Tambahkan beberapa santri baru **dengan NISN saja tanpa NIS** ke `VII A` (uji juga via **Import Excel** tanpa NIS). Tambahkan 1 santri salah input lalu uji **Hapus Santri** (harus berhasil selama belum memiliki riwayat nilai/akademik). Uji **Ubah Data** santri (cek koreksi rombel masih dapat dilakukan sebelum ada nilai). Uji **Pindah Kelas** ke rombel lain dalam tingkat yang sama, lalu uji **Alumni & Mutasi Keluar** untuk 1 santri dan pastikan tercatat di arsip mutasi.

6. **Master Ekstrakurikuler & Pengaturan Cetak Rapor (Admin / Super Admin)**
   Buka **Rapor → Ekstrakurikuler**, tambahkan kegiatan Pramuka dengan pembina **Guru B** dan 1 ekskul kosong untuk uji Edit & Hapus. Buka **Rapor → Pengaturan Cetak**, atur tempat/tanggal rapor, kop surat, dan label tanda tangan lalu simpan.

7. **Mode Guru, Beranda Kelas, Penilaian Sumatif ala RDM & PAS/SAS (Login sebagai Guru A)**
   Keluar dari Super Admin dan masuk menggunakan akun **Guru A**. Pastikan tombol pindah **Mode Admin / Mode Guru** tampil, lalu beralih ke **Mode Guru**. Klik kelas di sidebar **Mata Pelajaran Diampu** dan pastikan mendarat langsung ke tab **Beranda Kelas**. Pastikan Guru A hanya melihat mapel miliknya sendiri dan tidak melihat menu Wali Kelas.
   - Pada tab **Bobot**, atur jam per minggu (JP) dan bobot penilaian lalu simpan.
   - Pada tab **Penilaian → Sumatif (Harian)**, klik **Tambah Nilai**: isi `TP/LM Ke`, tulis `Ringkasan TP/Lingkup Materi`, ubah `Nilai Batas Ketercapaian` (cek angka Interval berubah otomatis), uji **Cari Santri**, ketik nilai massal di header kolom `Nilai` (`00`), cek label **Ketercapaian** berubah langsung, lalu klik **Simpan Nilai**.
   - Pada tabel luar Sumatif, ubah 1 nilai langsung melalui input box ramping dan pastikan menggulir mouse wheel tidak menggeser angka nilai, lalu klik **Simpan Nilai Sumatif**.
   - Klik ikon **Ubah (pensil)** pada header kolom `TP 1` untuk mengedit melalui modal, lalu tambahkan `TP 2` dan uji ikon **Hapus (sampah)** (pastikan modal konfirmasi tema RDM muncul).
   - Uji dropdown **Excel** → Download Template, isi nilai di Excel (termasuk santri tanpa NIS), lalu **Import Nilai Excel**.
   - Buka **PAS / SAS**, isi nilai ujian secara manual dan uji Export/Import Excel, lalu simpan.
   - Kembali ke tab **Penilaian**, cek badge **Belum Dikirim** yang tegas di pojok kanan atas, klik **Kirim Nilai**, pastikan badge berubah menjadi **Terkirim** hijau solid dan seluruh nilai terkunci.

8. **Pembina Ekstrakurikuler & Wali Kelas (Login sebagai Guru B)**
   Masuk menggunakan akun **Guru B**, lengkapi dan kirim nilai mapel ampuannya.
   - Buka **Tugas Tambahan → Ekstrakurikuler (Pramuka)**, klik **Tambah Peserta**, gunakan filter rombel dan pencarian santri, centang beberapa santri atau klik **Pilih Semua Tampil**, lalu klik **Daftarkan (N Santri)** sekaligus. Isi nilai (cek anti-scroll), predikat, dan keterangan lalu simpan. Uji klik **Keluarkan** pada 1 peserta (modal konfirmasi tema RDM).
   - Buka menu **Wali Kelas (VII A)**: cek **Data Santri Kelas** (uji ubah biodata), **Status & Nilai Kelas**, isi **Absensi Santri (S/I/A)**, tambah & hapus **Prestasi Santri**, serta isi dan simpan **Catatan Wali Kelas**.

9. **Monitoring Status Nilai, Buka Kunci & Cetak Rapor (Admin / Wali Kelas)**
   Masuk kembali sebagai **Admin / Super Admin**, buka **Rapor → Status Nilai**, pantau status seluruh mapel, dan uji klik **Buka Kunci** pada 1 mapel (pastikan Guru A dapat mengedit lagi lalu mengirim ulang). Buka **Rapor → Leger & Cetak Rapor**: uji filter tingkat, kelas, dan pencarian; pastikan `Pratinjau Web` sudah tidak ada di dropdown `Lainnya`. Uji cetak **Rapor**, **Nilai**, **Rekap**, **Sampul**, **Identitas**, **Lampiran**, **Legger PDF**, dan **Legger Excel (.xlsx)**:
   - Pastikan **Capaian Kompetensi** otomatis menggunakan teks dari `Ringkasan TP/Lingkup Materi`.
   - Pastikan santri tanpa NIS tampil rapi dengan tanda `-`.
   - Pastikan kolom tanda tangan Wali Kelas mencetak nama & NUPTK **Guru B**.

10. **Pindah Semester, Tahun Ajaran Baru, Arsip Rapor & Backup/Restore (Super Admin)**
    Buka **Pengaturan Akademik**, aktifkan **Semester Genap** pada tahun ajaran yang sama (cek rombel, wali kelas, pengampu, dan santri terbawa otomatis, sementara nilai & absensi baru bersih). Tambahkan tahun ajaran baru pada **Master Tahun Pelajaran** (misal `2026/2027`), lalu jalankan **Buka Tahun Ajaran Baru** (cek modal konfirmasi tema RDM): pastikan santri VII naik ke VIII, VIII naik ke IX, IX menjadi Alumni, dan arsip rapor periode lama tetap dapat dibuka & dicetak lewat menu khusus **Rapor → Arsip Rapor** (`/rapor/arsip`). Terakhir buka **Administrasi → Backup & Restore**: buat & unduh cadangan `.rdm`, ubah 1 data santri sebagai pengujian, lalu **Pulihkan (Restore)** file `.rdm` (modal konfirmasi tema RDM) dan pastikan data kembali utuh. Tutup dengan menguji **Logout** dan halaman **Lupa Password**.
