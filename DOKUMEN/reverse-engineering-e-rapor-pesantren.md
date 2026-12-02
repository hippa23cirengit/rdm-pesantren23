# Reverse Engineering — E-Rapor Pesantren

## 1. Identitas dan ruang lingkup

| Item | Temuan dari workbook |
|---|---|
| Nama aplikasi pada Ribbon | E-RAPOR PESANTREN |
| Nama pada halaman beranda | RAPOR PESANTREN |
| Versi yang ditampilkan | 2023.b12 |
| Format sumber | Excel Binary Workbook (`.xlsb`) |
| Sekolah pada workbook | MTs Persis 23 Cirengit |
| Data tahun pelajaran yang tampak | 2025/2026, 2026/2027, 2027/2028 |
| Tingkat/kelas yang disiapkan | VII A, VIII A, IX A |
| Struktur internal | 31 worksheet, VBA project, custom Ribbon, formula, named ranges, validasi data |

**Kesimpulan awal:** workbook ini adalah aplikasi administrasi dan pengolahan rapor pesantren berbasis Microsoft Excel. Excel berperan sebagai antarmuka, penyimpanan data, mesin formula, dan media keluaran/cetak. Ribbon khusus menyediakan navigasi fungsi aplikasi.

Dokumen ini memetakan fungsi yang dapat dibuktikan dari nama menu, struktur worksheet, label, formula, dan hubungan antarsheet. Perilaku yang hanya dapat dipastikan dari kode VBA atau pengujian langsung ditandai sebagai belum terverifikasi.

## 2. Ringkasan fungsi aplikasi

Aplikasi mendukung kelompok pekerjaan berikut:

1. Mengatur referensi lembaga, kelas, tahun pelajaran, semester, tanggal rapor, bobot nilai, KKM, predikat, dan syarat kenaikan kelas.
2. Mengelola data siswa dan data guru.
3. Mencatat siswa keluar/pindah.
4. Mengatur daftar mata pelajaran untuk kelas VII, VIII, dan IX.
5. Mengelola absensi per kelas dan per semester.
6. Menginput nilai mata pelajaran untuk enam semester.
7. Menginput nilai UAP/ujian.
8. Menginput nilai ekstrakurikuler dan sikap.
9. Menyusun catatan wali kelas.
10. Menghitung/menyajikan ketuntasan peserta didik.
11. Menghasilkan tampilan rapor dan daftar kumpulan nilai (leger).

## 3. Peta menu aplikasi (berdasarkan Custom Ribbon)

Ribbon bernama **E-RAPOR PESANTREN Versi 2023.b12**. Ribbon menggantikan tampilan tab Excel standar tertentu dan membagi fitur menjadi enam grup.

| Grup Ribbon | Menu/tombol | Tujuan yang terlihat |
|---|---|---|
| Pengaturan Aplikasi | Beranda | Kembali ke halaman utama |
| Pengaturan Aplikasi | SetMacro | Membuka pengaturan keamanan macro Excel |
| Pengaturan Aplikasi | Cek Bahasa | Pemeriksaan bahasa |
| Pengaturan Aplikasi | Simpan | Menyimpan workbook |
| Pengaturan Aplikasi | Tutup Program | Menutup program/workbook |
| Input Data | Referensi | Pengaturan data referensi |
| Input Data | Daftar Guru | Pengelolaan data guru |
| Input Data | Daftar Siswa | Pengelolaan data siswa |
| Input Data | Input Pelajaran | Pengaturan daftar mata pelajaran |
| Kehadiran | Siswa Keluar | Pencatatan siswa keluar/pindah |
| Kehadiran | Absen Kelas 1, 2, 3 | Absensi untuk tiga tingkat kelas |
| Input Nilai | Nilai UAP | Input nilai ujian |
| Input Nilai | Semester 1–6 | Input nilai pengetahuan per semester |
| Input Nilai | Ekstra Semester 1–2, 3–4, 5–6 | Input nilai ekstrakurikuler per pasangan semester |
| Catatan dan Ketuntasan | Ketuntasan Kelas 1, 2, 3 | Rekap ketuntasan per tingkat |
| Catatan dan Ketuntasan | Catatan Kelas 1, 2, 3 | Catatan wali kelas per tingkat |
| Cetak Rapor dan Leger | Leger | Daftar kumpulan nilai |
| Cetak Rapor dan Leger | Bagian 1 | Tampilan/keluaran rapor bagian 1 |
| Cetak Rapor dan Leger | Bagian 2 | Tampilan/keluaran rapor bagian 2 |

Nama callback VBA yang tercantum pada Ribbon antara lain `Beranda`, `Cek_Bahasa`, `simpan`, `referensi`, `guru`, `siswa`, `mapelpersis`, `siswaout`, `absen1`–`absen3`, `nujian`, `nrp1s1`–`nrp3s2`, `ekstra1`–`ekstra3`, `ketuntasan1`–`ketuntasan3`, `catatanwk1`–`catatanwk3`, `leger`, `rp1`, dan `rp2`.

> Batas pemeriksaan: file memang mengandung `xl/vbaProject.bin`, tetapi isi prosedur VBA belum berhasil didekompilasi dalam pemeriksaan ini. Karena itu, callback di atas membuktikan adanya titik aksi pada Ribbon, bukan rincian kode yang dijalankan oleh setiap macro.

## 4. Inventaris 31 worksheet

### 4.1 Sheet referensi dan konfigurasi

| Worksheet | Status | Peran yang teridentifikasi |
|---|---|---|
| `home` | Terlihat | Halaman beranda, identitas aplikasi/sekolah, versi, tanggal, serta navigasi awal |
| `referensi` | Terlihat | Parameter utama aplikasi: tingkat, kelas, program, wali kelas, tahun pelajaran, tanggal rapor, semester, bobot nilai, predikat, KKM/ketuntasan, syarat kenaikan, dan daftar ekstrakurikuler |
| `list` | Terlihat | Tabel referensi/range dinamis untuk dropdown dan lookup, seperti daftar guru, siswa, kelas, tahun pelajaran, serta daftar lainnya |
| `rumus` | Terlihat | Sheet perantara/helper yang menyusun daftar dan indeks data siswa, guru, kelas, semester, serta mata pelajaran untuk dipakai formula sheet lain |
| `mapelpersis` | Terlihat | Master mata pelajaran pesantren per kelas dan kelompok bidang kajian; juga berisi daftar mata pelajaran yang dipakai untuk lookup |

### 4.2 Sheet data master

| Worksheet | Status | Peran yang teridentifikasi |
|---|---|---|
| `siswa` | Terlihat | Data identitas dan biodata siswa, termasuk nomor induk, identitas dasar, data keluarga, alamat, sekolah asal, dan informasi administrasi lain |
| `siswaout` | Terlihat | Catatan siswa keluar/pindah, tanggal, kelas/semester, alasan, sekolah tujuan, alamat, dan nomor surat |
| `guru` | Terlihat | Data guru: identitas, tempat/tanggal lahir, jenis kelamin, nomor kepegawaian, pendidikan, tugas, rekening, dan alamat |

### 4.3 Sheet kehadiran

| Worksheet | Status | Peran yang teridentifikasi |
|---|---|---|
| `absen1` | Terlihat | Absensi kelas VII A untuk semester ganjil dan genap |
| `absen2` | Terlihat | Absensi kelas VIII A untuk semester ganjil dan genap |
| `absen3` | Terlihat | Absensi kelas IX A untuk semester ganjil dan genap |

Struktur absensi menampilkan siswa, jenis kelamin, bulan-bulan pembelajaran, dan rekap kehadiran. Label rekap yang terlihat mencakup sakit, izin, dan absen/alpa. Sheet per kelas memiliki pola yang hampir sama.

### 4.4 Sheet nilai mata pelajaran

| Worksheet | Status | Peran yang teridentifikasi |
|---|---|---|
| `nrp1s1` | Terlihat | Nilai pengetahuan kelas VII, semester ganjil |
| `nrp1s2` | Terlihat | Nilai pengetahuan kelas VII, semester genap |
| `nrp2s1` | Terlihat | Nilai pengetahuan kelas VIII, semester ganjil |
| `nrp2s2` | Terlihat | Nilai pengetahuan kelas VIII, semester genap |
| `nrp3s1` | Terlihat | Nilai pengetahuan kelas IX, semester ganjil |
| `nrp3s2` | Terlihat | Nilai pengetahuan kelas IX, semester genap |
| `rekapr` | **Tersembunyi** | Sheet kalkulasi/rekap nilai yang menjadi perantara bagi rapor dan pengolahan nilai; memuat banyak formula dan referensi ke data nilai |

Enam sheet `nrp*` menggunakan pola kolom berulang untuk banyak mata pelajaran dan siswa. Header yang teramati menunjukkan nilai per komponen/penilaian dan nilai KBM. Rincian komponen penilaian perlu diverifikasi per kolom sebelum dijadikan spesifikasi final.

### 4.5 Sheet nilai ekstrakurikuler, sikap, dan catatan wali kelas

| Worksheet | Status | Peran yang teridentifikasi |
|---|---|---|
| `ne1` | Terlihat | Nilai sikap sosial dan ekstrakurikuler kelas VII |
| `ne2` | Terlihat | Nilai sikap sosial dan ekstrakurikuler kelas VIII |
| `ne3` | Terlihat | Nilai sikap sosial dan ekstrakurikuler kelas IX |
| `catatanwk1` | Terlihat | Catatan wali kelas VII, pilihan/daftar deskripsi dan catatan per siswa |
| `catatanwk2` | Terlihat | Catatan wali kelas VIII |
| `catatanwk3` | Terlihat | Catatan wali kelas IX |

Sheet ekstrakurikuler menampilkan beberapa slot kegiatan ekstrakurikuler, nilai semester 1 dan 2, serta predikat. Sheet catatan wali kelas menyimpan kumpulan deskripsi yang dapat dipakai untuk menyusun catatan siswa; formula menggabungkan nama siswa dengan deskripsi yang dipilih/diisi.

### 4.6 Sheet ketuntasan, ujian, dan keluaran rapor

| Worksheet | Status | Peran yang teridentifikasi |
|---|---|---|
| `ketuntasan1` | Terlihat | Rekap ketuntasan peserta didik kelas VII untuk dua semester |
| `ketuntasan2` | Terlihat | Rekap ketuntasan peserta didik kelas VIII untuk dua semester |
| `ketuntasan3` | Terlihat | Rekap ketuntasan peserta didik kelas IX untuk dua semester |
| `nujian` | Terlihat | Input nilai ujian/UAP per peserta dan mata pelajaran |
| `rp1` | Terlihat | Template/lembar rapor bagian 1, dengan identitas siswa, tahun pelajaran, kelas, dan informasi hasil belajar |
| `rp2` | Terlihat | Template/lembar rapor bagian 2, dengan identitas santri, semester, tahun pembelajaran, bidang kajian, mata pelajaran, nilai angka/huruf, dan rata-rata kelas |
| `leger` | Terlihat | Daftar kumpulan nilai per siswa dan mata pelajaran untuk kelas/semester terpilih |

**Sheet tersembunyi yang teridentifikasi:** `rekapr`. Tidak boleh dianggap sebagai sheet tidak berguna; formula pada sheet ini menunjukkan peran penting sebagai bagian dari kalkulasi nilai.

## 5. Aktor sistem

Aktor berikut merupakan pemetaan konseptual dari fungsi workbook, bukan daftar role login yang terbukti. Workbook ini tidak memperlihatkan mekanisme autentikasi pengguna seperti aplikasi web.

| Aktor konseptual | Tanggung jawab yang relevan |
|---|---|
| Operator/Admin sekolah | Mengatur referensi, data guru/siswa, daftar mata pelajaran, serta mengelola data lintas kelas |
| Guru mata pelajaran | Menginput nilai mata pelajaran dan nilai ujian pada sheet/menu yang disediakan |
| Wali kelas | Memeriksa data kelas, absensi, nilai sikap/ekstrakurikuler, catatan, ketuntasan, dan rapor |
| Pimpinan/kurikulum | Menggunakan rekap nilai, ketuntasan, leger, dan keluaran rapor untuk pemantauan/administrasi |

Satu orang dapat menjalankan lebih dari satu peran. Pemisahan aktor ini adalah interpretasi proses bisnis; tidak ditemukan bukti kontrol hak akses per pengguna pada struktur yang diperiksa.

## 6. Daftar use case

Daftar berikut diturunkan dari menu Ribbon dan worksheet yang tersedia. Status **terbukti secara struktur** berarti ada menu/sheet/label yang mendukung fungsi tersebut; bukan berarti seluruh perilaku macro sudah diuji.

| ID | Use case | Aktor utama | Bukti pada workbook |
|---|---|---|---|
| UC-01 | Melihat beranda aplikasi | Semua pengguna | `home`, tombol Beranda |
| UC-02 | Mengatur referensi akademik | Operator/Admin | Menu Referensi, `referensi` |
| UC-03 | Mengelola data guru | Operator/Admin | Menu Daftar Guru, `guru` |
| UC-04 | Mengelola data siswa | Operator/Admin | Menu Daftar Siswa, `siswa` |
| UC-05 | Mencatat siswa keluar/pindah | Operator/Admin | Menu Siswa Keluar, `siswaout` |
| UC-06 | Mengatur mata pelajaran pesantren | Operator/Kurikulum | Menu Input Pelajaran, `mapelpersis` |
| UC-07 | Mencatat absensi siswa kelas VII | Wali kelas/Operator | Menu Absen Kelas 1, `absen1` |
| UC-08 | Mencatat absensi siswa kelas VIII | Wali kelas/Operator | Menu Absen Kelas 2, `absen2` |
| UC-09 | Mencatat absensi siswa kelas IX | Wali kelas/Operator | Menu Absen Kelas 3, `absen3` |
| UC-10 | Menginput nilai mata pelajaran semester 1 | Guru mapel | Menu Semester 1, `nrp1s1` |
| UC-11 | Menginput nilai mata pelajaran semester 2 | Guru mapel | Menu Semester 2, `nrp1s2` |
| UC-12 | Menginput nilai mata pelajaran semester 3 | Guru mapel | Menu Semester 3, `nrp2s1` |
| UC-13 | Menginput nilai mata pelajaran semester 4 | Guru mapel | Menu Semester 4, `nrp2s2` |
| UC-14 | Menginput nilai mata pelajaran semester 5 | Guru mapel | Menu Semester 5, `nrp3s1` |
| UC-15 | Menginput nilai mata pelajaran semester 6 | Guru mapel | Menu Semester 6, `nrp3s2` |
| UC-16 | Menginput nilai UAP/ujian | Guru mapel/Operator | Menu Nilai UAP, `nujian` |
| UC-17 | Menginput nilai ekstrakurikuler | Wali kelas/Operator | Menu Ekstra Semester 1–2/3–4/5–6, `ne1`–`ne3` |
| UC-18 | Mengisi nilai sikap sosial | Wali kelas | `ne1`–`ne3`, label nilai sikap sosial |
| UC-19 | Menyusun catatan wali kelas | Wali kelas | Menu Catatan Kelas 1–3, `catatanwk1`–`catatanwk3` |
| UC-20 | Melihat/mengelola ketuntasan peserta didik | Wali kelas/Kurikulum | Menu Ketuntasan Kelas 1–3, `ketuntasan1`–`ketuntasan3` |
| UC-21 | Menyusun daftar kumpulan nilai (leger) | Wali kelas/Kurikulum | Menu Leger, `leger` |
| UC-22 | Menampilkan/mencetak rapor bagian 1 | Wali kelas | Menu Bagian 1, `rp1` |
| UC-23 | Menampilkan/mencetak rapor bagian 2 | Wali kelas | Menu Bagian 2, `rp2` |
| UC-24 | Menyimpan pekerjaan | Semua pengguna | Tombol Simpan |
| UC-25 | Menutup aplikasi | Semua pengguna | Tombol Tutup Program |
| UC-26 | Memeriksa bahasa | Operator/Admin | Tombol Cek Bahasa |

### 6.1 Use case diagram (konseptual)

```mermaid
flowchart LR
    OP[Operator / Admin]
    GM[Guru Mata Pelajaran]
    WK[Wali Kelas]
    KP[Pimpinan / Kurikulum]

    subgraph APP["E-Rapor Pesantren"]
      REF((Atur Referensi))
      MST((Kelola Data Guru dan Siswa))
      MAP((Atur Mata Pelajaran))
      ABS((Kelola Absensi))
      NIL((Input Nilai Mapel dan UAP))
      EKS((Input Sikap dan Ekstrakurikuler))
      CAT((Buat Catatan Wali Kelas))
      KET((Rekap Ketuntasan))
      LEG((Lihat Leger))
      RAP((Tampilkan/Cetak Rapor))
      SIM((Simpan dan Tutup))
    end

    OP --> REF
    OP --> MST
    OP --> MAP
    OP --> ABS
    OP --> NIL
    OP --> EKS
    GM --> NIL
    WK --> ABS
    WK --> EKS
    WK --> CAT
    WK --> KET
    WK --> RAP
    KP --> KET
    KP --> LEG
    KP --> RAP
    OP --> SIM
    GM --> SIM
    WK --> SIM
```

Diagram ini adalah interpretasi peran kerja. Tidak ada bukti bahwa workbook menerapkan login, otorisasi, atau pembatasan akses berdasarkan aktor.

## 7. Deskripsi use case utama

### UC-02 — Mengatur referensi akademik

- **Aktor:** Operator/Admin.
- **Tujuan:** Menyiapkan parameter yang dipakai proses akademik dan rapor.
- **Prasyarat:** Workbook dapat dibuka dan sheet referensi dapat diakses.
- **Alur utama:**
  1. Pengguna membuka menu Referensi.
  2. Pengguna mengatur tingkat, kelas, program, nama kelas, wali kelas, dan tahun pelajaran.
  3. Pengguna mengatur tanggal rapor dan semester.
  4. Pengguna memeriksa parameter bobot nilai, KKM/predikat, batas ketuntasan, syarat kenaikan, serta daftar ekstrakurikuler.
  5. Sheet lain menggunakan nilai referensi tersebut melalui formula dan lookup.
- **Hasil:** Parameter akademik menjadi acuan bagi sheet lain.
- **Catatan:** Beberapa nilai referensi pada file contoh merupakan data tahun pelajaran tertentu; jangan menjadikannya nilai default permanen tanpa konfirmasi.

### UC-04 — Mengelola data siswa

- **Aktor:** Operator/Admin.
- **Tujuan:** Menyimpan identitas siswa sebagai sumber data untuk absensi, nilai, catatan, dan rapor.
- **Alur utama:**
  1. Pengguna membuka Daftar Siswa.
  2. Pengguna mengisi atau memperbarui biodata siswa.
  3. Nomor urut ditampilkan melalui formula berdasarkan keberadaan nama siswa.
  4. Data siswa dipakai oleh sheet lain sebagai daftar/lookup.
  5. Workbook menyediakan tombol berlabel Kirim Form, Ambil Data, dan Hapus Data Santri.
- **Hasil:** Data siswa menjadi sumber bagi proses akademik.
- **Belum terverifikasi:** Mekanisme, sumber, tujuan, dan efek tombol Kirim Form/Ambil Data/Hapus Data Santri perlu diperiksa melalui macro.

### UC-05 — Mencatat siswa keluar/pindah

- **Aktor:** Operator/Admin.
- **Tujuan:** Mendokumentasikan siswa yang keluar atau pindah.
- **Alur utama:** Isi nama siswa, tanggal, kelas, semester, alasan tertulis, sekolah tujuan, alamat, dan nomor surat.
- **Hasil:** Riwayat siswa keluar/pindah tercatat pada `siswaout`.
- **Belum terverifikasi:** Apakah pencatatan ini otomatis mengubah status siswa pada master `siswa` harus diuji melalui macro/formula.

### UC-07 sampai UC-09 — Mengelola absensi per kelas

- **Aktor:** Wali kelas/Operator.
- **Tujuan:** Mencatat kehadiran siswa sepanjang tahun pelajaran.
- **Alur utama:**
  1. Pengguna memilih sheet/menu kelas yang sesuai.
  2. Workbook menampilkan daftar siswa kelas tersebut.
  3. Pengguna mengisi kehadiran pada bagian bulan/semester.
  4. Formula merekap jumlah sakit, izin, dan absen/alpa.
  5. Rekap absensi tersedia untuk kebutuhan ketuntasan dan rapor.
- **Hasil:** Data kehadiran per siswa dan semester tersedia.
- **Bukti formula:** Sheet absensi memiliki formula penjumlahan/rekap pada bagian akhir tabel.
- **Belum terverifikasi:** Kode nilai/tanda kehadiran yang sah dan aturan hitung per hari perlu diperiksa lebih rinci.

### UC-10 sampai UC-15 — Menginput nilai mata pelajaran

- **Aktor:** Guru mata pelajaran/Operator.
- **Tujuan:** Menyimpan nilai pengetahuan siswa pada enam semester.
- **Alur utama:**
  1. Pengguna memilih semester melalui menu.
  2. Workbook membuka sheet nilai sesuai tingkat dan semester.
  3. Daftar siswa dan mata pelajaran dihubungkan dengan sheet master/helper.
  4. Pengguna mengisi nilai pada area mata pelajaran dan komponen penilaian.
  5. Formula mengolah dan menyiapkan data untuk rekap/rapor.
- **Hasil:** Nilai semester tersimpan pada sheet terkait.
- **Bukti:** Enam sheet nilai memiliki pola berulang; formula mengacu pada daftar siswa, mata pelajaran, dan nilai KBM.
- **Belum terverifikasi:** Definisi resmi setiap komponen nilai dan rumus final nilai rapor harus diverifikasi dari formula Excel asli/VBA.

### UC-16 — Menginput nilai UAP/ujian

- **Aktor:** Guru mapel/Operator.
- **Tujuan:** Menyimpan nilai ujian pada daftar peserta dan mata pelajaran.
- **Alur utama:** Buka Nilai UAP, pilih/identifikasi peserta, lalu masukkan nilai mata pelajaran pada kolom yang disediakan.
- **Hasil:** Nilai ujian tersedia bagi proses rapor/rekap.
- **Bukti:** `nujian` memuat kolom nomor peserta ujian dan kelompok mata pelajaran/nilai.
- **Belum terverifikasi:** Rumus penggabungan nilai UAP ke nilai akhir perlu ditelusuri lebih lanjut.

### UC-17 dan UC-18 — Menginput ekstrakurikuler dan sikap sosial

- **Aktor:** Wali kelas/Operator.
- **Tujuan:** Mengisi penilaian non-akademik siswa.
- **Alur utama:**
  1. Pengguna memilih tingkat kelas.
  2. Pengguna mengisi nama ekstrakurikuler dan nilai semester 1/2 pada slot yang disediakan.
  3. Pengguna mengisi/menentukan predikat.
  4. Nilai sikap sosial dan ekstrakurikuler dipakai pada keluaran rapor.
- **Hasil:** Penilaian sikap/ekstrakurikuler per siswa tersedia.
- **Bukti:** Sheet `ne1`–`ne3` memiliki tiga kelompok ekstrakurikuler, nilai per semester, dan predikat.
- **Belum terverifikasi:** Aturan konversi angka ke predikat perlu diuji dari formula asli.

### UC-19 — Menyusun catatan wali kelas

- **Aktor:** Wali kelas.
- **Tujuan:** Menyediakan catatan/deskripsi perkembangan siswa.
- **Alur utama:**
  1. Pengguna membuka catatan kelas.
  2. Pengguna memilih/mengisi deskripsi yang tersedia pada daftar deskripsi.
  3. Formula membentuk kalimat catatan dengan nama siswa.
  4. Catatan digunakan pada keluaran rapor.
- **Hasil:** Catatan wali kelas per siswa tersedia.
- **Bukti:** Formula pada sheet menggabungkan nama siswa dengan teks deskripsi.
- **Belum terverifikasi:** Cara pemilihan deskripsi (dropdown, kontrol, atau macro) perlu diuji.

### UC-20 — Melihat ketuntasan peserta didik

- **Aktor:** Wali kelas/Kurikulum.
- **Tujuan:** Memantau ringkasan ketuntasan akademik dan aspek pendukung.
- **Alur utama:**
  1. Pengguna memilih tingkat kelas.
  2. Workbook menyajikan daftar siswa.
  3. Rekap menampilkan presensi, jumlah mata pelajaran belum tuntas, sikap, jumlah nilai rapor, dan ranking.
  4. Informasi dipisah untuk semester ganjil dan genap.
- **Hasil:** Ringkasan ketuntasan tersedia per siswa dan semester.
- **Bukti:** Header sheet `ketuntasan1`–`ketuntasan3` menunjukkan komponen tersebut.
- **Belum terverifikasi:** Definisi matematis “mapel belum tuntas”, “jumlah nilai rapor”, ranking, dan keputusan naik kelas perlu ditelusuri dari formula asli.

### UC-21 — Menyusun leger

- **Aktor:** Wali kelas/Kurikulum.
- **Tujuan:** Menampilkan kumpulan nilai siswa per mata pelajaran.
- **Alur utama:** Pilih konteks kelas/semester, lalu sheet leger mengambil data siswa dan nilai dari sheet nilai melalui referensi dinamis.
- **Hasil:** Daftar kumpulan nilai untuk pemeriksaan/rekap.
- **Bukti:** Formula `INDEX`, `MATCH`, dan `INDIRECT` menghubungkan leger dengan sheet nilai.
- **Belum terverifikasi:** Pemilihan kelas/semester dan cara cetak perlu diuji di Excel.

### UC-22 dan UC-23 — Menampilkan rapor

- **Aktor:** Wali kelas.
- **Tujuan:** Menampilkan hasil belajar dalam format rapor.
- **Alur utama:**
  1. Pengguna memilih Bagian 1 atau Bagian 2.
  2. Template mengambil identitas siswa, kelas, semester, dan tahun pelajaran.
  3. Template mengambil nilai dan informasi pendukung dari sheet sumber.
  4. Pengguna memeriksa hasil dan mencetak/menyimpan keluaran.
- **Hasil:** Rapor siswa dalam dua bagian.
- **Bukti:** `rp1` dan `rp2` berisi template rapor; Ribbon menyediakan tombol Bagian 1 dan Bagian 2.
- **Belum terverifikasi:** Prosedur pemilihan siswa, pengaturan halaman, dan proses cetak otomatis perlu diperiksa melalui VBA.

## 8. Alur kerja aplikasi end-to-end

```mermaid
flowchart TD
    A([Mulai]) --> B[Beranda]
    B --> C[Atur referensi akademik]
    C --> D[Kelola data guru dan siswa]
    D --> E[Atur mata pelajaran]
    E --> F[Catat absensi]
    F --> G[Input nilai mapel dan UAP]
    G --> H[Input sikap dan ekstrakurikuler]
    H --> I[Isi catatan wali kelas]
    I --> J[Rekap nilai dan ketuntasan]
    J --> K[Periksa leger]
    K --> L[Susun/tampilkan rapor Bagian 1 dan 2]
    L --> M[Simpan / cetak]
    M --> N([Selesai])
```

Alur di atas merupakan urutan operasional yang masuk akal dari dependensi data. Tidak semua tahap harus dilakukan berurutan setiap kali workbook dibuka; misalnya master siswa dan referensi dapat disiapkan lebih dahulu, sedangkan input nilai/absensi dilakukan sepanjang semester.

## 9. Business rules dan parameter yang terlihat

Bagian ini mencatat parameter yang memang terlihat pada sheet `referensi`. Angka merupakan isi workbook contoh, bukan rekomendasi kebijakan.

### 9.1 Parameter akademik

- Tiga tingkat kelas yang dikonfigurasi: VII A, VIII A, dan IX A.
- Tahun pelajaran yang tampak: 2025/2026, 2026/2027, dan 2027/2028.
- Semester dibagi menjadi Ganjil dan Genap.
- Tanggal rapor disediakan per tingkat/tahun pelajaran.
- Tersedia konfigurasi bobot nilai harian, PTS, dan PAS/PAT. Nilai contoh pada tabel bobot adalah 70, 0, dan 30; total bobot dihitung dengan formula.
- Tersedia parameter persentase kehadiran, maksimal mata pelajaran tidak tuntas, dan nilai sikap minimal untuk syarat kenaikan kelas. Nilai contoh yang terlihat masing-masing 80%, 2 mata pelajaran, dan 70.
- Tersedia rentang predikat nilai pesantren dan rentang predikat sikap/ekstrakurikuler.
- Tersedia daftar ekstrakurikuler yang menjadi sumber pilihan.

### 9.2 Parameter mata pelajaran

- Master mapel memisahkan daftar pelajaran kelas VII, VIII, dan IX.
- Mata pelajaran dikelompokkan dalam bidang kajian pesantren.
- Setiap mapel memiliki kolom KKM.
- Daftar mata pelajaran helper disusun untuk keperluan lookup dan pemetaan ke sheet nilai.

### 9.3 Aturan yang belum dapat dipastikan

Jangan mengunci aturan berikut ke aplikasi baru sebelum formula asli dan perilaku macro diperiksa:

- Rumus final penggabungan nilai harian, PTS, PAS/PAT, dan UAP.
- Rumus pembulatan dan konversi angka menjadi huruf/predikat.
- Rumus ranking dan penanganan nilai sama.
- Definisi tepat “mapel belum tuntas”.
- Cara absensi dihitung dari tanda harian menjadi sakit/izin/alpa.
- Aturan naik kelas/lulus dan pengecualian.
- Apakah data siswa keluar otomatis dikecualikan dari daftar siswa aktif.
- Apakah tombol Kirim Form/Ambil Data mengakses sumber eksternal.

## 10. Peta data konseptual

Berikut hubungan data yang dapat disimpulkan dari formula dan struktur sheet. Ini bukan ERD database asli; workbook tidak menggunakan relational database yang terlihat.

```mermaid
erDiagram
    REFERENSI ||--o{ SISWA : mengatur_konteks
    REFERENSI ||--o{ GURU : mengatur_konteks
    REFERENSI ||--o{ MAPEL : mengatur_konteks
    SISWA ||--o{ ABSENSI : memiliki
    SISWA ||--o{ NILAI_MAPEL : memperoleh
    SISWA ||--o{ NILAI_UJIAN : memperoleh
    SISWA ||--o{ NILAI_EKSTRA : memperoleh
    SISWA ||--o{ CATATAN_WALI : memiliki
    SISWA ||--o{ KETUNTASAN : direkap
    MAPEL ||--o{ NILAI_MAPEL : dinilai
    SISWA ||--o{ RAPOR : ditampilkan
    NILAI_MAPEL ||--o{ LEGER : direkap
```

Entitas konseptual:

- **Referensi:** tahun pelajaran, kelas, semester, wali kelas, bobot, KKM, predikat, dan syarat kenaikan.
- **Siswa:** identitas dan biodata peserta didik.
- **Guru:** identitas dan informasi kepegawaian.
- **Mata Pelajaran:** daftar mapel per tingkat/kelompok kajian.
- **Absensi:** catatan kehadiran per siswa dan periode.
- **Nilai Mapel:** nilai pengetahuan per siswa, mapel, dan semester.
- **Nilai Ujian:** nilai ujian/UAP per siswa dan mapel.
- **Nilai Ekstrakurikuler/Sikap:** penilaian non-akademik.
- **Catatan Wali:** deskripsi perkembangan siswa.
- **Ketuntasan:** ringkasan capaian dan prasyarat akademik.
- **Rapor/Leger:** dokumen keluaran dan rekap nilai.

## 11. Otomatisasi dan karakteristik teknis

### 11.1 Formula

Workbook memakai formula Excel dalam jumlah besar, termasuk pola:

- `IF` dan `IFERROR` untuk logika kondisional dan penanganan hasil kosong/error.
- `INDEX` dan `MATCH` untuk lookup data siswa, mata pelajaran, dan nilai.
- `VLOOKUP` untuk pencarian data referensi.
- `COUNT`, `COUNTA`, `COUNTIF`, dan `COUNTBLANK` untuk menghitung jumlah data/entri.
- `SUM` dan `MAX` untuk rekap dan penentuan batas.
- `INDIRECT` untuk membangun referensi sheet/range secara dinamis.
- `LEFT`, `RIGHT`, `TEXT`, `UPPER`, dan `PROPER` untuk membentuk teks tampilan.

Sheet `rumus` dan `rekapr` berperan sebagai helper/perantara yang penting. Formula dinamis membuat data dari satu sheet dapat dipakai pada banyak sheet lain.

### 11.2 VBA dan Ribbon

- Paket XLSB berisi `xl/vbaProject.bin`, yang menandakan adanya proyek VBA.
- Ada dua definisi Custom Ribbon (`customUI.xml` dan `customUI14.xml`) dengan menu khusus.
- Nama callback pada tombol memberi petunjuk fitur dan navigasi aplikasi.
- VBA kemungkinan mengatur navigasi, aksi tombol, dan sebagian proses yang tidak dapat dijelaskan hanya dari formula; implementasinya belum dibaca pada analisis ini.

### 11.3 Validasi dan format

Pada hasil inspeksi workbook yang dikonversi untuk analisis, ditemukan data validation, conditional formatting, serta banyak merged cells pada beberapa sheet. Ini mendukung adanya kontrol input dan layout formulir/rapor. Detail aturan validasi per sel perlu diperiksa langsung pada workbook asli.

## 12. Catatan kualitas data dan batas analisis

1. **File berisi data pribadi siswa dan guru.** Dokumentasi ini sengaja tidak menyalin NIS/NISN, alamat rumah, tanggal lahir, nomor telepon, atau data pribadi lain.
2. **Workbook memiliki 31 sheet.** Satu sheet (`rekapr`) berstatus tersembunyi pada hasil inspeksi.
3. **VBA ada, tetapi source code macro belum berhasil didekompilasi.** Karena itu, proses di balik tombol-tombol Ribbon belum dapat dipastikan.
4. **Analisis formula dilakukan dengan bantuan konversi salinan XLSB ke XLSX.** Konversi menimbulkan beberapa referensi/nama formula yang tampil sebagai `#NAME?` atau `#REF!` pada hasil konversi. Itu tidak cukup untuk menyimpulkan bahwa workbook asli rusak; formula yang bergantung pada defined names atau fitur Excel perlu diverifikasi di Microsoft Excel pada file asli.
5. **Tidak dilakukan pengubahan pada file sumber.**
6. **Contoh isi workbook adalah data operasional tahun pelajaran tertentu.** Nilai, nama kelas, daftar mapel, bobot, dan syarat tidak otomatis menjadi aturan universal untuk semua pesantren.
7. **Hak akses pengguna tidak teridentifikasi.** Pembagian aktor dalam dokumen adalah pemetaan proses, bukan bukti fitur login/role.
8. **Integrasi eksternal belum terbukti.** Tombol Kirim Form dan Ambil Data terlihat, tetapi endpoint/sumber data dan mekanismenya belum dapat dipastikan tanpa kode macro.

## 13. Hal yang perlu dibongkar pada tahap lanjutan

Untuk spesifikasi aplikasi digital yang benar-benar siap dikembangkan, pemeriksaan berikut perlu dilakukan:

1. Dekompilasi seluruh modul VBA dan dokumentasikan setiap Sub/Function, terutama callback Ribbon.
2. Petakan tombol/form control pada setiap sheet ke macro yang dijalankan.
3. Audit formula inti nilai rapor, nilai huruf, predikat, ranking, ketuntasan, dan kenaikan kelas pada file XLSB asli.
4. Verifikasi aturan validasi input dan daftar dropdown.
5. Uji alur siswa baru, siswa keluar, perubahan kelas, serta pergantian tahun pelajaran.
6. Uji alur enam semester dari input nilai sampai rapor dan leger.
7. Pastikan apakah proses cetak menghasilkan satu siswa, satu kelas, atau seluruh kelas sekaligus.
8. Tentukan aturan akses aktual dan tanggung jawab operator, guru mapel, wali kelas, serta kurikulum melalui konfirmasi pengguna aplikasi.

## 14. Kesimpulan reverse engineering

Workbook ini merupakan aplikasi E-Rapor Pesantren berbasis Excel yang menggabungkan master data, referensi akademik, absensi, nilai mata pelajaran enam semester, nilai ujian/UAP, nilai sikap dan ekstrakurikuler, catatan wali kelas, ketuntasan, leger, dan template rapor.

Struktur workbook dan Ribbon telah cukup untuk mengidentifikasi modul utama serta menyusun daftar use case awal. Namun, dokumentasi ini **belum setara dengan spesifikasi fungsional final**, karena logika VBA dan sejumlah formula inti masih perlu diverifikasi dari workbook asli. Untuk membangun ulang aplikasi, gunakan dokumen ini sebagai peta awal, lalu selesaikan audit macro, formula, validasi, dan aturan akademik sebelum menetapkan perilaku sistem baru.

---
**Nama dokumen:** `reverse-engineering-e-rapor-pesantren.md`  
**Sumber analisis:** `RAPORT WALI KELAS 7A(1).xlsb`  
**Jenis dokumentasi:** Analisis struktur, modul, aktor, use case, workflow, business rules, dan batas pemeriksaan.
