import { execFileSync, spawn } from 'node:child_process';
import fs from 'node:fs';
import http from 'node:http';
import path from 'node:path';
import readline from 'node:readline/promises';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright-core';
import { E2ERunnerContext } from './lib/helpers.mjs';
import { runPhase01SetupAndAuth } from './phases/01-setup-and-auth.mjs';
import { runPhase02AcademicAndUsers } from './phases/02-academic-and-users.mjs';
import { runPhase03StudentsAndSettings } from './phases/03-students-and-settings.mjs';
import { runPhase04GradingAndHomeroom } from './phases/04-grading-and-homeroom.mjs';
import { runPhase05ReportsBackupArchive } from './phases/05-reports-backup-archive.mjs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const repoRoot = path.resolve(__dirname, '../..');
const DEFAULT_REAL_LOGO_PATH = 'D:\\Logo PPI 23.png';

function stripQuotes(val) {
    const text = String(val ?? '').trim();
    if ((text.startsWith('"') && text.endsWith('"')) || (text.startsWith("'") && text.endsWith("'"))) {
        return text.slice(1, -1);
    }
    return text;
}

function parseArgs(argv) {
    const opts = {
        headless: false,
        slowMo: 260,
        fast: false,
        santai: false,
        port: 8015,
        db: null,
        resetMainDb: false,
        yes: false,
        keepFiles: false,
        browser: 'auto',
        only: null,
        noHud: false,
        logo: null,
        logoLembaga: null,
        logoKiri: null,
        logoKanan: null,
    };

    for (const arg of argv) {
        if (arg === '--headless') opts.headless = true;
        else if (arg === '--fast') {
            opts.fast = true;
            opts.slowMo = 20;
        } else if (arg === '--santai') {
            opts.santai = true;
            opts.slowMo = 420;
        }
        else if (arg === '--reset-main-db') opts.resetMainDb = true;
        else if (arg === '--yes' || arg === '-y') opts.yes = true;
        else if (arg === '--keep-files') opts.keepFiles = true;
        else if (arg === '--no-hud') opts.noHud = true;
        else if (arg.startsWith('--slow=')) opts.slowMo = Math.max(0, Number(arg.slice(7)) || 0);
        else if (arg.startsWith('--port=')) opts.port = Number(arg.slice(7)) || 8015;
        else if (arg.startsWith('--db=')) opts.db = stripQuotes(arg.slice(5));
        else if (arg.startsWith('--browser=')) opts.browser = stripQuotes(arg.slice(10));
        else if (arg.startsWith('--logo=')) opts.logo = stripQuotes(arg.slice(7));
        else if (arg.startsWith('--logo-lembaga=')) opts.logoLembaga = stripQuotes(arg.slice(15));
        else if (arg.startsWith('--logo-kiri=')) opts.logoKiri = stripQuotes(arg.slice(12));
        else if (arg.startsWith('--logo-kanan=')) opts.logoKanan = stripQuotes(arg.slice(13));
        else if (arg.startsWith('--only=')) {
            opts.only = arg
                .slice(7)
                .split(',')
                .map((n) => Number(n.trim()))
                .filter(Boolean);
        }
    }

    if (opts.headless && !argv.some((a) => a.startsWith('--slow='))) {
        opts.slowMo = 0;
    }
    return opts;
}

function resolveLogoSources(opts) {
    const defaultCandidate = fs.existsSync(DEFAULT_REAL_LOGO_PATH) ? DEFAULT_REAL_LOGO_PATH : null;
    const explicitPaths = [
        ['--logo', opts.logo],
        ['--logo-lembaga', opts.logoLembaga],
        ['--logo-kiri', opts.logoKiri],
        ['--logo-kanan', opts.logoKanan],
    ];
    for (const [flag, filePath] of explicitPaths) {
        if (filePath && (!fs.existsSync(filePath) || !fs.statSync(filePath).isFile())) {
            throw new Error(`File logo untuk ${flag} tidak ditemukan: ${filePath}`);
        }
    }

    const baseLogo = opts.logo || defaultCandidate;
    return {
        setup: opts.logoLembaga || baseLogo,
        school: opts.logoLembaga || baseLogo,
        printLeft: opts.logoKiri || baseLogo,
        printRight: opts.logoKanan || baseLogo,
    };
}

function readEnvFile() {
    const envPath = path.join(repoRoot, '.env');
    if (!fs.existsSync(envPath)) {
        throw new Error('File .env tidak ditemukan di root proyek.');
    }
    const env = {};
    for (const rawLine of fs.readFileSync(envPath, 'utf8').split(/\r?\n/)) {
        const line = rawLine.trim();
        if (!line || line.startsWith('#') || !line.includes('=')) continue;
        const eqIdx = line.indexOf('=');
        const key = line.slice(0, eqIdx).trim();
        let val = line.slice(eqIdx + 1).trim();
        if ((val.startsWith('"') && val.endsWith('"')) || (val.startsWith("'") && val.endsWith("'"))) {
            val = val.slice(1, -1);
        }
        env[key] = val;
    }
    return env;
}

function ensureDatabaseExists({ host, port, username, password, database }) {
    if (!/^[a-zA-Z0-9_]+$/.test(database)) {
        throw new Error(`Nama database tidak valid: ${database}`);
    }
    const phpCode = `
        $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', getenv('RDM_DB_HOST'), getenv('RDM_DB_PORT'));
        $pdo = new PDO($dsn, getenv('RDM_DB_USER'), getenv('RDM_DB_PASS'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS \`' . getenv('RDM_DB_NAME') . '\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    `;
    execFileSync('php', ['-r', phpCode], {
        cwd: repoRoot,
        env: {
            ...process.env,
            RDM_DB_HOST: host,
            RDM_DB_PORT: String(port),
            RDM_DB_USER: username,
            RDM_DB_PASS: password,
            RDM_DB_NAME: database,
        },
        stdio: 'inherit',
    });
}

function snapshotFiles(dirs) {
    const files = new Set();
    for (const dir of dirs) {
        if (!fs.existsSync(dir)) continue;
        for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
            if (entry.isFile()) {
                files.add(path.join(dir, entry.name));
            }
        }
    }
    return files;
}

function cleanupNewFiles(dirs, initialSnapshot) {
    for (const dir of dirs) {
        if (!fs.existsSync(dir)) continue;
        for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
            if (!entry.isFile()) continue;
            const fullPath = path.join(dir, entry.name);
            if (!initialSnapshot.has(fullPath)) {
                fs.rmSync(fullPath, { force: true });
            }
        }
    }
}

function waitForHttpReady(url, timeoutMs = 15000) {
    const started = Date.now();
    return new Promise((resolve, reject) => {
        const probe = () => {
            const req = http.get(url, (res) => {
                res.resume();
                resolve();
            });
            req.on('error', () => {
                if (Date.now() - started > timeoutMs) {
                    reject(new Error(`Server Laravel tidak merespons di ${url} dalam ${timeoutMs}ms.`));
                    return;
                }
                setTimeout(probe, 250);
            });
        };
        probe();
    });
}

async function launchBrowser(opts) {
    const commonArgs = {
        headless: opts.headless,
        slowMo: opts.slowMo,
        args: opts.headless ? [] : ['--window-size=1366,850'],
    };

    const attempts =
        opts.browser === 'auto'
            ? [
                  { ...commonArgs, channel: 'chrome' },
                  { ...commonArgs, channel: 'msedge' },
                  commonArgs,
              ]
            : opts.browser === 'chromium'
              ? [commonArgs]
              : [{ ...commonArgs, channel: opts.browser }];

    let lastErr;
    for (const launchOpts of attempts) {
        try {
            return await chromium.launch(launchOpts);
        } catch (err) {
            lastErr = err;
        }
    }
    throw new Error(`Gagal membuka browser Playwright (${opts.browser}): ${lastErr?.message}`);
}

function createInitialState() {
    const currentYear = 2026;
    return {
        school: {
            name: 'MTs Persis 23 Al-Azhar E2E',
            address: 'Jl. Pendidikan Islam No. 23, Kab. Bandung Barat',
            npsn: '20299901',
            nsm: '121232049901',
            mudir: 'KH. Ahmad Fauzi, M.Pd',
            mudirNip: '197501012005011002',
        },
        proktor: {
            name: 'Proktor Utama E2E',
            email: 'proktor.e2e@madrasah.test',
            nuptk: '9900112233445566',
            password: 'Proktor#2026',
        },
        defaultPassword: 'Madrasah#2026',
        periods: {
            initialYear: `${currentYear}/${currentYear + 1}`,
            nextYear: `${currentYear + 1}/${currentYear + 2}`,
        },
        teachers: {
            zaki: {
                name: 'Ustadz Zaki Mapel',
                email: 'zaki@madrasah.test',
                nuptk: '9000000101',
                nik: '3204000000000101',
                password: 'ZakiReset#2026',
            },
            rasyid: {
                name: 'Ustadz Rasyid AdminGuru',
                email: 'rasyid@madrasah.test',
                nuptk: '9000000102',
                nik: '3204000000000102',
                password: 'Rasyid#2026',
            },
            fikri: {
                name: 'Ustadz Fikri GuruProktor',
                email: 'fikri.proktor@madrasah.test',
                nuptk: '9000000105',
                nik: '3204000000000105',
                password: 'Fikri#2026',
            },
            ekskulOnly: {
                name: 'Ustadz Iqbal Ekskul',
                email: 'iqbal.ekskul@madrasah.test',
                nuptk: '9000000103',
                nik: '3204000000000103',
                password: 'Iqbal#2026',
            },
            mudir: {
                name: 'KH. Mudir Pimpinan',
                email: 'mudir@madrasah.test',
                nuptk: '9000000104',
                nik: '3204000000000104',
                password: 'Mudir#2026',
            },
        },
        students: {
            ahmad: { nis: '260001', nisn: '0099000001', name: 'Ahmad Santri Satu', gender: 'L' },
            bilal: { nis: '260002', nisn: '0099000002', name: 'Bilal Santri Dua', gender: 'L' },
            citra: { nis: '260003', nisn: '0099000003', name: 'Citra Santri Tiga', gender: 'P' },
        },
        files: {},
    };
}

async function main() {
    const opts = parseArgs(process.argv.slice(2));
    const logoSources = resolveLogoSources(opts);
    const dotenv = readEnvFile();
    const targetDb = opts.resetMainDb ? dotenv.DB_DATABASE || 'rdm_pesantren' : opts.db || 'rdm_pesantren_e2e';
    const baseUrl = `http://127.0.0.1:${opts.port}`;

    if (opts.resetMainDb && !opts.yes) {
        const rl = readline.createInterface({ input: process.stdin, output: process.stdout });
        const answer = await rl.question(
            `\n[PERINGATAN] Mode --reset-main-db akan MENGOSONGKAN database "${targetDb}" dari 0!\nKetik KOSONGKAN untuk melanjutkan: `,
        );
        rl.close();
        if (answer.trim() !== 'KOSONGKAN') {
            console.log('Dibatalkan. Data lokal tetap aman.');
            process.exit(0);
        }
    }

    const trackedDirs = [
        path.join(repoRoot, 'storage/app/public/app-logos'),
        path.join(repoRoot, 'storage/app/public/print-logos'),
        path.join(repoRoot, 'storage/app/backups'),
    ];
    const initialStorageSnapshot = snapshotFiles(trackedDirs);
    const tmpDir = path.join(repoRoot, 'storage/app/e2e-tmp');
    const fixturesDir = path.join(tmpDir, 'fixtures');
    const downloadsDir = path.join(tmpDir, 'downloads');
    fs.mkdirSync(fixturesDir, { recursive: true });
    fs.mkdirSync(downloadsDir, { recursive: true });

    const serverEnv = {
        ...process.env,
        APP_URL: baseUrl,
        DB_CONNECTION: dotenv.DB_CONNECTION || 'mariadb',
        DB_HOST: dotenv.DB_HOST || '127.0.0.1',
        DB_PORT: dotenv.DB_PORT || '3306',
        DB_DATABASE: targetDb,
        DB_USERNAME: dotenv.DB_USERNAME || 'root',
        DB_PASSWORD: dotenv.DB_PASSWORD || '',
        MAIL_MAILER: 'log',
        CACHE_STORE: 'database',
        SESSION_DRIVER: 'database',
    };

    console.log(`\n\x1b[35m============================================================\x1b[0m`);
    console.log(` RDM Pesantren — Full End-to-End Playwright Suite (0 -> 100%)`);
    console.log(` Target DB  : ${targetDb}`);
    console.log(` URL Uji    : ${baseUrl}`);
    console.log(` Tampilan   : ${opts.headless ? 'Headless' : `Tonton Langsung (slowMo=${opts.slowMo}ms)`}`);
    console.log(` Logo Uji   : ${logoSources.school || 'PNG sintetis (fallback)'}`);
    console.log(`\x1b[35m============================================================\x1b[0m`);

    ensureDatabaseExists({
        host: serverEnv.DB_HOST,
        port: serverEnv.DB_PORT,
        username: serverEnv.DB_USERNAME,
        password: serverEnv.DB_PASSWORD,
        database: targetDb,
    });

    console.log('\n[PREP] Mengosongkan database dari 0 (migrate:fresh --force)...');
    execFileSync('php', ['artisan', 'config:clear'], { cwd: repoRoot, env: serverEnv, stdio: 'inherit' });
    execFileSync('php', ['artisan', 'view:clear'], { cwd: repoRoot, env: serverEnv, stdio: 'inherit' });
    execFileSync('php', ['artisan', 'migrate:fresh', '--force'], { cwd: repoRoot, env: serverEnv, stdio: 'inherit' });

    const serveProc = spawn('php', ['artisan', 'serve', '--host=127.0.0.1', `--port=${opts.port}`, '--no-reload'], {
        cwd: repoRoot,
        env: serverEnv,
        stdio: ['ignore', 'pipe', 'pipe'],
    });

    let serverLog = '';
    serveProc.stdout.on('data', (d) => {
        serverLog += d.toString();
    });
    serveProc.stderr.on('data', (d) => {
        serverLog += d.toString();
    });

    const stopServer = () => {
        if (!serveProc.killed && serveProc.pid) {
            if (process.platform === 'win32') {
                try {
                    execFileSync('taskkill', ['/F', '/T', '/PID', String(serveProc.pid)], { stdio: 'ignore' });
                } catch {}
            } else {
                serveProc.kill('SIGTERM');
            }
        }
    };
    process.on('SIGINT', () => {
        stopServer();
        process.exit(130);
    });

    let browser;
    let e2e;
    try {
        await waitForHttpReady(baseUrl);
        browser = await launchBrowser(opts);
        const context = await browser.newContext({
            viewport: { width: 1366, height: 850 },
            acceptDownloads: true,
        });
        const page = await context.newPage();
        page.setDefaultTimeout(12000);

        e2e = new E2ERunnerContext({
            page,
            context,
            baseUrl,
            fixturesDir,
            downloadsDir,
            showHud: !opts.noHud,
            watchPauseMs: opts.headless || opts.fast ? 0 : opts.santai ? 900 : 550,
        });

        const state = createInitialState();
        state.logoSources = logoSources;
        const phases = [
            { num: 1, fn: () => runPhase01SetupAndAuth(e2e, state) },
            { num: 2, fn: () => runPhase02AcademicAndUsers(e2e, state) },
            { num: 3, fn: () => runPhase03StudentsAndSettings(e2e, state) },
            { num: 4, fn: () => runPhase04GradingAndHomeroom(e2e, state) },
            { num: 5, fn: () => runPhase05ReportsBackupArchive(e2e, state) },
        ];

        for (const phase of phases) {
            if (opts.only && !opts.only.includes(phase.num)) {
                continue;
            }
            await phase.fn();
        }

        console.log(`\n\x1b[32m============================================================\x1b[0m`);
        console.log(`\x1b[32m SEMUA ${e2e.passedSteps.length} SKENARIO E2E LULUS 100% TANPA ERROR!\x1b[0m`);
        console.log(`\x1b[32m============================================================\x1b[0m\n`);
    } catch (err) {
        console.error(`\n\x1b[31m[E2E GAGAL] ${err.message}\x1b[0m`);
        if (e2e?.page) {
            const shotPath = path.join(tmpDir, 'failure.png');
            try {
                await e2e.page.screenshot({ path: shotPath, fullPage: true });
                console.error(`Screenshot kegagalan disimpan di: ${shotPath}`);
            } catch {}
        }
        if (serverLog.trim()) {
            console.error('\n--- Log Terakhir Server Laravel ---\n' + serverLog.slice(-1200));
        }
        process.exitCode = 1;
    } finally {
        if (browser) {
            await browser.close().catch(() => {});
        }
        stopServer();
        if (!opts.resetMainDb && !opts.keepFiles) {
            cleanupNewFiles(trackedDirs, initialStorageSnapshot);
        }
        if (!opts.keepFiles && process.exitCode !== 1) {
            fs.rmSync(tmpDir, { recursive: true, force: true });
        }
    }
}

main();
