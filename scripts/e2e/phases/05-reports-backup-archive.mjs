import fs from 'node:fs';

export async function runPhase05ReportsBackupArchive(e2e, state) {
    await e2e.phase('Fase 5: Rapor, Semua 8 Jenis PDF/Excel, Mudir, Backup/Restore, Tahun Ajaran Baru & Arsip', async () => {
        await e2e.step('Leger & Cetak Rapor: Filter, Cari, Legger Excel & seluruh 8 Cetak PDF (Alamat + Logo otomatis)', async () => {
            await e2e.goto('/rapor');

            // Search santri Ahmad -> Reset
            await e2e.page.locator('input[name="q"]').fill('Ahmad');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Cari")').click(),
            ]);
            await e2e.page.locator('tr', { hasText: state.students.ahmad.name }).first().waitFor({ state: 'visible' });
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Reset")').click(),
            ]);

            // Uji 6 cetak per-santri pada Ahmad (Nilai, Rapor, Rekap, Sampul, Identitas, Lampiran)
            const ahmadRow = e2e.page.locator('tr', { hasText: state.students.ahmad.name }).first();
            await e2e.openPrintTabAndVerify(() => ahmadRow.locator('a:has-text("Nilai")').click(), [state.students.ahmad.name, 'Matematika']);
            await e2e.openPrintTabAndVerify(
                () => ahmadRow.locator('a:has-text("Rapor")').click(),
                [state.students.ahmad.name, state.school.address, 'Bandung Barat'],
            );
            await e2e.openPrintTabAndVerify(() => ahmadRow.locator('a:has-text("Rekap")').click(), [state.students.ahmad.name]);

            const aksiId = await ahmadRow.locator('button[popovertarget]').getAttribute('popovertarget');
            await e2e.openPrintTabAndVerify(() => e2e.openDropdownAndClick(aksiId, 'Sampul'), [state.students.ahmad.name, 'Bandung Barat']);
            await e2e.openPrintTabAndVerify(() => e2e.openDropdownAndClick(aksiId, 'Identitas'), [state.students.ahmad.name, state.school.address, 'Bandung Barat']);
            await e2e.openPrintTabAndVerify(() => e2e.openDropdownAndClick(aksiId, 'Lampiran'), [state.students.ahmad.name]);

            // Uji 5 tombol cetak batch + 1 Legger Excel
            await e2e.openPrintTabAndVerify(() => e2e.page.getByRole('link', { name: 'Semua Rapor', exact: true }).click(), [state.students.ahmad.name, state.students.bilal.name]);
            await e2e.openPrintTabAndVerify(() => e2e.page.getByRole('link', { name: 'Semua Nilai', exact: true }).click(), [state.students.ahmad.name]);
            await e2e.openPrintTabAndVerify(() => e2e.page.locator('a[href$="/sampul"]').first().click(), [state.students.ahmad.name]);
            await e2e.openPrintTabAndVerify(() => e2e.page.locator('a[href$="/biodata"]').first().click(), [state.students.ahmad.name]);
            await e2e.openPrintTabAndVerify(() => e2e.page.getByRole('link', { name: 'Legger PDF', exact: true }).click(), [state.students.ahmad.name]);
            await e2e.downloadAndVerify(() => e2e.page.getByRole('link', { name: 'Legger Excel', exact: true }).click(), '.xlsx');
        });

        await e2e.step('Akun Kepala Madrasah (Mudir): Monitoring Status Nilai & Leger (dan 403 ke menu Admin)', async () => {
            await e2e.logout();
            await e2e.login(state.teachers.mudir.email, state.teachers.mudir.password);
            await e2e.assertUrlIncludes('/beranda');

            await e2e.goto('/rapor/status-nilai');
            await e2e.page.locator('select[name="kelas"]').waitFor({ state: 'visible' });
            await e2e.page.locator('table').first().getByText('Matematika').first().waitFor({ state: 'visible' });

            await e2e.goto('/rapor');
            await e2e.page.getByText(state.students.ahmad.name).first().waitFor({ state: 'visible' });

            // Mudir tidak berhak membuka admin pengguna / backup
            await e2e.expectForbidden('/pengguna');
            await e2e.expectForbidden('/administrasi/backup-restore');
        });

        await e2e.step('Proktor: Pencarian Aktivitas Dashboard, Status Nilai VII-B & Buka Kunci -> Backup & Restore (.rdm)', async () => {
            await e2e.logout();
            await e2e.login(state.proktor.email, state.proktor.password);

            // Dashboard Admin search & reset
            await e2e.page.locator('input[name="q"]').fill('Proktor');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Cari")').click(),
            ]);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Reset")').click(),
            ]);

            // Status Nilai filter VII-B
            await e2e.goto('/rapor/status-nilai');
            const viiBOption = await e2e.page.locator('select[name="kelas"] option', { hasText: 'VII-B' }).getAttribute('value');
            await e2e.page.locator('select[name="kelas"]').selectOption(viiBOption);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Tampilkan")').click(),
            ]);

            // Backup & Restore (.rdm)
            await e2e.goto('/administrasi/backup-restore');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Buat Backup Sekarang")').click(),
            ]);
            await e2e.assertToast('Cadangan');

            const downloadedBackup = await e2e.downloadAndVerify(
                () => e2e.page.locator('a:has-text("Unduh")').first().click(),
                '.rdm',
            );
            const rawJson = JSON.parse(fs.readFileSync(downloadedBackup.path, 'utf8'));
            if (!rawJson.app_version || !rawJson.tables || !rawJson.tables.students) {
                throw new Error('Isi file cadangan .rdm tidak valid atau tidak memiliki app_version/tables.');
            }
            state.files.backupArchive = downloadedBackup.path;

            // Pulihkan data dari file .rdm tersebut (+ uji dialog konfirmasi)
            await e2e.page.locator('input[name="backup_file"]').setInputFiles(downloadedBackup.path);
            await e2e.confirmDialogAccept(() => e2e.page.locator('button[type="submit"]:has-text("Pulihkan Data")').click());
            await e2e.assertToast('dipulihkan');
        });

        await e2e.step('Pindah ke Semester Genap -> Transisi Tahun Ajaran Baru & Verifikasi Arsip Rapor (/rapor/arsip)', async () => {
            // Pindah ke Semester Genap terlebih dahulu di tab Pengaturan agar Buka Tahun Ajaran Baru terbuka
            await e2e.goto('/akademik');
            const formAktif = e2e.page.locator('form[action*="aktifkan-pilihan"]');
            await formAktif.locator('select[name="academic_year"]').selectOption(state.periods.initialYear);
            await formAktif.locator('select[name="semester"]').selectOption('genap');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                formAktif.locator('button[type="submit"]:has-text("Simpan Pengaturan")').click(),
            ]);
            await e2e.assertToast('Genap');

            await e2e.goto('/akademik?tab=tahun-pelajaran');
            const formTransition = e2e.page.locator('form[action*="tahun-ajaran-baru"]');
            await formTransition.locator('select[name="academic_year"]').selectOption(state.periods.nextYear);
            await formTransition.locator('select[name="semester"]').selectOption('ganjil');
            await formTransition.locator('input[name="confirm_academic_year"]').fill(state.periods.nextYear);

            await e2e.confirmDialogAccept(() => formTransition.locator('button[type="submit"]:has-text("Proses & Aktifkan Tahun Ajaran Baru")').click());
            await e2e.assertToast('berhasil');

            // Verifikasi periode aktif di sidebar menjadi 2027/2028
            const sidebarText = await e2e.page.locator('aside').innerText();
            if (!sidebarText.includes(state.periods.nextYear)) {
                throw new Error(`Periode aktif di sidebar belum berubah menjadi ${state.periods.nextYear}`);
            }

            // Buka Arsip Rapor periode sebelumnya (2026/2027) -> test cetak & Legger Excel arsip
            await e2e.goto('/rapor/arsip');
            await e2e.assertToast(state.periods.initialYear);
            await e2e.page.locator('input[name="q"]').fill('Ahmad');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Cari")').click(),
            ]);

            const arsipRow = e2e.page.locator('tr', { hasText: state.students.ahmad.name }).first();
            await e2e.openPrintTabAndVerify(
                () => arsipRow.locator('a:has-text("Rapor")').click(),
                [state.students.ahmad.name, state.school.address],
            );
            await e2e.downloadAndVerify(() => e2e.page.locator('a:has-text("Legger Excel")').click(), '.xlsx');
        });
    });
}
