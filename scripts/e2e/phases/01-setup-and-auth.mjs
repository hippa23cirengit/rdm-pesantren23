import path from 'node:path';
import { writeTestPng } from '../lib/helpers.mjs';

export async function runPhase01SetupAndAuth(e2e, state) {
    await e2e.phase('Fase 1: Kondisi Nol, Setup Wizard & Autentikasi Lengkap', async () => {
        await e2e.step('DB kosong mengarahkan / dan /masuk ke halaman Setup Awal (/setup)', async () => {
            await e2e.goto('/');
            await e2e.assertUrlIncludes('/setup');
            await e2e.goto('/masuk');
            await e2e.assertUrlIncludes('/setup');
        });

        await e2e.step('Validasi Setup Awal menolak konfirmasi kata sandi tidak cocok', async () => {
            await e2e.page.locator('input[name="name"]').fill('MTs Uji Validasi');
            await e2e.page.locator('input[name="admin_name"]').fill('Proktor Uji');
            await e2e.page.locator('input[name="admin_email"]').fill('proktor@contoh.test');
            await e2e.page.locator('input[name="admin_password"]').fill('Password123');
            await e2e.page.locator('input[name="admin_password_confirmation"]').fill('BedaPass123');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]').click(),
            ]);
            await e2e.assertUrlIncludes('/setup');
            await e2e.assertValidationError();
        });

        await e2e.step('Menyelesaikan Wizard Setup Awal dari 0 dengan upload logo PNG lembaga', async () => {
            const setupLogoPath = writeTestPng(path.join(e2e.fixturesDir, 'logo-setup.png'), [0, 84, 44]);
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

        await e2e.step('Cek halaman Catatan Rilis dan tautan kembali ke Beranda', async () => {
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
        });

        await e2e.step('Ubah Kata Sandi sendiri (validasi gagal + sukses) lalu Logout', async () => {
            await e2e.page.locator('header details.dropdown > summary').click();
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('header details.dropdown a:has-text("Ubah Kata Sandi")').click(),
            ]);
            await e2e.assertUrlIncludes('/profil/kata-sandi');

            await e2e.page.locator('input[name="current_password"]').fill('SalahSandi99');
            await e2e.page.locator('input[name="password"]').fill('SandiBaru#99');
            await e2e.page.locator('input[name="password_confirmation"]').fill('SandiBaru#99');
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]:has-text("Simpan Kata Sandi Baru")').click(),
            ]);
            await e2e.assertUrlIncludes('/profil/kata-sandi');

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

            // Uji modal Lupa Kata Sandi, halaman /lupa-password, revealable toggle & gagal login
            await e2e.page.locator('button:has-text("Lupa kata sandi?")').click();
            await e2e.page.locator('#modal-lupa-sandi').waitFor({ state: 'visible' });
            await e2e.page.locator('#modal-lupa-sandi button:has-text("Mengerti")').click();
            await e2e.page.locator('#modal-lupa-sandi').waitFor({ state: 'hidden' });

            await e2e.goto('/lupa-password');
            await e2e.page.locator('input[name="email"]').fill(state.proktor.email);
            await Promise.all([
                e2e.page.waitForNavigation({ waitUntil: 'networkidle' }),
                e2e.page.locator('button[type="submit"]').click(),
            ]);
            await e2e.page.locator('a:has-text("Kembali ke halaman masuk")').click();
            await e2e.page.waitForLoadState('networkidle');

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

            // Uji login gagal (1x percobaan saja)
            await e2e.login('tidakada@contoh.test', 'SalahTotal');
            await e2e.assertUrlIncludes('/masuk');

            // Login pakai Email dengan sandi baru lalu kembalikan sandi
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
