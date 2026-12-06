import path from 'node:path';
import { resolveLogoFile, writeTestCsv } from '../lib/helpers.mjs';

export async function runPhase02AcademicAndUsers(e2e, state) {
    await e2e.phase('Fase 2: Profil Lembaga, Akademik, Pengguna (+Reset Admin), Rangkap Peran, Mapel & Mengajar', async () => {
        await e2e.step('Profil Lembaga: tolak upload invalid tanpa hapus logo lama, uji hapus logo & upload logo baru', async () => {
            await e2e.goto('/lembaga/profil');

            // 1. Negatif: upload non-gambar & sandi bawaan < 8 karakter -> logo lama harus tetap terjaga
            await e2e.page.locator('input[name="default_user_password"]').fill('pendek');
            await e2e.page.locator('input[name="app_logo_file"]').setInputFiles(state.files.invalidUpload);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Profil")').click(),
            ]);
            await e2e.assertValidationError();

            // 2. Uji centang hapus logo (remove_app_logo) lalu verifikasi
            const removeCheckbox = e2e.page.locator('input[type="checkbox"][name="remove_app_logo"]');
            if (await removeCheckbox.count()) {
                await removeCheckbox.check();
                await e2e.page.locator('input[name="default_user_password"]').fill(state.defaultPassword);
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    e2e.page.locator('button[type="submit"]:has-text("Simpan Profil")').click(),
                ]);
                await e2e.assertToast('berhasil');
            }

            // 3. Positif: isi profil lengkap + upload logo baru
            const newLogoPath = resolveLogoFile(
                state.logoSources?.school,
                path.join(e2e.fixturesDir, 'logo-lembaga-baru.png'),
                [11, 110, 61],
            );
            state.files.schoolLogo = newLogoPath;

            await e2e.page.locator('input[name="name"]').fill(state.school.name);
            await e2e.page.locator('input[name="address"]').fill(state.school.address);
            await e2e.page.locator('input[name="mudir"]').fill(state.school.mudir);
            await e2e.page.locator('input[name="mudir_nip"]').fill(state.school.mudirNip);
            await e2e.page.locator('input[name="curriculum_head"]').fill('Ustadz H. Karim, S.Ag');
            await e2e.page.locator('input[name="phone"]').fill('022-87654321');
            await e2e.page.locator('input[name="app_name"]').fill('RDM Persis 23 E2E');
            await e2e.page.locator('input[name="app_tagline"]').fill('Sistem Rapor Digital Pesantren');
            await e2e.page.locator('input[name="login_help_text"]').fill('Hubungi Proktor atau Kepala TU MTs Persis 23 untuk reset kata sandi.');
            await e2e.page.locator('input[name="default_user_password"]').fill(state.defaultPassword);
            await e2e.page.locator('input[name="app_logo_file"]').setInputFiles(newLogoPath);

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Profil")').click(),
            ]);

            await e2e.assertToast('berhasil');
            const updatedLogoSrc = await e2e.page.locator('aside img').first().getAttribute('src');
            if (!updatedLogoSrc || !updatedLogoSrc.includes('/media/app-logos/')) {
                throw new Error(`Logo lembaga gagal tampil setelah upload ulang: ${updatedLogoSrc}`);
            }
        });

        await e2e.step('Akademik & Master TA: validasi negatif (format, lompat tahun, duplikat), aktifkan & hapus', async () => {
            await e2e.goto('/akademik?tab=tahun-pelajaran');
            const modalTa = e2e.page.locator('#modal-tambah-ta');

            // 1. Negatif format salah & tutup modal pakai tombol Tutup
            await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').click();
            await modalTa.waitFor({ state: 'visible' });
            await modalTa.locator('button[type="button"]:has-text("Tutup")').click();
            await modalTa.waitFor({ state: 'hidden' });

            await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').click();
            await modalTa.waitFor({ state: 'visible' });
            await modalTa.locator('input[name="academic_year"]').fill('2026');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalTa.locator('button[type="submit"]:has-text("Simpan ke Master")').click(),
            ]);
            await e2e.assertValidationError();

            // 2. Tambah TA awal (2026/2027 Ganjil) & aktifkan
            await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').click();
            await modalTa.waitFor({ state: 'visible' });
            await modalTa.locator('input[name="academic_year"]').fill(state.periods.initialYear);
            await modalTa.locator('select[name="semester"]').selectOption('ganjil');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalTa.locator('button[type="submit"]:has-text("Simpan ke Master")').click(),
            ]);
            await e2e.assertToast(state.periods.initialYear);

            const rowInitial = e2e.page.locator('tr', { hasText: state.periods.initialYear }).first();
            if (await rowInitial.locator('button[type="submit"]:has-text("Aktifkan")').count()) {
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    rowInitial.locator('button[type="submit"]:has-text("Aktifkan")').click(),
                ]);
                await e2e.assertToast(state.periods.initialYear);
            }

            if (!(await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').count())) {
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    e2e.page.locator('a:has-text("Master Tahun Pelajaran")').click(),
                ]);
            }

            // 3. Negatif lompat +2 tahun (2028/2029 sebelum 2027/2028) & duplikat 2026/2027
            await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').click();
            await modalTa.waitFor({ state: 'visible' });
            await modalTa.locator('input[name="academic_year"]').fill('2028/2029');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalTa.locator('button[type="submit"]:has-text("Simpan ke Master")').click(),
            ]);
            await e2e.assertValidationError('berurutan');

            await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').click();
            await modalTa.waitFor({ state: 'visible' });
            await modalTa.locator('input[name="academic_year"]').fill(state.periods.initialYear);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalTa.locator('button[type="submit"]:has-text("Simpan ke Master")').click(),
            ]);
            await e2e.assertValidationError();

            // 4. Tambah berurutan (+1 -> 2027/2028, +2 -> 2028/2029)
            const dummyThirdYear = '2028/2029';
            for (const ta of [state.periods.nextYear, dummyThirdYear]) {
                await e2e.page.locator('button:has-text("Tambah Tahun Pelajaran")').click();
                await modalTa.waitFor({ state: 'visible' });
                await modalTa.locator('input[name="academic_year"]').fill(ta);
                await modalTa.locator('select[name="semester"]').selectOption('ganjil');
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalTa.locator('button[type="submit"]:has-text("Simpan ke Master")').click(),
                ]);
                await e2e.assertToast(ta);
            }

            // 5. Simpan pilihan aktif di tab Pengaturan
            await e2e.goto('/akademik');
            const formAktif = e2e.page.locator('form[action*="aktifkan-pilihan"]');
            await formAktif.locator('select[name="academic_year"]').selectOption(state.periods.initialYear);
            await formAktif.locator('select[name="semester"]').selectOption('ganjil');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                formAktif.locator('button[type="submit"]:has-text("Simpan Pengaturan")').click(),
            ]);
            await e2e.assertToast(state.periods.initialYear);

            // 6. Hapus master dummy 2028/2029 (Batal lalu Ya)
            await e2e.goto('/akademik?tab=tahun-pelajaran');
            const deleteBtn = e2e.page.locator('tr', { hasText: dummyThirdYear }).first().locator('button:has-text("Hapus")');
            await e2e.confirmDialogCancel(() => deleteBtn.click());
            await e2e.confirmDialogAccept(() => deleteBtn.click());
            await e2e.assertToast('dihapus');
        });

        await e2e.step('Data Guru & Akun: modal error tak macet, reset sandi oleh Admin, blokir akun nonaktif, hapus & Excel', async () => {
            await e2e.goto('/pengguna');
            const modalCreate = e2e.page.locator('#modal-tambah-pengguna');

            // 1. Negatif duplikat email: modal terbuka kembali dan bisa ditutup pakai Batal & X
            await e2e.page.locator('button:has-text("Tambah Pengguna")').click();
            await modalCreate.waitFor({ state: 'visible' });
            await modalCreate.locator('input[name="name"]').fill('Uji Duplikat');
            await modalCreate.locator('input[name="email"]').fill(state.proktor.email);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalCreate.locator('button[type="submit"]:has-text("Simpan Akun")').click(),
            ]);
            await modalCreate.waitFor({ state: 'visible' });
            await modalCreate.locator('button:has-text("Batal")').click();
            await modalCreate.waitFor({ state: 'hidden' });

            // 2. Negatif konfirmasi sandi beda + tutup pakai X
            await e2e.page.locator('button:has-text("Tambah Pengguna")').click();
            await modalCreate.waitFor({ state: 'visible' });
            await modalCreate.locator('input[name="name"]').fill('Uji Sandi Beda');
            await modalCreate.locator('input[name="email"]').fill('beda@madrasah.test');
            await modalCreate.locator('input[name="password"]').fill('Sandi1234');
            await modalCreate.locator('input[name="password_confirmation"]').fill('Beda12345');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalCreate.locator('button[type="submit"]:has-text("Simpan Akun")').click(),
            ]);
            await modalCreate.waitFor({ state: 'visible' });
            await modalCreate.locator('button[aria-label="Tutup dialog"]').first().click();
            await modalCreate.waitFor({ state: 'hidden' });

            // 3. Buat 6 akun (termasuk Guru+Proktor Ustadz Fikri & Guru+Admin Ustadz Rasyid)
            const accountsToCreate = [
                { ...state.teachers.zaki, password: '' }, // pakai defaultPassword dulu
                state.teachers.rasyid,
                state.teachers.fikri,
                state.teachers.ekskulOnly,
                state.teachers.mudir,
                { name: 'Guru Uji Hapus', email: 'hapus.uji@madrasah.test', nuptk: '9000000999', nik: '3204000000000999', password: state.defaultPassword },
            ];

            for (const acc of accountsToCreate) {
                await e2e.page.locator('button:has-text("Tambah Pengguna")').click();
                await modalCreate.waitFor({ state: 'visible' });
                await modalCreate.locator('input[name="name"]').fill(acc.name);
                await modalCreate.locator('input[name="email"]').fill(acc.email);
                await modalCreate.locator('input[name="nuptk"]').fill(acc.nuptk);
                await modalCreate.locator('input[name="nik"]').fill(acc.nik);
                if (acc.password) {
                    await modalCreate.locator('input[name="password"]').fill(acc.password);
                    await modalCreate.locator('input[name="password_confirmation"]').fill(acc.password);
                }
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalCreate.locator('button[type="submit"]:has-text("Simpan Akun")').click(),
                ]);
                await e2e.assertToast(acc.name);
            }

            // 4. Klik ikon mata (lihat sandi) pada Ustadz Zaki lalu resetkan sandinya oleh Admin via Ubah Data
            const zakiRow = e2e.page.locator('tr', { hasText: state.teachers.zaki.email }).first();
            await zakiRow.locator('button[aria-label="Lihat kata sandi"]').click();
            await zakiRow.getByText(state.defaultPassword, { exact: false }).waitFor({ state: 'visible' });
            await zakiRow.locator('button[aria-label="Sembunyikan kata sandi"]').click();

            const zakiDd = await zakiRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(zakiDd, 'Ubah Data'),
            ]);
            await e2e.page.locator('input[name="password"]').fill(state.teachers.zaki.password);
            await e2e.page.locator('input[name="password_confirmation"]').fill(state.teachers.zaki.password);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);
            await e2e.assertToast('diperbarui');

            // Cek ikon mata menampilkan sandi hasil reset Admin!
            const zakiRow2 = e2e.page.locator('tr', { hasText: state.teachers.zaki.email }).first();
            await zakiRow2.locator('button[aria-label="Lihat kata sandi"]').click();
            await zakiRow2.getByText(state.teachers.zaki.password, { exact: false }).waitFor({ state: 'visible' });

            // 5. Uji pencarian + Reset + Detail + Edit + Nonaktifkan -> cek gagal login nonaktif -> Aktifkan -> Hapus
            await e2e.page.locator('input[name="q"]').fill('Guru Uji Hapus');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Cari")').click(),
            ]);
            await e2e.page.getByText('Guru Uji Hapus').first().waitFor({ state: 'visible' });
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Reset")').click(),
            ]);

            const dummyRow = e2e.page.locator('tr', { hasText: 'hapus.uji@madrasah.test' }).first();
            const ddBtnId = await dummyRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(ddBtnId, 'Lihat Detail'),
            ]);
            await e2e.assertToast('Guru Uji Hapus');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Ubah Data")').click(),
            ]);
            await e2e.page.locator('input[name="name"]').fill('Guru Uji Diedit');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);

            // Nonaktifkan lalu pastikan login akun nonaktif DITOLAK!
            const editedRow = e2e.page.locator('tr', { hasText: 'hapus.uji@madrasah.test' }).first();
            const ddBtnId2 = await editedRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(ddBtnId2, 'Nonaktifkan'),
            ]);
            await e2e.assertToast('nonaktif');

            await e2e.logout();
            await e2e.login('hapus.uji@madrasah.test', state.defaultPassword);
            await e2e.assertUrlIncludes('/masuk');
            await e2e.assertValidationError('nonaktif');

            // Proktor masuk lagi -> Aktifkan -> Hapus
            await e2e.login(state.proktor.email, state.proktor.password);
            await e2e.goto('/pengguna');
            const inactiveRow = e2e.page.locator('tr', { hasText: 'hapus.uji@madrasah.test' }).first();
            const ddBtnId3 = await inactiveRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(ddBtnId3, 'Aktifkan'),
            ]);

            const deleteTrigger = async () => {
                const rowNow = e2e.page.locator('tr', { hasText: 'hapus.uji@madrasah.test' }).first();
                const idNow = await rowNow.locator('button[popovertarget]').getAttribute('popovertarget');
                await e2e.openDropdownAndClick(idNow, 'Hapus Akun');
            };
            await e2e.confirmDialogCancel(deleteTrigger);
            await e2e.confirmDialogAccept(deleteTrigger);
            await e2e.assertToast('dihapus');

            // 6. Negatif & Positif Excel Pengguna (Template, Export, Import invalid & valid)
            await e2e.downloadAndVerify(() => e2e.page.locator('a:has-text("Export Excel")').click(), '.xlsx');
            await e2e.page.getByRole('button', { name: 'Import Excel', exact: true }).click();
            const modalImport = e2e.page.locator('#modal-import-pengguna');
            await modalImport.waitFor({ state: 'visible' });
            await e2e.downloadAndVerify(() => modalImport.locator('a:has-text("Download Template Excel")').click(), '.xlsx');

            await modalImport.locator('input[name="excel_file"]').setInputFiles(state.files.invalidUpload);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalImport.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertValidationError();

            await e2e.page.getByRole('button', { name: 'Import Excel', exact: true }).click();
            await modalImport.waitFor({ state: 'visible' });
            const importCsv = writeTestCsv(
                path.join(e2e.fixturesDir, 'import-users.csv'),
                ['Nama Lengkap', 'Alamat Email', 'NUPTK', 'NIK', 'Aktif'],
                [['Guru Hasil Import E2E', 'import.guru@madrasah.test', '9000000888', '3204000000000888', 'YA']],
            );
            await modalImport.locator('input[name="excel_file"]').setInputFiles(importCsv);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalImport.locator('button[type="submit"]:has-text("Mulai Import Excel")').click(),
            ]);
            await e2e.assertToast('Impor Excel selesai');
        });

        await e2e.step('Kelola Admin & Peran: tetapkan Admin RDM, Proktor / Kepala TU (rangkap Guru) & Mudir', async () => {
            await e2e.goto('/administrasi/peran');

            const headers = await e2e.page.locator('table').first().locator('thead th').allInnerTexts();
            const adminCol = headers.findIndex((h) => h.includes('Admin RDM'));
            const proktorCol = headers.findIndex((h) => h.includes('Proktor'));
            const mudirCol = headers.findIndex((h) => h.includes('Mudir') || h.includes('Kepala Madrasah') || h.includes('Kepala Sekolah'));

            if (adminCol === -1 || proktorCol === -1 || mudirCol === -1) {
                throw new Error(`Kolom peran tidak lengkap di header tabel: ${headers.join(', ')}`);
            }

            const rasyidRow = e2e.page.locator('tr', { hasText: state.teachers.rasyid.name }).first();
            await rasyidRow.locator('td').nth(adminCol).locator('input[type="checkbox"]').check();

            const fikriRow = e2e.page.locator('tr', { hasText: state.teachers.fikri.name }).first();
            await fikriRow.locator('td').nth(proktorCol).locator('input[type="checkbox"]').check();

            const mudirRow = e2e.page.locator('tr', { hasText: state.teachers.mudir.name }).first();
            await mudirRow.locator('td').nth(mudirCol).locator('input[type="checkbox"]').check();

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Pengaturan Admin & Peran")').click(),
            ]);
            await e2e.assertToast('berhasil');
        });

        await e2e.step('Kurikulum, Kelompok Mapel, Mata Pelajaran & KKM (filter kurikulum, validasi, Samakan KKM, Excel)', async () => {
            // 1. Tab Kurikulum (+ negatif duplikat & link Kelola Mapel)
            await e2e.goto('/lembaga/mapel?tab=kurikulum');
            await e2e.page.locator('button:has-text("Tambah Kurikulum")').click();
            const modalKur = e2e.page.locator('#modal-tambah-kurikulum');
            await modalKur.waitFor({ state: 'visible' });
            await modalKur.locator('input[name="code"]').fill('KBC25');
            await modalKur.locator('input[name="name"]').fill('Kurikulum Berbasis Cinta');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalKur.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('Kurikulum');

            // Negatif kode kurikulum duplikat
            await e2e.page.locator('button:has-text("Tambah Kurikulum")').click();
            await modalKur.waitFor({ state: 'visible' });
            await modalKur.locator('input[name="code"]').fill('KBC25');
            await modalKur.locator('input[name="name"]').fill('Kurikulum Duplikat');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalKur.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertValidationError();

            // Edit KBC25 & pastikan accordion Lembaga terbuka di sidebar
            const kbcRow = e2e.page.locator('tr', { hasText: 'KBC25' }).first();
            const kbcDropdown = await kbcRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(kbcDropdown, 'Ubah Kurikulum'),
            ]);
            if ((await e2e.page.locator('aside details', { hasText: 'Lembaga' }).getAttribute('open')) === null) {
                throw new Error('Accordion sidebar Lembaga menutup pada halaman edit kurikulum!');
            }
            await e2e.page.locator('input[name="name"]').fill('Kurikulum KBC Uji');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);

            // Uji dropdown Kelola Mapel lalu hapus KBC25
            const kbcRow2 = e2e.page.locator('tr', { hasText: 'KBC25' }).first();
            const kbcDropdown2 = await kbcRow2.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(kbcDropdown2, 'Kelola Mapel'),
            ]);
            await e2e.goto('/lembaga/mapel?tab=kurikulum');
            const kbcRow3 = e2e.page.locator('tr', { hasText: 'KBC25' }).first();
            const kbcDropdown3 = await kbcRow3.locator('button[popovertarget]').getAttribute('popovertarget');
            await e2e.confirmDialogAccept(() => e2e.openDropdownAndClick(kbcDropdown3, 'Hapus Kurikulum'));
            await e2e.assertToast('dihapus');

            // 2. Tab Kelompok Mapel
            await e2e.goto('/lembaga/mapel?tab=kelompok');
            for (const grp of [
                { name: 'Kelompok A (Umum)', sort: '1' },
                { name: 'Kelompok B (Pesantren)', sort: '2' },
                { name: 'Kelompok Dummy Hapus', sort: '9' },
            ]) {
                await e2e.page.locator('button:has-text("Tambah Kelompok")').click();
                const modalGrp = e2e.page.locator('#modal-tambah-kelompok');
                await modalGrp.waitFor({ state: 'visible' });
                await modalGrp.locator('input[name="name"]').fill(grp.name);
                await modalGrp.locator('input[name="sort_order"]').fill(grp.sort);
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalGrp.locator('form[method="POST"] button[type="submit"]').click(),
                ]);
            }

            const grpDummyRow = e2e.page.locator('tr', { hasText: 'Kelompok Dummy Hapus' }).first();
            const grpDd = await grpDummyRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(grpDd, 'Ubah Kelompok'),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);
            const grpDummyRow2 = e2e.page.locator('tr', { hasText: 'Kelompok Dummy Hapus' }).first();
            const grpDd2 = await grpDummyRow2.locator('button[popovertarget]').getAttribute('popovertarget');
            await e2e.confirmDialogAccept(() => e2e.openDropdownAndClick(grpDd2, 'Hapus Kelompok'));

            // 3. Tab Mapel: uji tombol Kelola Kelompok -> kembali -> tambah MTK, ARB, TMP + negatif duplikat
            await e2e.goto('/lembaga/mapel');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Kelola Kelompok")').click(),
            ]);
            await e2e.assertUrlIncludes('tab=kelompok');
            await e2e.goto('/lembaga/mapel');

            const subjectsToAdd = [
                { code: 'MTK', name: 'Matematika', group: 'Kelompok A (Umum)', kkm: '75' },
                { code: 'ARB', name: 'Bahasa Arab', group: 'Kelompok B (Pesantren)', kkm: '78' },
                { code: 'TMP', name: 'Mapel Dummy Hapus', group: 'Kelompok A (Umum)', kkm: '70' },
            ];
            for (const sub of subjectsToAdd) {
                await e2e.page.locator('button:has-text("Tambah Mata Pelajaran")').click();
                const modalSub = e2e.page.locator('#modal-tambah-mapel');
                await modalSub.waitFor({ state: 'visible' });
                await modalSub.locator('input[name="code"]').fill(sub.code);
                const opt = await modalSub.locator('select[name="subject_group_id"] option', { hasText: sub.group }).getAttribute('value');
                await modalSub.locator('select[name="subject_group_id"]').selectOption(opt);
                await modalSub.locator('input[name="name"]').fill(sub.name);
                await modalSub.locator('input[name="kkm_by_level[VII]"]').fill(sub.kkm);
                await modalSub.locator('button:has-text("Samakan KKM")').click();
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalSub.locator('button[type="submit"]:has-text("Simpan")').click(),
                ]);
                await e2e.assertToast(sub.name);
            }

            // Negatif kode mapel duplikat
            await e2e.page.locator('button:has-text("Tambah Mata Pelajaran")').click();
            const modalSubDup = e2e.page.locator('#modal-tambah-mapel');
            await modalSubDup.waitFor({ state: 'visible' });
            await modalSubDup.locator('input[name="code"]').fill('MTK');
            const optGrp = await modalSubDup.locator('select[name="subject_group_id"] option', { hasText: 'Kelompok A' }).getAttribute('value');
            await modalSubDup.locator('select[name="subject_group_id"]').selectOption(optGrp);
            await modalSubDup.locator('input[name="name"]').fill('Matematika Duplikat');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalSubDup.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await e2e.assertValidationError();

            // Edit MTK + cek sidebar Lembaga terbuka
            const mtkRow = e2e.page.locator('tr', { hasText: 'MTK' }).first();
            const mtkDd = await mtkRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(mtkDd, 'Ubah Mapel'),
            ]);
            if ((await e2e.page.locator('aside details', { hasText: 'Lembaga' }).getAttribute('open')) === null) {
                throw new Error('Accordion sidebar Lembaga menutup di halaman edit mapel!');
            }
            await e2e.page.locator('input[name="kkm_by_level[VII]"]').fill('76');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);

            // Hapus TMP
            const tmpRow = e2e.page.locator('tr', { hasText: 'TMP' }).first();
            const tmpDd = await tmpRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await e2e.confirmDialogAccept(() => e2e.openDropdownAndClick(tmpDd, 'Hapus Mapel'));

            // Export + Template + Negatif & Positif Import Mapel CSV (termasuk Fikih Ibadah FQH)
            await e2e.downloadAndVerify(() => e2e.page.locator('a:has-text("Export Excel")').click(), '.xlsx');
            await e2e.page.getByRole('button', { name: 'Import Excel', exact: true }).click();
            const modalImpSub = e2e.page.locator('#modal-import-mapel');
            await modalImpSub.waitFor({ state: 'visible' });
            await e2e.downloadAndVerify(() => modalImpSub.locator('a:has-text("Download Template Excel")').click(), '.xlsx');
            const subCsv = writeTestCsv(
                path.join(e2e.fixturesDir, 'import-subjects.csv'),
                ['Kode Mapel', 'Nama Mata Pelajaran', 'Kelompok Mapel', 'Tingkat', 'KKM'],
                [['FQH', 'Fikih Ibadah', 'Kelompok B (Pesantren)', 'VII, VIII, IX', '75']],
            );
            await modalImpSub.locator('input[name="excel_file"]').setInputFiles(subCsv);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalImpSub.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('Fikih Ibadah');
        });

        await e2e.step('Kelas / Rombel (+ Validasi duplikat, Edit, Hapus, Wali Kelas) & Pengampu (+ Guru-Proktor)', async () => {
            await e2e.goto('/lembaga/kelas');
            const modalKls = e2e.page.locator('#modal-tambah-kelas');

            for (const room of [
                { level: 'VII', name: 'VII-A' },
                { level: 'VII', name: 'VII-B' },
                { level: 'VIII', name: 'VIII-A' },
                { level: 'IX', name: 'IX-A' },
                { level: 'IX', name: 'IX-Z' },
            ]) {
                await e2e.page.locator('button:has-text("Tambah Rombel")').click();
                await modalKls.waitFor({ state: 'visible' });
                await modalKls.locator('select[name="grade_level"]').selectOption(room.level);
                await modalKls.locator('input[name="name"]').fill(room.name);
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalKls.locator('form[method="POST"] button[type="submit"]').click(),
                ]);
                await e2e.assertToast(room.name);
            }

            // Negatif nama rombel duplikat
            await e2e.page.locator('button:has-text("Tambah Rombel")').click();
            await modalKls.waitFor({ state: 'visible' });
            await modalKls.locator('select[name="grade_level"]').selectOption('VII');
            await modalKls.locator('input[name="name"]').fill('VII-A');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalKls.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertValidationError();

            // Edit IX-Z -> IX-TEMP lalu hapus
            const rowIxz = e2e.page.locator('tr', { hasText: 'IX-Z' }).first();
            const ddIxz = await rowIxz.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(ddIxz, 'Ubah Rombel'),
            ]);
            await e2e.page.locator('input[name="name"]').fill('IX-TEMP');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);
            const rowTmp = e2e.page.locator('tr', { hasText: 'IX-TEMP' }).first();
            const ddTmp = await rowTmp.locator('button[popovertarget]').getAttribute('popovertarget');
            await e2e.confirmDialogAccept(() => e2e.openDropdownAndClick(ddTmp, 'Hapus Rombel'));
            await e2e.assertToast('dihapus');

            // Set Wali Kelas VII-A = Ustadz Zaki, VII-B = Ustadz Rasyid
            const assignHomeroom = async (roomName, teacherName) => {
                const row = e2e.page.locator('tr', { hasText: roomName }).first();
                const sel = row.locator('select[name^="homerooms["]');
                const val = await sel.locator('option', { hasText: teacherName }).getAttribute('value');
                await sel.selectOption(val);
            };
            await assignHomeroom('VII-A', state.teachers.zaki.name);
            await assignHomeroom('VII-B', state.teachers.rasyid.name);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Pengaturan Rombel")').click(),
            ]);
            await e2e.assertToast('berhasil');

            // Pengampu Mengajar: VII-A (Zaki: MTK & ARB), VII-B (Rasyid: MTK, Fikri GuruProktor: FQH)
            await e2e.goto('/guru/mengajar');
            const selectKelas = e2e.page.locator('select[name="kelas"]');
            const viiAVal = await selectKelas.locator('option', { hasText: 'VII-A' }).getAttribute('value');
            if ((await selectKelas.inputValue()) !== viiAVal) {
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    selectKelas.selectOption(viiAVal),
                ]);
            }
            for (const subName of ['Matematika', 'Bahasa Arab']) {
                const subRow = e2e.page.locator('tr', { hasText: subName }).first();
                const sel = subRow.locator('select[name^="teachers["]');
                const zakiVal = await sel.locator('option', { hasText: state.teachers.zaki.name }).getAttribute('value');
                await sel.selectOption(zakiVal);
            }
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Pengampu")').click(),
            ]);
            await e2e.assertToast('VII-A');

            const viiBVal = await e2e.page.locator('select[name="kelas"] option', { hasText: 'VII-B' }).getAttribute('value');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('select[name="kelas"]').selectOption(viiBVal),
            ]);
            const mtkRowB = e2e.page.locator('tr', { hasText: 'Matematika' }).first();
            const rasyidVal = await mtkRowB.locator('select[name^="teachers["] option', { hasText: state.teachers.rasyid.name }).getAttribute('value');
            await mtkRowB.locator('select[name^="teachers["]').selectOption(rasyidVal);

            const fqhRowB = e2e.page.locator('tr', { hasText: 'Fikih Ibadah' }).first();
            const fikriVal = await fqhRowB.locator('select[name^="teachers["] option', { hasText: state.teachers.fikri.name }).getAttribute('value');
            await fqhRowB.locator('select[name^="teachers["]').selectOption(fikriVal);

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Pengampu")').click(),
            ]);
            await e2e.assertToast('VII-B');
        });
    });
}
