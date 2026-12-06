import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';

/**
 * Buat file PNG RGB valid beresolusi 64x64 dengan warna tertentu (untuk test upload logo).
 */
export function writeTestPng(filePath, [r, g, b] = [0, 84, 44]) {
    const width = 64;
    const height = 64;
    const signature = Buffer.from([137, 80, 78, 71, 13, 10, 26, 10]);

    const crcTable = new Uint32Array(256);
    for (let n = 0; n < 256; n += 1) {
        let c = n;
        for (let k = 0; k < 8; k += 1) {
            c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1;
        }
        crcTable[n] = c >>> 0;
    }
    const crc32 = (buf) => {
        let c = 0xffffffff;
        for (let i = 0; i < buf.length; i += 1) {
            c = crcTable[(c ^ buf[i]) & 0xff] ^ (c >>> 8);
        }
        return (c ^ 0xffffffff) >>> 0;
    };
    const chunk = (type, data) => {
        const len = Buffer.alloc(4);
        len.writeUInt32BE(data.length, 0);
        const typeBuf = Buffer.from(type, 'ascii');
        const crc = Buffer.alloc(4);
        crc.writeUInt32BE(crc32(Buffer.concat([typeBuf, data])), 0);
        return Buffer.concat([len, typeBuf, data, crc]);
    };

    const ihdr = Buffer.alloc(13);
    ihdr.writeUInt32BE(width, 0);
    ihdr.writeUInt32BE(height, 4);
    ihdr[8] = 8; // bit depth
    ihdr[9] = 6; // RGBA
    ihdr[10] = 0;
    ihdr[11] = 0;
    ihdr[12] = 0;

    const rawRows = [];
    for (let y = 0; y < height; y += 1) {
        const row = Buffer.alloc(1 + width * 4);
        row[0] = 0;
        for (let x = 0; x < width; x += 1) {
            const border = x < 4 || x >= width - 4 || y < 4 || y >= height - 4;
            const offset = 1 + x * 4;
            row[offset] = border ? 252 : r;
            row[offset + 1] = border ? 209 : g;
            row[offset + 2] = border ? 100 : b;
            row[offset + 3] = 255;
        }
        rawRows.push(row);
    }

    const idat = zlib.deflateSync(Buffer.concat(rawRows));
    const png = Buffer.concat([
        signature,
        chunk('IHDR', ihdr),
        chunk('IDAT', idat),
        chunk('IEND', Buffer.alloc(0)),
    ]);

    fs.mkdirSync(path.dirname(filePath), { recursive: true });
    fs.writeFileSync(filePath, png);
    return filePath;
}

/**
 * Buat file CSV UTF-8 dengan delimiter koma untuk pengujian Import Excel.
 */
export function writeTestCsv(filePath, headers, rows) {
    const escapeCell = (val) => {
        const text = String(val ?? '');
        if (/[",\n\r]/.test(text)) {
            return `"${text.replace(/"/g, '""')}"`;
        }
        return text;
    };
    const lines = [
        headers.map(escapeCell).join(','),
        ...rows.map((r) => r.map(escapeCell).join(',')),
    ];
    fs.mkdirSync(path.dirname(filePath), { recursive: true });
    fs.writeFileSync(filePath, `${lines.join('\r\n')}\r\n`, 'utf8');
    return filePath;
}

/**
 * Buat file teks tidak valid untuk pengujian penolakan upload (negatif).
 */
export function writeInvalidTextFile(filePath, content = 'bukan file gambar atau excel yang valid') {
    fs.mkdirSync(path.dirname(filePath), { recursive: true });
    fs.writeFileSync(filePath, content, 'utf8');
    return filePath;
}

/**
 * Gunakan file logo asli jika tersedia; fallback ke PNG sintetis jika tidak ditemukan.
 */
export function resolveLogoFile(preferredPath, fallbackPath, fallbackRgb = [0, 84, 44]) {
    if (preferredPath && fs.existsSync(preferredPath) && fs.statSync(preferredPath).isFile()) {
        return preferredPath;
    }
    return writeTestPng(fallbackPath, fallbackRgb);
}

/**
 * Konteks pengawasan error global & utility langkah E2E yang mudah ditonton.
 */
export class E2ERunnerContext {
    constructor({ page, context, baseUrl, fixturesDir, downloadsDir, showHud = true, watchPauseMs = 1000 }) {
        this.page = page;
        this.context = context;
        this.baseUrl = baseUrl;
        this.fixturesDir = fixturesDir;
        this.downloadsDir = downloadsDir;
        this.showHud = showHud;
        this.watchPauseMs = watchPauseMs;
        this.passedSteps = [];
        this.currentPhase = '';
        this.currentStep = '';
        this.allowHttp403 = false;
        this.pageErrors = [];
        this.consoleErrors = [];
        this.serverErrors = [];

        this.attachMonitors(page);
    }

    attachMonitors(targetPage) {
        targetPage.on('pageerror', (err) => {
            this.pageErrors.push(`[${targetPage.url()}] ${err.message}`);
        });

        targetPage.on('console', (msg) => {
            if (msg.type() === 'error') {
                const text = msg.text();
                if (this.allowHttp403 && text.includes('403')) {
                    return;
                }
                this.consoleErrors.push(`[${targetPage.url()}] ${text}`);
            }
        });

        targetPage.on('response', (res) => {
            const status = res.status();
            const url = res.url();
            if (status >= 500) {
                this.serverErrors.push(`HTTP ${status} on ${url}`);
            } else if (status === 404 && !url.includes('favicon.ico')) {
                this.serverErrors.push(`HTTP 404 on ${url}`);
            } else if (status === 403 && !this.allowHttp403) {
                this.serverErrors.push(`Unexpected HTTP 403 on ${url}`);
            }
        });
    }

    assertCleanRuntime(label) {
        if (this.serverErrors.length > 0) {
            throw new Error(`Server/HTTP error pada [${label}]:\n - ${this.serverErrors.join('\n - ')}`);
        }
        if (this.pageErrors.length > 0) {
            throw new Error(`JS uncaught error pada [${label}]:\n - ${this.pageErrors.join('\n - ')}`);
        }
        if (this.consoleErrors.length > 0) {
            throw new Error(`Console error pada [${label}]:\n - ${this.consoleErrors.join('\n - ')}`);
        }
    }

    resetMonitors() {
        this.serverErrors = [];
        this.pageErrors = [];
        this.consoleErrors = [];
    }

    async showStatusHud(phase, stepTitle) {
        if (!this.showHud) {
            return;
        }
        try {
            await this.page.evaluate(
                ({ p, s, count }) => {
                    let hud = document.getElementById('rdm-e2e-hud');
                    if (!hud) {
                        hud = document.createElement('div');
                        hud.id = 'rdm-e2e-hud';
                        hud.style.cssText = [
                            'position:fixed',
                            'right:16px',
                            'bottom:16px',
                            'z-index:999999',
                            'max-width:420px',
                            'background:#0f172a',
                            'color:#f8fafc',
                            'border:2px solid #22c55e',
                            'border-radius:10px',
                            'padding:10px 14px',
                            'font-family:system-ui,sans-serif',
                            'font-size:12px',
                            'line-height:1.4',
                            'box-shadow:0 10px 25px rgba(0,0,0,0.3)',
                            'pointer-events:none',
                        ].join(';');
                        document.body.appendChild(hud);
                    }
                    hud.innerHTML = `<div style="color:#4ade80;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.04em">${p} • Lulus: ${count}</div><div style="margin-top:2px;font-weight:600">${s}</div>`;
                },
                { p: phase, s: stepTitle, count: this.passedSteps.length },
            );
        } catch {
            // Abaikan saat navigasi sedang berpindah dokumen
        }
    }

    async phase(name, fn) {
        this.currentPhase = name;
        console.log(`\n\x1b[36m=== ${name} ===\x1b[0m`);
        await fn();
    }

    async step(title, fn) {
        this.currentStep = title;
        this.resetMonitors();
        process.stdout.write(`  [RUN] ${title} ... `);
        await this.showStatusHud(this.currentPhase, title);
        try {
            await fn();
            await this.assertNoBrokenTextOrImages();
            this.assertCleanRuntime(`${this.currentPhase} -> ${title}`);
            this.passedSteps.push(`${this.currentPhase}: ${title}`);
            console.log('\x1b[32mOK\x1b[0m');
            await this.pauseForViewer(0.5);
        } catch (err) {
            console.log('\x1b[31mGAGAL\x1b[0m');
            throw err;
        }
    }

    async goto(routePath) {
        const target = routePath.startsWith('http') ? routePath : `${this.baseUrl}${routePath}`;
        await this.page.goto(target, { waitUntil: 'networkidle' });
        await this.showStatusHud(this.currentPhase, this.currentStep);
        await this.pauseForViewer(0.65);
    }

    async assertNoBrokenTextOrImages(targetPage = this.page) {
        const contentType = await targetPage.evaluate(() => document.contentType || 'text/html');
        if (!contentType.includes('html')) {
            return;
        }
        const check = await targetPage.evaluate(() => {
            const bodyText = document.body?.innerText || '';
            const hasUndefinedRoute = bodyText.includes('The route undefined could not be found');
            const brokenImgs = Array.from(document.querySelectorAll('img'))
                .filter((img) => {
                    const style = window.getComputedStyle(img);
                    const hiddenParent = img.closest('[hidden], dialog:not([open]), [x-cloak], [style*="display: none"]');
                    if (style.display === 'none' || style.visibility === 'hidden' || hiddenParent) {
                        return false;
                    }
                    return !img.complete || img.naturalWidth === 0;
                })
                .map((img) => img.getAttribute('src') || '(no-src)');
            return { hasUndefinedRoute, brokenImgs };
        });

        if (check.hasUndefinedRoute) {
            throw new Error(`Teks "The route undefined could not be found" muncul pada ${targetPage.url()}`);
        }
        if (check.brokenImgs.length > 0) {
            throw new Error(`Gambar gagal dimuat (broken img) pada ${targetPage.url()}: ${check.brokenImgs.join(', ')}`);
        }
    }

    async pauseForViewer(multiplier = 1) {
        if (this.watchPauseMs > 0) {
            await this.page.waitForTimeout(Math.round(this.watchPauseMs * multiplier));
        }
    }

    async assertToast(expectedSubstring) {
        const bodyText = await this.page.locator('body').innerText();
        if (!bodyText.toLowerCase().includes(expectedSubstring.toLowerCase())) {
            throw new Error(
                `Teks/notifikasi yang diharapkan tidak ditemukan: "${expectedSubstring}" di ${this.page.url()}`,
            );
        }
        await this.pauseForViewer(1);
    }

    async assertValidationError(expectedSubstring = '') {
        const errToast = this.page.locator('[data-rdm-toast-item][data-toast-variant="error"], .text-error').first();
        await errToast.waitFor({ state: 'visible' });
        if (expectedSubstring) {
            const text = await this.page.locator('body').innerText();
            if (!text.toLowerCase().includes(expectedSubstring.toLowerCase())) {
                throw new Error(`Pesan validasi "${expectedSubstring}" tidak muncul di ${this.page.url()}`);
            }
        }
        await this.pauseForViewer(1);
    }

    async assertUrlIncludes(fragment) {
        const current = this.page.url();
        if (!current.includes(fragment)) {
            throw new Error(`URL saat ini "${current}" tidak mengandung "${fragment}"`);
        }
    }

    async confirmDialogAccept(triggerFn) {
        await triggerFn();
        const dialog = this.page.locator('#rdm-confirm-dialog');
        await dialog.waitFor({ state: 'visible' });
        await this.pauseForViewer(1);
        await this.page.locator('#rdm-confirm-dialog [data-confirm-accept]').click();
        await this.page.waitForLoadState('networkidle');
    }

    async confirmDialogCancel(triggerFn) {
        await triggerFn();
        const dialog = this.page.locator('#rdm-confirm-dialog');
        await dialog.waitFor({ state: 'visible' });
        await this.pauseForViewer(1);
        await this.page.locator('#rdm-confirm-dialog [data-confirm-cancel]').click();
        await dialog.waitFor({ state: 'hidden' });
    }

    async openDropdownAndClick(dropdownId, itemText) {
        const trigger = this.page.locator(`button[popovertarget="${dropdownId}"]`);
        const menu = this.page.locator(`#${dropdownId}`);
        const isOpen = await menu.evaluate((el) => el.matches(':popover-open')).catch(() => false);
        if (!isOpen) {
            await trigger.click();
        }
        const item = menu.getByText(itemText, { exact: true });
        await item.waitFor({ state: 'visible' });
        await this.pauseForViewer(0.45);
        await item.click();
    }

    async downloadAndVerify(triggerFn, expectedExt) {
        const [download] = await Promise.all([
            this.page.waitForEvent('download'),
            triggerFn(),
        ]);
        const suggested = download.suggestedFilename();
        if (expectedExt && !suggested.toLowerCase().endsWith(expectedExt.toLowerCase())) {
            throw new Error(`Ekstensi unduhan tidak sesuai: dapat "${suggested}", harap "${expectedExt}"`);
        }
        const savePath = path.join(this.downloadsDir, `${Date.now()}-${suggested}`);
        await download.saveAs(savePath);
        const stat = fs.statSync(savePath);
        if (stat.size <= 0) {
            throw new Error(`File unduhan "${suggested}" kosong (0 bytes).`);
        }
        return { filename: suggested, path: savePath, size: stat.size };
    }

    async openPrintTabAndVerify(triggerFn, expectedTexts = []) {
        const [popup] = await Promise.all([
            this.context.waitForEvent('page'),
            triggerFn(),
        ]);
        this.attachMonitors(popup);
        await popup.waitForLoadState('networkidle');
        await this.assertNoBrokenTextOrImages(popup);
        const text = await popup.locator('body').innerText();
        const lowerText = text.toLowerCase();
        for (const snippet of expectedTexts) {
            if (!lowerText.includes(snippet.toLowerCase())) {
                throw new Error(`Halaman cetak (${popup.url()}) tidak mengandung "${snippet}"`);
            }
        }
        await popup.waitForTimeout(this.watchPauseMs > 0 ? Math.max(2000, Math.round(this.watchPauseMs * 2)) : 150);
        await popup.close();
    }

    async expectForbidden(routePath, label = '') {
        this.allowHttp403 = true;
        try {
            const response = await this.page.goto(`${this.baseUrl}${routePath}`, { waitUntil: 'domcontentloaded' });
            if (!response || response.status() !== 403) {
                throw new Error(`Harusnya 403 Forbidden saat mengakses ${routePath}, namun mendapat ${response?.status()}`);
            }
            if (this.showHud) {
                await this.page
                    .evaluate(
                        ({ p, lbl }) => {
                            const div = document.createElement('div');
                            div.style.cssText =
                                'position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:999999;background:#0369a1;color:#fff;padding:10px 18px;border-radius:8px;font-family:system-ui,sans-serif;font-size:13px;font-weight:700;box-shadow:0 8px 20px rgba(0,0,0,0.25);';
                            div.textContent = `TES KEAMANAN (WAJIB 403): Akses ${p}${lbl ? ` oleh ${lbl}` : ''} berhasil diblokir`;
                            document.body.appendChild(div);
                        },
                        { p: routePath, lbl: label },
                    )
                    .catch(() => {});
                await this.pauseForViewer(1.5);
            }
        } finally {
            this.allowHttp403 = false;
        }
    }

    async logout() {
        const summary = this.page.locator('header details.dropdown > summary');
        if (!(await summary.count())) {
            await this.goto('/beranda');
        }
        await summary.click();
        await this.page.locator('header details.dropdown button:has-text("Keluar")').click();
        await this.page.waitForLoadState('networkidle');
    }

    async login(identifier, password) {
        await this.goto('/masuk');
        await this.page.locator('input[name="login"]').fill(identifier);
        await this.page.locator('input[name="password"]').fill(password);
        await Promise.all([
            this.page.waitForNavigation({ waitUntil: 'networkidle' }),
            this.page.locator('button[type="submit"]:has-text("Masuk")').click(),
        ]);
    }
}
