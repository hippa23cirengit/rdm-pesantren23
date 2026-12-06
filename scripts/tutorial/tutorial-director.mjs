/**
 * Motor pengarah video tutorial interaktif:
 * - Memasang kursor visual, sorot elemen aktif, efek klik, dan bar subtitle di atas halaman.
 * - Menyinkronkan setiap langkah Playwright dengan durasi audio TTS edge-tts secara presisi.
 */
export const OVERLAY_INIT_SCRIPT = `
(() => {
    const ensureUi = () => {
        if (!document.body) return null;

        let style = document.getElementById('rdm-tut-style');
        if (!style) {
            style = document.createElement('style');
            style.id = 'rdm-tut-style';
            style.textContent = \`
                #rdm-tut-spotlight {
                    position: fixed;
                    z-index: 2147483640;
                    pointer-events: none;
                    border: 3px solid #16a34a;
                    border-radius: 10px;
                    box-shadow: 0 0 0 6px rgba(22, 163, 74, 0.22), 0 8px 24px rgba(0, 0, 0, 0.16);
                    transition: all 240ms cubic-bezier(0.22, 1, 0.36, 1);
                    opacity: 0;
                }
                #rdm-tut-cursor {
                    position: fixed;
                    left: 640px;
                    top: 360px;
                    width: 24px;
                    height: 24px;
                    z-index: 2147483645;
                    pointer-events: none;
                    transform: translate(-4px, -3px);
                    transition: left 280ms cubic-bezier(0.22, 1, 0.36, 1), top 280ms cubic-bezier(0.22, 1, 0.36, 1), transform 140ms ease;
                    filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.35));
                }
                #rdm-tut-cursor.clicking {
                    transform: translate(-4px, -3px) scale(0.84);
                }
                #rdm-tut-ripple {
                    position: fixed;
                    width: 34px;
                    height: 34px;
                    border-radius: 9999px;
                    border: 3px solid #16a34a;
                    background: rgba(22, 163, 74, 0.2);
                    z-index: 2147483644;
                    pointer-events: none;
                    transform: translate(-50%, -50%) scale(0.3);
                    opacity: 0;
                }
                #rdm-tut-ripple.animate {
                    animation: rdmTutRipple 460ms ease-out forwards;
                }
                @keyframes rdmTutRipple {
                    0% { opacity: 0.95; transform: translate(-50%, -50%) scale(0.35); }
                    100% { opacity: 0; transform: translate(-50%, -50%) scale(1.6); }
                }
                #rdm-tut-caption-wrap {
                    position: fixed;
                    left: 50%;
                    bottom: 18px;
                    transform: translateX(-50%);
                    z-index: 2147483646;
                    width: min(920px, calc(100vw - 48px));
                    pointer-events: none;
                    font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
                    opacity: 0;
                    transition: opacity 180ms ease;
                }
                #rdm-tut-caption-box {
                    background: rgba(15, 23, 42, 0.92);
                    color: #f8fafc;
                    border: 1px solid rgba(74, 222, 128, 0.45);
                    border-radius: 14px;
                    padding: 11px 18px;
                    box-shadow: 0 14px 32px rgba(2, 6, 23, 0.42);
                    backdrop-filter: blur(8px);
                }
                #rdm-tut-chapter {
                    display: inline-block;
                    font-size: 11px;
                    font-weight: 700;
                    letter-spacing: 0.06em;
                    text-transform: uppercase;
                    color: #4ade80;
                    margin-bottom: 3px;
                }
                #rdm-tut-text {
                    font-size: 15px;
                    font-weight: 500;
                    line-height: 1.42;
                    color: #f8fafc;
                }
            \`;
            document.head.appendChild(style);
        }

        if (!document.getElementById('rdm-tut-spotlight')) {
            const spot = document.createElement('div');
            spot.id = 'rdm-tut-spotlight';
            document.body.appendChild(spot);
        }

        if (!document.getElementById('rdm-tut-cursor')) {
            const cur = document.createElement('div');
            cur.id = 'rdm-tut-cursor';
            cur.innerHTML = '<svg viewBox="0 0 24 24" width="24" height="24" fill="none"><path d="M5 3L19 12L12 13.8L9 20.5L5 3Z" fill="#16a34a" stroke="#ffffff" stroke-width="1.8" stroke-linejoin="round"/></svg>';
            document.body.appendChild(cur);
        }

        if (!document.getElementById('rdm-tut-ripple')) {
            const rip = document.createElement('div');
            rip.id = 'rdm-tut-ripple';
            document.body.appendChild(rip);
        }

        if (!document.getElementById('rdm-tut-caption-wrap')) {
            const wrap = document.createElement('div');
            wrap.id = 'rdm-tut-caption-wrap';
            wrap.innerHTML = '<div id="rdm-tut-caption-box"><div id="rdm-tut-chapter"></div><div id="rdm-tut-text"></div></div>';
            document.body.appendChild(wrap);
        }

        return true;
    };

    window.__rdmDirector = {
        setCaption(chapter, text) {
            if (!ensureUi()) return;
            const wrap = document.getElementById('rdm-tut-caption-wrap');
            const ch = document.getElementById('rdm-tut-chapter');
            const tx = document.getElementById('rdm-tut-text');
            if (ch) ch.textContent = chapter || '';
            if (tx) tx.textContent = text || '';
            if (wrap) wrap.style.opacity = text ? '1' : '0';
        },
        highlightRect(rect) {
            if (!ensureUi()) return;
            const spot = document.getElementById('rdm-tut-spotlight');
            const cur = document.getElementById('rdm-tut-cursor');
            if (!rect) {
                if (spot) spot.style.opacity = '0';
                return;
            }
            if (spot) {
                spot.style.left = (rect.left - 4) + 'px';
                spot.style.top = (rect.top - 4) + 'px';
                spot.style.width = (rect.width + 8) + 'px';
                spot.style.height = (rect.height + 8) + 'px';
                spot.style.opacity = '1';
            }
            if (cur) {
                cur.style.left = Math.round(rect.left + rect.width * 0.5) + 'px';
                cur.style.top = Math.round(rect.top + rect.height * 0.5) + 'px';
            }
        },
        pulseClick(x, y) {
            if (!ensureUi()) return;
            const cur = document.getElementById('rdm-tut-cursor');
            const rip = document.getElementById('rdm-tut-ripple');
            if (cur) {
                cur.style.left = Math.round(x) + 'px';
                cur.style.top = Math.round(y) + 'px';
                cur.classList.add('clicking');
                setTimeout(() => cur.classList.remove('clicking'), 180);
            }
            if (rip) {
                rip.style.left = Math.round(x) + 'px';
                rip.style.top = Math.round(y) + 'px';
                rip.classList.remove('animate');
                void rip.offsetWidth;
                rip.classList.add('animate');
            }
        },
    };

    if (document.readyState !== 'loading') {
        ensureUi();
        if (window.__rdmSavedCaption) {
            window.__rdmDirector.setCaption(window.__rdmSavedCaption.chapter, window.__rdmSavedCaption.text);
        }
    } else {
        document.addEventListener('DOMContentLoaded', () => {
            ensureUi();
            if (window.__rdmSavedCaption) {
                window.__rdmDirector.setCaption(window.__rdmSavedCaption.chapter, window.__rdmSavedCaption.text);
            }
        });
    }
})();
`;

export class TutorialDirector {
    constructor({ page, baseUrl, audioMap, recordStartMs }) {
        this.page = page;
        this.baseUrl = baseUrl;
        this.audioMap = audioMap;
        this.recordStartMs = recordStartMs;
        this.chapter = 'Panduan RDM';
        this.timeline = [];
        this.lastEndMs = 0;

        this.page.on('load', async () => {
            await this.reapplyOverlay().catch(() => {});
        });
    }

    setChapter(title) {
        this.chapter = title;
    }

    async reapplyOverlay(text = this.currentCaption || '') {
        await this.page
            .evaluate(
                ({ ch, tx }) => {
                    window.__rdmSavedCaption = { chapter: ch, text: tx };
                    window.__rdmDirector?.setCaption(ch, tx);
                },
                { ch: this.chapter, tx: text },
            )
            .catch(() => {});
    }

    async clearSpotlight() {
        await this.page.evaluate(() => window.__rdmDirector?.highlightRect(null)).catch(() => {});
    }

    async focusTarget(locator) {
        if (!locator) {
            await this.clearSpotlight();
            return null;
        }
        try {
            await locator.scrollIntoViewIfNeeded();
            await this.page.waitForTimeout(160);
            const box = await locator.boundingBox();
            if (box) {
                await this.page.evaluate(
                    (b) => window.__rdmDirector?.highlightRect({ left: b.x, top: b.y, width: b.width, height: b.height }),
                    box,
                );
                await this.page.waitForTimeout(220);
                return box;
            }
        } catch {}
        return null;
    }

    async clickVisual(locator) {
        const box = await this.focusTarget(locator);
        if (box) {
            await this.page
                .evaluate(({ x, y }) => window.__rdmDirector?.pulseClick(x, y), {
                    x: box.x + box.width / 2,
                    y: box.y + box.height / 2,
                })
                .catch(() => {});
            await this.page.waitForTimeout(180);
        }
        await locator.click();
    }

    async clickAndWaitNav(locator) {
        const box = await this.focusTarget(locator);
        if (box) {
            await this.page
                .evaluate(({ x, y }) => window.__rdmDirector?.pulseClick(x, y), {
                    x: box.x + box.width / 2,
                    y: box.y + box.height / 2,
                })
                .catch(() => {});
            await this.page.waitForTimeout(180);
        }
        await Promise.all([
            this.page.waitForNavigation({ waitUntil: 'networkidle' }),
            locator.click(),
        ]);
        await this.reapplyOverlay();
    }

    async typeVisual(locator, text, minDurationMs = 0) {
        await this.focusTarget(locator);
        const value = String(text);
        const charDelay = Math.max(25, Math.min(65, Math.floor(Math.max(0, minDurationMs - 700) / Math.max(1, value.length))));
        await locator.fill('');
        await locator.pressSequentially(value, { delay: charDelay });
    }

    async selectVisual(locator, valueOrOption) {
        const box = await this.focusTarget(locator);
        if (box) {
            await this.page
                .evaluate(({ x, y }) => window.__rdmDirector?.pulseClick(x, y), {
                    x: box.x + box.width / 2,
                    y: box.y + box.height / 2,
                })
                .catch(() => {});
        }
        await locator.selectOption(valueOrOption);
    }

    async narrate(segId, actionFn = null, locator = null) {
        const clip = this.audioMap[segId];
        if (!clip) {
            throw new Error(`Audio TTS untuk segmen "${segId}" tidak ditemukan.`);
        }
        process.stdout.write(`  [REC] ${segId} (${clip.durationMs}ms) ... `);

        if (locator) {
            await this.focusTarget(locator);
        } else {
            await this.clearSpotlight();
        }

        this.currentCaption = clip.text;
        await this.reapplyOverlay(clip.text);

        const nowMs = Date.now() - this.recordStartMs;
        const startMs = Math.max(nowMs, this.lastEndMs + 120);
        this.timeline.push({
            id: segId,
            audioPath: clip.path,
            startMs,
            durationMs: clip.durationMs,
        });
        this.lastEndMs = startMs + clip.durationMs;

        const startedAt = Date.now();
        if (actionFn) {
            await actionFn(clip.durationMs);
        }
        await this.reapplyOverlay(clip.text);

        const elapsed = Date.now() - startedAt;
        const waitRemaining = clip.durationMs + 280 - elapsed;
        if (waitRemaining > 0) {
            await this.page.waitForTimeout(waitRemaining);
        }
        console.log('OK');
    }

    async goto(routePath) {
        const url = routePath.startsWith('http') ? routePath : `${this.baseUrl}${routePath}`;
        await this.page.goto(url, { waitUntil: 'networkidle' });
        await this.reapplyOverlay();
    }

    async login(identifier, password) {
        await this.goto('/masuk');
        await this.page.locator('input[name="login"]').fill(identifier);
        await this.page.locator('input[name="password"]').fill(password);
        await Promise.all([
            this.page.waitForNavigation({ waitUntil: 'networkidle' }),
            this.page.locator('button[type="submit"]:has-text("Masuk")').click(),
        ]);
        await this.reapplyOverlay();
    }

    async logout() {
        const summary = this.page.locator('header details.dropdown > summary');
        if (!(await summary.count())) {
            await this.goto('/beranda');
        }
        await summary.click();
        await Promise.all([
            this.page.waitForNavigation({ waitUntil: 'networkidle' }),
            this.page.locator('header details.dropdown button:has-text("Keluar")').click(),
        ]);
        await this.reapplyOverlay();
    }
}
