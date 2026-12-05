import path from 'node:path';
import { writeTestCsv, writeTestPng } from '../lib/helpers.mjs';

export async function runPhase03StudentsAndSettings(e2e, state) {
    await e2e.phase('Fase 3: Santri, Pindah Kelas, Mutasi/Alumni, Ekskul & Pengaturan Cetak', async () => {
        await e2e.step('Data Santri: Tambah, Pencarian Live, Detail, Ubah Biodata, Hapus & Excel', async () => {
            await e2e.goto('/santri');
            const modalAdd = e2e.page.locator('#modal-tambah-santri');

            const studentsToCreate = [
                { ...state.students.ahmad, room: 'VII-A' },
                { ...state.students.bilal, room: 'VII-A' },
                { ...state.students.citra, room: 'VII-B' },
                { nis: '260004', nisn: '0099000004', name: 'Santri Mutasi Uji', gender: 'L', room: 'VII-A' },
                { nis: '260005', nisn: '0099000005', name: 'Santri Hapus Uji', gender: 'P', room: 'VII-A' },
            ];

            for (const st of studentsToCreate) {
                await e2e.page.locator('button:has-text("Tambah Santri")').click();
                await modalAdd.waitFor({ state: 'visible' });
                await modalAdd.locator('input[name="nis"]').fill(st.nis);
                await modalAdd.locator('input[name="nisn"]').fill(st.nisn);
                const optVal = await modalAdd.locator('select[name="classroom_id"] option', { hasText: st.room }).getAttribute('value');
                await modalAdd.locator('select[name="classroom_id"]').selectOption(optVal);
                await modalAdd.locator('input[name="name"]').fill(st.name);
                await modalAdd.locator('select[name="gender"]').selectOption(st.gender);
                await modalAdd.locator('input[name="birth_place"]').fill('Bandung');
                await modalAdd.locator('input[name="birth_date"]').fill('2013-05-14');
                await modalAdd.locator('input[name="father_name"]').fill(`Ayah ${st.name}`);
                await modalAdd.locator('input[name="mother_name"]').fill(`Ibu ${st.name}`);

                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalAdd.locator('button[type="submit"]:has-text("Simpan")').click(),
                ]);
                await e2e.assertToast(st.name);
            }

            // Test filter live search Alpine + filter rombel
            await e2e.page.locator('#cari-santri').fill('Bilal');
            await e2e.page.locator('tr', { hasText: state.students.bilal.name }).first().waitFor({ state: 'visible' });
            const clearSearchBtn = e2e.page.locator('button:has-text("Bersihkan")').or(e2e.page.locator('button[aria-label*="Bersih"]'));
            if (await clearSearchBtn.count()) {
                await clearSearchBtn.first().click();
            } else {
                await e2e.page.locator('#cari-santri').fill('');
            }

            // Detail & Edit Santri Hapus Uji -> lalu hapus via konfirmasi
            const dummyRow = e2e.page.locator('tr', { hasText: 'Santri Hapus Uji' }).first();
            const ddDummy = await dummyRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.openDropdownAndClick(ddDummy, 'Lihat Detail'),
            ]);
            await e2e.assertToast('Santri Hapus Uji');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Ubah Data")').click(),
            ]);
            await e2e.page.locator('input[name="phone"]').fill('081234567890');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan")').click(),
            ]);
            await e2e.assertToast('081234567890');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Kembali")').click(),
            ]);

            const dummyRow2 = e2e.page.locator('tr', { hasText: 'Santri Hapus Uji' }).first();
            const ddDummy2 = await dummyRow2.locator('button[popovertarget]').getAttribute('popovertarget');
            await e2e.confirmDialogAccept(() => e2e.openDropdownAndClick(ddDummy2, 'Hapus Santri'));
            await e2e.assertToast('dihapus');

            // Excel Export, Template & Import Santri
            await e2e.downloadAndVerify(() => e2e.page.locator('a:has-text("Export Excel")').click(), '.xlsx');
            await e2e.page.getByRole('button', { name: 'Import Excel', exact: true }).click();
            const modalImp = e2e.page.locator('#modal-import-santri');
            await modalImp.waitFor({ state: 'visible' });
            await e2e.downloadAndVerify(() => modalImp.locator('a:has-text("Download Template Excel")').click(), '.xlsx');
            const stCsv = writeTestCsv(
                path.join(e2e.fixturesDir, 'import-students.csv'),
                ['NIS', 'NISN', 'Nama Lengkap Santri', 'L/P', 'Rombel'],
                [['260006', '0099000006', 'Dina Santri Import', 'P', 'VII-B']],
            );
            await modalImp.locator('input[name="excel_file"]').setInputFiles(stCsv);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalImp.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('Dina Santri Import');
        });

        await e2e.step('Pindah Kelas: mutasi internal VII-A ke VII-B menggunakan dropdown Alpine dinamis', async () => {
            await e2e.goto('/santri/pindah-kelas');
            const stOpt = await e2e.page.locator('select[name="student_id"] option', { hasText: 'Santri Mutasi Uji' }).getAttribute('value');
            await e2e.page.locator('select[name="student_id"]').selectOption(stOpt);

            // Tunggu Alpine mengisi select to_classroom_id dengan VII-B
            const targetOpt = e2e.page.locator('select[name="to_classroom_id"] option', { hasText: 'VII-B' });
            await targetOpt.waitFor({ state: 'attached' });
            const targetVal = await targetOpt.getAttribute('value');
            await e2e.page.locator('select[name="to_classroom_id"]').selectOption(targetVal);
            await e2e.page.locator('input[name="reason"]').fill('Penyesuaian rombel hafalan');

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('main button[type="submit"]:has-text("Proses Pindah Kelas")').click(),
            ]);
            await e2e.assertToast('Penyesuaian rombel hafalan');
        });

        await e2e.step('Alumni & Mutasi Keluar: catat mutasi keluar, cek tab & live search', async () => {
            await e2e.goto('/santri/alumni-mutasi');
            await e2e.page.getByRole('button', { name: 'Catat Mutasi Keluar', exact: true }).click();
            const modalMut = e2e.page.locator('#modal-mutasi-keluar');
            await modalMut.waitFor({ state: 'visible' });

            const stOpt = await modalMut.locator('select[name="student_id"] option', { hasText: 'Santri Mutasi Uji' }).getAttribute('value');
            await modalMut.locator('select[name="student_id"]').selectOption(stOpt);
            await modalMut.locator('select[name="category"]').selectOption('transferred');
            await modalMut.locator('input[name="mutation_date"]').fill('2026-11-15');
            await modalMut.locator('input[name="letter_number"]').fill('SKM/023/E2E/2026');
            await modalMut.locator('input[name="destination_school"]').fill('MTsN 1 Bandung');
            await modalMut.locator('textarea[name="reason"]').fill('Pindah domisili keluarga');

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                modalMut.locator('form[method="POST"] button[type="submit"]').click(),
            ]);
            await e2e.assertToast('Mutasi');

            await e2e.page.locator('button:has-text("Mutasi Keluar"):not(:has-text("Catat")):visible').click();
            await e2e.page.locator('#cari-mutasi').fill('MTsN 1 Bandung');
            await e2e.page.locator('tr', { hasText: 'Santri Mutasi Uji' }).first().waitFor({ state: 'visible' });
        });

        await e2e.step('Master Ekstrakurikuler: buat Pramuka & Hadroh, edit, search live, dan hapus dummy', async () => {
            await e2e.goto('/rapor/ekstrakurikuler');
            const modalEkskul = e2e.page.locator('#modal-tambah-ekskul');

            for (const item of [
                { name: 'Pramuka', coord: state.teachers.zaki.name, schedule: 'Sabtu, 14.00 WIB' },
                { name: 'Hadroh', coord: state.teachers.ekskulOnly.name, schedule: 'Kamis, 15.30 WIB' },
                { name: 'Ekskul Uji Hapus', coord: null, schedule: 'Jumat, 13.00 WIB' },
            ]) {
                await e2e.page.locator('button:has-text("Tambah Ekstrakurikuler")').click();
                await modalEkskul.waitFor({ state: 'visible' });
                await modalEkskul.locator('input[name="name"]').fill(item.name);
                if (item.coord) {
                    const coordVal = await modalEkskul.locator('select[name="coordinator_id"] option', { hasText: item.coord }).getAttribute('value');
                    await modalEkskul.locator('select[name="coordinator_id"]').selectOption(coordVal);
                }
                await modalEkskul.locator('input[name="schedule"]').fill(item.schedule);
                await Promise.all([
                    e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                    modalEkskul.locator('form[method="POST"] button[type="submit"]').click(),
                ]);
                await e2e.assertToast(item.name);
            }

            // Live search ekskul
            await e2e.page.locator('#cari-ekskul').fill('Hadroh');
            await e2e.page.locator('tr', { hasText: 'Hadroh' }).first().waitFor({ state: 'visible' });
            await e2e.page.locator('#cari-ekskul').fill('');

            // Edit ekskul dummy lalu hapus
            const rowDummy = e2e.page.locator('tr', { hasText: 'Ekskul Uji Hapus' }).first();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                rowDummy.locator('a:has-text("Edit")').click(),
            ]);
            await e2e.page.locator('input[name="name"]').fill('Ekskul Diedit Hapus');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Perubahan")').click(),
            ]);

            const rowEdited = e2e.page.locator('tr', { hasText: 'Ekskul Diedit Hapus' }).first();
            await e2e.confirmDialogAccept(() => rowEdited.locator('button:has-text("Hapus")').click());
            await e2e.assertToast('dihapus');
        });

        await e2e.step('Pengaturan Cetak Rapor: preview kop live tanpa Alpine, upload logo kiri/kanan, reset & simpan', async () => {
            await e2e.goto('/rapor/pengaturan-cetak');
            const leftLogo = writeTestPng(path.join(e2e.fixturesDir, 'logo-kop-kiri.png'), [3, 105, 161]);
            const rightLogo = writeTestPng(path.join(e2e.fixturesDir, 'logo-kop-kanan.png'), [128, 86, 0]);
            state.files.leftLogo = leftLogo;
            state.files.rightLogo = rightLogo;

            // Uji reset default dulu
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[name="reset_defaults"][value="1"]').click(),
            ]);
            await e2e.assertToast('default');

            // Atur mode custom + upload logo kiri & kanan + pratinjau kop live
            await e2e.page.locator('select[name="print_logo_left_mode"]').selectOption('custom');
            await e2e.page.locator('input[name="print_logo_left_file"]').setInputFiles(leftLogo);
            await e2e.page.locator('select[name="print_logo_right_mode"]').selectOption('custom');
            await e2e.page.locator('input[name="print_logo_right_file"]').setInputFiles(rightLogo);

            await e2e.page.locator('select[name="print_kop_mode"]').selectOption('custom');
            await e2e.page.locator('input[name="print_kop_line1"]').fill('PESANTREN PERSATUAN ISLAM NO. 23 E2E');
            await e2e.page.locator('input[name="print_kop_line2"]').fill('MADRASAH TSANAWIYAH PERSIS 23');
            await e2e.page.locator('input[name="print_kop_line3"]').fill(state.school.address);
            await e2e.page.locator('input[name="print_kop_line4"]').fill('NPSN: 20299901 | NSM: 121232049901');

            const previewText = await e2e.page.locator('[data-print-preview-line1]').innerText();
            if (!previewText.includes('PESANTREN PERSATUAN ISLAM NO. 23 E2E')) {
                throw new Error(`Pratinjau Kop Surat tidak terupdate live: "${previewText}"`);
            }

            await e2e.page.locator('input[name="print_cover_regency"]').fill('Kabupaten Bandung Barat');
            await e2e.page.locator('input[name="print_cover_province"]').fill('Jawa Barat');
            await e2e.page.locator('input[name="report_place"]').fill('Bandung Barat');
            await e2e.page.locator('input[name="report_date"]').fill('2026-12-19');
            await e2e.page.locator('input[name="watermark_text"]').fill('ASLI MTs E2E');

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('main button[type="submit"]:has-text("Simpan Pengaturan Cetak")').click(),
            ]);
            await e2e.assertToast('berhasil');
        });
    });
}
