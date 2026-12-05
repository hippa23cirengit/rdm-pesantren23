import path from 'node:path';
import { writeTestCsv } from '../lib/helpers.mjs';

export async function runPhase04GradingAndHomeroom(e2e, state) {
    await e2e.phase('Fase 4: Pembina Ekskul (No 403), Mode Admin/Guru, Penilaian Lengkap & Wali Kelas', async () => {
        await e2e.step('Akun Pembina Ekskul murni (non-admin) dapat membuka Ekskul tanpa 403 & diblokir dari menu Admin', async () => {
            await e2e.logout();
            await e2e.login(state.teachers.ekskulOnly.email, state.teachers.ekskulOnly.password);
            await e2e.assertUrlIncludes('/beranda');

            // Cek pembatasan role Admin harus 403
            await e2e.expectForbidden('/pengguna');
            await e2e.expectForbidden('/akademik');

            // Buka menu Ekstrakurikuler di sidebar Guru
            await e2e.goto('/beranda');
            const ekskulDetails = e2e.page.locator('aside details', { hasText: 'Ekstrakurikuler' });
            await ekskulDetails.waitFor({ state: 'visible' });
            if ((await ekskulDetails.getAttribute('open')) === null) {
                await ekskulDetails.locator('> summary').click();
            }
            const hadrohLink = ekskulDetails.locator('a', { hasText: 'Hadroh' }).first();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                hadrohLink.click(),
            ]);
            await e2e.assertUrlIncludes('/tugas-tambahan/ekstrakurikuler');

            // Buka modal Tambah Peserta -> filter rombel -> Pilih Semua -> Batal Pilih -> pilih Ahmad & Bilal -> Daftarkan
            await e2e.page.locator('button:has-text("Tambah Peserta")').click();
            const modalPeserta = e2e.page.locator('#modal-tambah-peserta-ekskul');
            await modalPeserta.waitFor({ state: 'visible' });

            await modalPeserta.locator('select').first().selectOption('VII-A');
            await modalPeserta.locator('button:has-text("Pilih Semua Tampil")').click();
            await modalPeserta.locator('button:has-text("Batal Pilih")').click();
            await modalPeserta.locator('tr', { hasText: state.students.ahmad.name }).locator('input[type="checkbox"]').check();
            await modalPeserta.locator('tr', { hasText: state.students.bilal.name }).locator('input[type="checkbox"]').check();

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalPeserta.locator('button[type="submit"]:has-text("Daftarkan")').click(),
            ]);
            await e2e.assertToast('berhasil');

            // Isi nilai & keluarkan Bilal via dialog konfirmasi
            const ahmadRow = e2e.page.locator('tr', { hasText: state.students.ahmad.name }).first();
            await ahmadRow.locator('input[name$="[score]"]').fill('92');
            await ahmadRow.locator('select[name$="[predicate]"]').selectOption('Sangat Baik');
            await ahmadRow.locator('input[name$="[note]"]').fill('Vokal utama hadroh aktif');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Nilai Ekskul")').click(),
            ]);
            await e2e.assertToast('disimpan');

            const bilalRow = e2e.page.locator('tr', { hasText: state.students.bilal.name }).first();
            await e2e.confirmDialogAccept(() => bilalRow.locator('button:has-text("Keluarkan")').click());
            await e2e.assertToast('dikeluarkan');
        });

        await e2e.step('Multi-peran (Ustadz Rasyid): Switch Mode Admin <-> Mode Guru & isi nilai VII-B', async () => {
            await e2e.logout();
            await e2e.login(state.teachers.rasyid.email, state.teachers.rasyid.password);

            // Switch Mode Guru -> Mode Admin -> Mode Guru
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('header button:has-text("Mode Admin")').click(),
            ]);
            const santriAccordion = e2e.page.locator('aside details', { hasText: 'Santri' }).first();
            await santriAccordion.waitFor({ state: 'visible' });
            await santriAccordion.locator('> summary').click();
            await santriAccordion.locator('a:has-text("Data Santri")').waitFor({ state: 'visible' });

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('header button:has-text("Mode Guru")').click(),
            ]);

            // Isi cepat Matematika VII-B untuk Citra agar VII-B memiliki rapor penuh
            const mtkDetails = e2e.page.locator('aside details', { hasText: 'Matematika' }).first();
            if ((await mtkDetails.getAttribute('open')) === null) {
                await mtkDetails.locator('> summary').click();
            }
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mtkDetails.locator('a', { hasText: 'VII-B' }).first().click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Penilaian")').first().click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Sumatif")').first().click(),
            ]);
            await e2e.page.locator('button[data-sumatif-open-create]').click();
            const mSum = e2e.page.locator('#modal-tambah-nh');
            await mSum.waitFor({ state: 'visible' });
            await mSum.locator('input[name="tp_number"]').fill('1');
            await mSum.locator('textarea[name="material_summary"]').fill('Bilangan Bulat VII-B');
            await mSum.locator('input[data-sumatif-bulk]').fill('86');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mSum.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Penilaian")').first().click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("PAS / SAS")').first().click(),
            ]);
            await e2e.page.locator('input[name^="pas["]').first().fill('89');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[name="action"][value="save"]').last().click(),
            ]);
        });

        await e2e.step('Guru Mapel + Pembina Pramuka (Ustadz Zaki): Bobot, Sumatif No-Alpine (+Excel), SAS Enter-Check, Capaian & Kirim', async () => {
            await e2e.logout();
            await e2e.login(state.teachers.zaki.email, state.defaultPassword);

            // Cegah akses halaman admin dari akun Guru
            await e2e.expectForbidden('/pengguna');
            await e2e.goto('/beranda');

            // 1. Tugas Tambahan Pramuka
            const zakiEkskulDetails = e2e.page.locator('aside details', { hasText: 'Ekstrakurikuler' });
            await zakiEkskulDetails.waitFor({ state: 'visible' });
            if ((await zakiEkskulDetails.getAttribute('open')) === null) {
                await zakiEkskulDetails.locator('> summary').click();
            }
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                zakiEkskulDetails.locator('a', { hasText: 'Pramuka' }).first().click(),
            ]);
            await e2e.page.locator('button:has-text("Tambah Peserta")').click();
            const modalEk = e2e.page.locator('#modal-tambah-peserta-ekskul');
            await modalEk.waitFor({ state: 'visible' });
            await modalEk.locator('tr', { hasText: state.students.ahmad.name }).locator('input[type="checkbox"]').check();
            await modalEk.locator('tr', { hasText: state.students.bilal.name }).locator('input[type="checkbox"]').check();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalEk.locator('button[type="submit"]:has-text("Daftarkan")').click(),
            ]);
            await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('input[name$="[score]"]').fill('95');
            await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('select[name$="[predicate]"]').selectOption('Sangat Baik');
            await e2e.page.locator('tr', { hasText: state.students.bilal.name }).locator('input[name$="[score]"]').fill('88');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Nilai Ekskul")').click(),
            ]);

            // 2. Penilaian Matematika VII-A: Bobot (test validasi 0 lalu simpan)
            await e2e.goto('/penilaian?mapel=MTK&kelas=VII-A');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Bobot")').first().click(),
            ]);
            await e2e.page.locator('input[name="weight_nh"]').fill('0');
            await e2e.page.locator('input[name="weight_pts"]').fill('0');
            await e2e.page.locator('input[name="weight_pas"]').fill('0');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await e2e.assertValidationError();

            await e2e.page.locator('input[name="weekly_hours"]').fill('4');
            await e2e.page.locator('input[name="weight_nh"]').fill('40');
            await e2e.page.locator('input[name="weight_pts"]').fill('20');
            await e2e.page.locator('input[name="weight_pas"]').fill('40');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await e2e.assertToast('Bobot');

            // 3. Sumatif: Tambah Nilai (no Alpine), Edit TP, Hapus TP, Bulk, Inline Save, Export & Import CSV, Switcher Mapel!
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Penilaian")').first().click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Sumatif")').first().click(),
            ]);

            // Tambah TP 1
            await e2e.page.locator('button[data-sumatif-open-create]').click();
            const mTambahNh = e2e.page.locator('#modal-tambah-nh');
            await mTambahNh.waitFor({ state: 'visible' });
            await mTambahNh.locator('input[name="tp_number"]').fill('1');
            await mTambahNh.locator('textarea[name="material_summary"]').fill('Persamaan Linear Satu Variabel');
            await mTambahNh.locator('input[name="threshold_score"]').fill('76');
            await mTambahNh.locator('input[data-sumatif-bulk]').fill('84');
            await mTambahNh.locator('input[data-sumatif-search]').fill('Ahmad');
            await mTambahNh.locator('input[data-sumatif-search]').fill('');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mTambahNh.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await e2e.assertToast('TP 1');

            // Update nilai inline & simpan grid
            await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('input[name^="scores["]').first().fill('90');
            await e2e.page.locator('tr', { hasText: state.students.bilal.name }).locator('input[name^="scores["]').first().fill('80');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.getByRole('button', { name: 'Simpan Nilai Sumatif', exact: true }).click(),
            ]);
            await e2e.assertToast('disimpan');

            // Edit TP 1 via pensil
            await e2e.page.locator('button[data-sumatif-open-edit]').first().click();
            await mTambahNh.waitFor({ state: 'visible' });
            await mTambahNh.locator('textarea[name="material_summary"]').fill('Persamaan & Pertidaksamaan Linear');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mTambahNh.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('diperbarui');

            // Tambah TP 2 lalu Hapus TP 2 via dialog konfirmasi
            await e2e.page.locator('button[data-sumatif-open-create]').click();
            await mTambahNh.waitFor({ state: 'visible' });
            await mTambahNh.locator('input[name="tp_number"]').fill('2');
            await mTambahNh.locator('textarea[name="material_summary"]').fill('TP Sementara Hapus');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mTambahNh.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            const delTp2Btn = e2e.page.locator('button[aria-label="Hapus TP 2"]');
            await e2e.confirmDialogAccept(() => delTp2Btn.click());
            await e2e.assertToast('dihapus');

            // Export + Import Sumatif CSV (melalui dropdown Excel)
            await e2e.downloadAndVerify(
                () => e2e.openDropdownAndClick('aksi-excel-sumatif', 'Download Template / Export'),
                '.xlsx',
            );
            await e2e.openDropdownAndClick('aksi-excel-sumatif', 'Import Nilai Excel');
            const mImpSum = e2e.page.locator('#modal-import-sumatif');
            await mImpSum.waitFor({ state: 'visible' });
            const sumCsv = writeTestCsv(
                path.join(e2e.fixturesDir, 'import-sumatif.csv'),
                ['NIS', 'NISN', 'Nama Santri', 'L/P', 'TP 1'],
                [
                    [state.students.ahmad.nis, state.students.ahmad.nisn, state.students.ahmad.name, 'L', '92'],
                    [state.students.bilal.nis, state.students.bilal.nisn, state.students.bilal.name, 'L', '82'],
                ],
            );
            await mImpSum.locator('input[name="excel_file"]').setInputFiles(sumCsv);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mImpSum.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('sumatif');

            // Uji Context-Tabs Switcher Mapel harus tetap di /penilaian/sumatif!
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('select[name="mapel"]').selectOption('ARB'),
            ]);
            await e2e.assertUrlIncludes('/penilaian/sumatif');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('select[name="mapel"]').selectOption('MTK'),
            ]);

            // 4. PAS / SAS: Uji regresi tombol Enter tidak mereset ke 0 + Simpan + Excel Import/Export
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Kembali")').click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("PAS / SAS")').click(),
            ]);

            const ahmadPasInput = e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('input[name^="pas["]');
            await ahmadPasInput.fill('91');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                ahmadPasInput.press('Enter'),
            ]);
            const valueAfterEnter = await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('input[name^="pas["]').inputValue();
            if (valueAfterEnter !== '91') {
                throw new Error(`Bug Enter pada form SAS! Nilai PAS Ahmad berubah jadi "${valueAfterEnter}" padahal harusnya "91"`);
            }

            await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('input[name^="pts["]').fill('88');
            await e2e.page.locator('tr', { hasText: state.students.bilal.name }).locator('input[name^="pts["]').fill('80');
            await e2e.page.locator('tr', { hasText: state.students.bilal.name }).locator('input[name^="pas["]').fill('84');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[name="action"][value="save"]').last().click(),
            ]);
            await e2e.assertToast('disimpan');

            await e2e.downloadAndVerify(() => e2e.page.locator('a:has-text("Download Template / Export Excel")').click(), '.xlsx');
            await e2e.page.getByRole('button', { name: 'Import Excel', exact: true }).click();
            const mImpSas = e2e.page.locator('#modal-import-sas');
            await mImpSas.waitFor({ state: 'visible' });
            const sasCsv = writeTestCsv(
                path.join(e2e.fixturesDir, 'import-sas.csv'),
                ['NIS', 'NISN', 'Nama Santri', 'L/P', 'PTS', 'PAS / SAS'],
                [
                    [state.students.ahmad.nis, state.students.ahmad.nisn, state.students.ahmad.name, 'L', '89', '93'],
                    [state.students.bilal.nis, state.students.bilal.nisn, state.students.bilal.name, 'L', '81', '85'],
                ],
            );
            await mImpSas.locator('input[name="excel_file"]').setInputFiles(sasCsv);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mImpSas.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('PTS/PAS');

            // 5. Beranda Nilai: Capaian Kompetensi (Simpan & Reset Otomatis) + Kirim Nilai!
            await e2e.goto('/penilaian?mapel=MTK&kelas=VII-A');
            await e2e.page.locator('button:has-text("Capaian Kompetensi")').click();
            const mCap = e2e.page.locator('#modal-capaian-kompetensi');
            await mCap.waitFor({ state: 'visible' });
            await mCap.locator('textarea').first().fill('Ananda menunjukkan penguasaan aljabar sangat baik.');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mCap.locator('button[name="action"][value="save"]').click(),
            ]);
            await e2e.assertToast('Capaian');

            await e2e.page.locator('button:has-text("Capaian Kompetensi")').click();
            await mCap.waitFor({ state: 'visible' });
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mCap.locator('button[name="action"][value="reset_all"]').click(),
            ]);
            await e2e.assertToast('otomatis');

            await e2e.page.getByRole('button', { name: 'Kirim Nilai', exact: true }).click();
            const mKirim = e2e.page.locator('#modal-kirim-nilai');
            await mKirim.waitFor({ state: 'visible' });
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mKirim.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('Terkirim');

            // 6. Isi & Kirim Bahasa Arab VII-A secara ringkas
            await e2e.goto('/penilaian/sumatif?mapel=ARB&kelas=VII-A');
            await e2e.page.locator('button[data-sumatif-open-create]').click();
            await mTambahNh.waitFor({ state: 'visible' });
            await mTambahNh.locator('input[name="tp_number"]').fill('1');
            await mTambahNh.locator('textarea[name="material_summary"]').fill('Hiwar & Mufradat Dasar');
            await mTambahNh.locator('input[data-sumatif-bulk]').fill('88');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mTambahNh.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.goto('/penilaian/sas?mapel=ARB&kelas=VII-A');
            await e2e.page.locator('input[name="bulk_pas"]').fill('90');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[name="action"][value="bulk"]').click(),
            ]);
            await e2e.goto('/penilaian?mapel=ARB&kelas=VII-A');
            await e2e.page.getByRole('button', { name: 'Kirim Nilai', exact: true }).click();
            await mKirim.waitFor({ state: 'visible' });
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mKirim.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
        });

        await e2e.step('Wali Kelas VII-A: Lengkapi Biodata, Absensi, Prestasi, Catatan & Buka Kunci Mapel', async () => {
            // Data Santri Kelas + Lengkapi Biodata
            await e2e.goto('/wali-kelas/santri');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('a:has-text("Lengkapi Biodata")').click(),
            ]);
            await e2e.page.locator('textarea[name="address"]').fill('Jl. Pesantren No. 1, Cimahi Utara');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await e2e.assertToast('berhasil');

            // Absensi Santri
            await e2e.goto('/wali-kelas/absensi-kepribadian');
            const ahmadAbs = e2e.page.locator('tr', { hasText: state.students.ahmad.name });
            await ahmadAbs.locator('input[name$="[sick]"]').fill('1');
            await ahmadAbs.locator('input[name$="[permission]"]').fill('2');
            await ahmadAbs.locator('input[name$="[absent]"]').fill('0');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Absensi")').click(),
            ]);
            await e2e.assertToast('disimpan');

            // Prestasi Santri: Tambah nyata + Tambah & Hapus dummy
            await e2e.goto('/wali-kelas/prestasi');
            const mPrest = e2e.page.locator('#modal-tambah-prestasi');
            for (const pres of [
                { student: state.students.ahmad.name, type: 'Akademik', title: 'Juara 1 KSM Matematika Tingkat Kota' },
                { student: state.students.bilal.name, type: 'Non-Akademik', title: 'Prestasi Uji Hapus' },
            ]) {
                await e2e.page.locator('button:has-text("Tambah Prestasi")').click();
                await mPrest.waitFor({ state: 'visible' });
                const stOpt = await mPrest.locator('select[name="student_id"] option', { hasText: pres.student }).getAttribute('value');
                await mPrest.locator('select[name="student_id"]').selectOption(stOpt);
                await mPrest.locator('select[name="type"]').selectOption(pres.type);
                await mPrest.locator('textarea[name="title"]').fill(pres.title);
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    mPrest.locator('form[method="POST"] button[type="submit"]').click(),
                ]);
            }
            const delPresRow = e2e.page.locator('tr', { hasText: 'Prestasi Uji Hapus' }).first();
            await e2e.confirmDialogAccept(() => delPresRow.locator('button:has-text("Hapus")').click());
            await e2e.assertToast('dihapus');

            // Catatan Wali Kelas (+ Live Search filter)
            await e2e.goto('/wali-kelas/catatan');
            await e2e.page.locator('input[name="search_catatan"]').fill('Bilal');
            await e2e.page.locator('input[name="search_catatan"]').fill('');
            await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).locator('textarea[name^="notes["]').fill('Pertahankan prestasi akademik dan hafalan Al-Quran.');
            await e2e.page.locator('tr', { hasText: state.students.bilal.name }).locator('textarea[name^="notes["]').fill('Tingkatkan kedisiplinan murojaah harian.');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"][form="form-catatan-walas"]').click(),
            ]);
            await e2e.assertToast('disimpan');

            // Status & Nilai Kelas: Uji Buka Kunci Bahasa Arab lalu Kirim Ulang
            await e2e.goto('/wali-kelas');
            const arbStatusRow = e2e.page.locator('tr', { hasText: 'Bahasa Arab' }).first();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                arbStatusRow.locator('button:has-text("Buka Kunci")').click(),
            ]);
            await e2e.assertToast('dibuka');

            await e2e.goto('/penilaian?mapel=ARB&kelas=VII-A');
            await e2e.page.getByRole('button', { name: 'Kirim Nilai', exact: true }).click();
            const mKirim = e2e.page.locator('#modal-kirim-nilai');
            await mKirim.waitFor({ state: 'visible' });
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                mKirim.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
        });
    });
}
