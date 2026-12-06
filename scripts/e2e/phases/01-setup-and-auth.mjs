import path from 'node:path';
import { resolveLogoFile, writeInvalidTextFile } from '../lib/helpers.mjs';

export async function runPhase01SetupAndAuth(e2e, state) {
    await e2e.phase('Fase 1: Kondisi Nol, Setup Wizard & Autentikasi Lengkap', async () => {
        await e2e.step('DB kosong mengarahkan /, /masuk, dan /beranda ke Setup Awal (/setup)', async () => {
            await e2e.goto('/');
            await e2e.assertUrlIncludes('/setup');
            await e2e.goto('/masuk');
            await e2e.assertUrlIncludes('/setup');
            await e2e.goto('/beranda');
            await e2e.assertUrlIncludes('/setup');
        });

        await e2e.step('Negatif Setup Awal: tolak sandi tak cocok & upload file non-gambar', async () => {
            const invalidFile = writeInvalidTextFile(path.join(e2e.fixturesDir, 'invalid-logo.txt'));
            state.files.invalidUpload = invalidFile;

            await e2e.page.locator('input[name="name"]').fill('MTs Uji Validasi');
            await e2e.page.locator('input[name="admin_name"]').fill('Proktor Uji');
            await e2e.page.locator('input[name="admin_email"]').fill('proktor@contoh.test');
            await e2e.page.locator('input[name="admin_password"]').fill('Password123');
            await e2e.page.locator('input[name="admin_password_confirmation"]').fill('BedaPass123');
            await e2e.page.locator('input[name="app_logo_file"]').setInputFiles(invalidFile);

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]').click(),
            ]);
            await e2e.assertUrlIncludes('/setup');
            await e2e.assertValidationError();
        });

        await e2e.step('Positif Setup Awal dari 0 dengan upload logo PNG lembaga valid', async () => {
            const setupLogoPath = resolveLogoFile(
                state.logoSources?.setup,
                path.join(e2e.fixturesDir, 'logo-setup.png'),
                [0, 84, 44],
            );
            state.files.setupLogo = setupLogoPath;

            await e2e.page.locator('input[name="name"]').fill('MTs Persis E2E Nusantara');
            await e2e.page.locator('select[name="school_type"]').selectOption('mts');
            await e2e.page.locator('input[name="npsn"]').fill(state.school.npsn);
            await e2e.page.locator('input[name="nsm"]').fill(state.school.nsm);
            await e2e.page.locator('input[name="app_name"]').fill('RDM Persis E2E');
            await e2e.page.locator('input[name="address"]').fill('Jl. Pesantren Merdeka No. 23, Kab. Bandung Barat');
            await e2e.page.locator('input[name="app_logo_file"]').setInputFiles(setupLogoPath);

            await e2e.page.locator('input[name="admin_name"]').fill(state.proktor.name);
            await e2e.page.locator('input[name="admin_email"]').fill(state.proktor.email);
            await e2e.page.locator('input[name="admin_password"]').fill(state.proktor.password);
            await e2e.page.locator('input[name="admin_password_confirmation"]').fill(state.proktor.password);

            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]').click(),
            ]);

            await e2e.assertUrlIncludes('/beranda');
            await e2e.assertToast('MTs Persis E2E Nusantara');
            const logoSrc = await e2e.page.locator('aside img').first().getAttribute('src');
            if (!logoSrc || !logoSrc.includes('/media/app-logos/')) {
                throw new Error(`Logo setup tidak menggunakan rute /media/app-logos/: ${logoSrc}`);
            }
        });

        await e2e.step('Cek Catatan Rilis dari dropdown topbar dan tautan versi footer sidebar', async () => {
            await e2e.page.locator('header details.dropdown > summary').click();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('header details.dropdown a:has-text("Catatan Rilis")').click(),
            ]);
            await e2e.assertUrlIncludes('/catatan-rilis');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Kembali ke Beranda")').click(),
            ]);
            await e2e.assertUrlIncludes('/beranda');

            // Cek tautan versi pada footer sidebar
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('aside a[href*="/catatan-rilis"]').click(),
            ]);
            await e2e.assertUrlIncludes('/catatan-rilis');
            await e2e.goto('/beranda');
        });

        await e2e.step('Ubah Kata Sandi sendiri (negatif: sandi lama salah, sama dgn lama, batal; lalu positif)', async () => {
            await e2e.page.locator('header details.dropdown > summary').click();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('header details.dropdown a:has-text("Ubah Kata Sandi")').click(),
            ]);
            await e2e.assertUrlIncludes('/profil/kata-sandi');

            // 1. Uji tombol Batal kembali ke beranda
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('a:has-text("Batal")').click(),
            ]);
            await e2e.assertUrlIncludes('/beranda');
            await e2e.goto('/profil/kata-sandi');

            // 2. Negatif: sandi saat ini salah
            await e2e.page.locator('input[name="current_password"]').fill('SalahSandi99');
            await e2e.page.locator('input[name="password"]').fill('SandiBaru#99');
            await e2e.page.locator('input[name="password_confirmation"]').fill('SandiBaru#99');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Kata Sandi Baru")').click(),
            ]);
            await e2e.assertValidationError();

            // 3. Negatif: sandi baru sama dengan sandi lama
            await e2e.page.locator('input[name="current_password"]').fill(state.proktor.password);
            await e2e.page.locator('input[name="password"]').fill(state.proktor.password);
            await e2e.page.locator('input[name="password_confirmation"]').fill(state.proktor.password);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Kata Sandi Baru")').click(),
            ]);
            await e2e.assertValidationError();

            // 4. Positif: ubah sandi lalu login dengan sandi baru & kembalikan
            const tempPass = 'ProktorTemp#2026';
            await e2e.page.locator('input[name="current_password"]').fill(state.proktor.password);
            await e2e.page.locator('input[name="password"]').fill(tempPass);
            await e2e.page.locator('input[name="password_confirmation"]').fill(tempPass);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Kata Sandi Baru")').click(),
            ]);
            await e2e.assertToast('berhasil');

            await e2e.logout();
            await e2e.assertUrlIncludes('/masuk');

            // Uji modal info Lupa Kata Sandi (tutup pakai Mengerti, buka lagi & tutup pakai X)
            await e2e.page.locator('button:has-text("Lupa kata sandi?")').click();
            const lupaModal = e2e.page.locator('#modal-lupa-sandi');
            await lupaModal.waitFor({ state: 'visible' });
            await lupaModal.locator('button:has-text("Mengerti")').click();
            await lupaModal.waitFor({ state: 'hidden' });

            await e2e.page.locator('button:has-text("Lupa kata sandi?")').click();
            await lupaModal.waitFor({ state: 'visible' });
            await lupaModal.locator('button[aria-label="Tutup dialog"]').first().click();
            await lupaModal.waitFor({ state: 'hidden' });

            // Uji toggle mata kata sandi pada form login
            const passInput = e2e.page.locator('input[name="password"]');
            await passInput.fill('CekReveal');
            const toggleBtn = e2e.page.locator('button[aria-label="Tampilkan kata sandi"]');
            if (await toggleBtn.count()) {
                await toggleBtn.click();
                const typeNow = await passInput.getAttribute('type');
                if (typeNow !== 'text') {
                    throw new Error(`Tombol tampilkan sandi tidak mengubah type menjadi text (${typeNow})`);
                }
            }

            // Uji negatif login gagal (1x percobaan saja)
            await e2e.login('tidakada@contoh.test', 'SalahTotal');
            await e2e.assertUrlIncludes('/masuk');
            await e2e.assertValidationError();

            // Login pakai Email dengan sandi baru lalu kembalikan ke sandi awal
            await e2e.login(state.proktor.email, tempPass);
            await e2e.assertUrlIncludes('/beranda');
            await e2e.goto('/profil/kata-sandi');
            await e2e.page.locator('input[name="current_password"]').fill(tempPass);
            await e2e.page.locator('input[name="password"]').fill(state.proktor.password);
            await e2e.page.locator('input[name="password_confirmation"]').fill(state.proktor.password);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Kata Sandi Baru")').click(),
            ]);
            await e2e.assertToast('berhasil');
        });

        await e2e.step('Login fallback menggunakan NPSN dan NSM berhasil', async () => {
            await e2e.logout();
            await e2e.login(state.school.npsn, state.proktor.password);
            await e2e.assertUrlIncludes('/beranda');

            await e2e.logout();
            await e2e.login(state.school.nsm, state.proktor.password);
            await e2e.assertUrlIncludes('/beranda');
        });
    });
}
