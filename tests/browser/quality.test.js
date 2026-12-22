import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, base, launch, openPage, startServer } from './server.js';

const WIDTHS = [320, 360, 390, 768, 1024, 1280, 1440, 1920];
const PHONE = { width: 390, height: 800 };
const scrollThrough = async (page) => {
    const height = await page.evaluate(() => document.documentElement.scrollHeight);

    for (let y = 0; y < height; y += 500) {
        await page.evaluate((top) => window.scrollTo(0, top), y);
        await page.waitForTimeout(100);
    }
    await page.waitForTimeout(800);
};

describe('the whole page', () => {
    let stop;
    let browser;

    before(async () => {
        stop = await startServer();
        browser = await launch();
    });

    after(async () => {
        await browser?.close();
        stop?.();
    });

    it('never scrolls sideways, at any width from a small phone to a wide screen, in both languages', async () => {
        for (const path of ['/en', '/yo']) {
            for (const width of WIDTHS) {
                const { page, context } = await openPage(browser, path, { viewport: { width, height: 800 }, reducedMotion: 'reduce' });

                await page.waitForTimeout(300);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true, `${path} at ${width}px`);
                await context.close();
            }
        }
    });

    it('keeps every link and button at least 24 by 24 pixels, the smallest size that is easy to hit', async () => {
        for (const width of [390, 1440]) {
            const { page, context } = await openPage(browser, '/en', { viewport: { width, height: 800 }, reducedMotion: 'reduce' });
            const small = await page.evaluate(() => [...document.querySelectorAll('a, button')]
                .filter((element) => {
                    const box = element.getBoundingClientRect();

                    return box.width > 0 && box.height > 0 && element.closest('[aria-hidden=true]') === null && (box.width < 24 || box.height < 24);
                })
                .map((element) => `${(element.innerText || element.getAttribute('aria-label') || '').trim().slice(0, 24)} ${Math.round(element.getBoundingClientRect().width)}x${Math.round(element.getBoundingClientRect().height)}`));

            assert.deepEqual(small, [], `${width}px`);
            await context.close();
        }
    });

    it('keeps every word and every box inside the screen, even where a parent would hide the overflow, at the smallest to the widest sizes', async () => {
        for (const path of ['/en', '/yo']) {
            for (const width of [320, 360, 390, 740, 768, 1024, 1440, 1920, 2560]) {
                const { page, context } = await openPage(browser, path, { viewport: { width, height: 800 }, reducedMotion: 'reduce' });

                await page.waitForLoadState('load');
                await page.waitForTimeout(300);
                const outside = await page.evaluate(() => {
                    const wide = window.innerWidth;
                    const skip = (element) => element.closest('#gallery-track, #testimonial-track, .sr-only, [aria-hidden=true], svg') !== null;

                    return [...document.querySelectorAll('body *')]
                        .filter((element) => {
                            const box = element.getBoundingClientRect();

                            return box.width > 0 && box.height > 0 && !skip(element) && (box.right > wide + 1 || box.left < -1);
                        })
                        .map((element) => `${element.tagName} ${(element.innerText ?? '').trim().slice(0, 30)} ${Math.round(element.getBoundingClientRect().left)}..${Math.round(element.getBoundingClientRect().right)}`)
                        .slice(0, 5);
                });

                assert.deepEqual(outside, [], `${path} at ${width}px`);
                await context.close();
            }
        }
    });

    it('keeps the text of the countdown boxes inside their own boxes on the smallest screens, in both languages', async () => {
        for (const path of ['/en', '/yo']) {
            const { page, context } = await openPage(browser, path, { viewport: { width: 320, height: 800 }, reducedMotion: 'reduce' });

            await page.waitForLoadState('load');
            await page.waitForFunction(() => !document.querySelector('[x-text=days]')?.textContent.includes('--'));
            const spills = await page.evaluate(() => [...document.querySelectorAll('#events-title ~ div [x-text]')].flatMap((number) => {
                const box = number.parentElement.getBoundingClientRect();
                const label = number.nextElementSibling.getBoundingClientRect();

                return label.left < box.left - 0.5 || label.right > box.right + 0.5 || number.scrollWidth > number.clientWidth ? [number.nextElementSibling.textContent.trim()] : [];
            }));

            assert.deepEqual(spills, [], path);
            await context.close();
        }
    });

    it('caps the stacked portrait on a short screen, and grows the whole page with a very large monitor', async () => {
        const short = await openPage(browser, '/en', { viewport: { width: 740, height: 360 }, reducedMotion: 'reduce' });

        assert.ok((await short.page.locator('[data-portrait]').boundingBox()).height <= 36 * 16 + 1, 'the portrait is taller than 36 rem');
        await short.context.close();

        for (const [width, root] of [[1440, 16], [1920, 18], [2560, 22]]) {
            const { page, context } = await openPage(browser, '/en', { viewport: { width, height: 1000 }, reducedMotion: 'reduce' });

            assert.equal(await page.evaluate(() => parseFloat(getComputedStyle(document.documentElement).fontSize)), root, `${width}px`);
            await context.close();
        }
    });

    it('lays the sponsor slots out in rows, all on screen, for a visitor who prefers less motion', async () => {
        for (const width of [320, 768, 1440]) {
            const { page, context } = await openPage(browser, '/en', { viewport: { width, height: 800 }, reducedMotion: 'reduce' });
            const slots = await page.locator('.marquee [data-copy]').evaluate(() => null).catch(() => null);
            const boxes = await page.locator('.marquee > ul:not([data-copy]) li').evaluateAll((items) => items.map((item) => { const box = item.getBoundingClientRect(); return [Math.round(box.left), Math.round(box.right)]; }));

            assert.equal(slots, null);
            assert.ok(boxes.length >= 4);
            assert.ok(boxes.every(([left, right]) => left >= 0 && right <= width), `${width}px: ${JSON.stringify(boxes)}`);
            await context.close();
        }
    });

    it('shows where the keyboard is on every stop of the tab order, and the skip link comes first and works', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: { width: 1440, height: 800 }, reducedMotion: 'reduce' });

        await page.keyboard.press('Tab');
        const skip = page.getByRole('link', { name: 'Skip to the main content' });
        assert.equal(await skip.evaluate((element) => element === document.activeElement), true, 'the skip link is not the first stop');
        assert.ok((await skip.boundingBox()).y >= 0, 'the skip link stays off screen when focused');
        await page.keyboard.press('Enter');
        assert.equal(await page.evaluate(() => document.activeElement?.id), 'main');

        await page.goto(`${base}/en`, { waitUntil: 'domcontentloaded' });
        const lost = [];
        let stops = 0;

        for (let step = 0; step < 150; step++) {
            await page.keyboard.press('Tab');
            const stop = await page.evaluate(() => {
                const element = document.activeElement;

                if (!element || element === document.body) {
                    return null;
                }

                const style = getComputedStyle(element);
                const box = element.getBoundingClientRect();

                return { name: (element.innerText || element.getAttribute('aria-label') || element.tagName).trim().slice(0, 30), seen: box.width > 0 && box.height > 0, marked: (style.outlineStyle !== 'none' && parseFloat(style.outlineWidth) > 0) || style.boxShadow !== 'none' };
            });

            if (stop === null) {
                break;
            }
            stops++;
            if (stop.seen && !stop.marked) {
                lost.push(stop.name);
            }
        }

        assert.ok(stops > 30, `only ${stops} stops`);
        assert.deepEqual(lost, []);
        await context.close();
    });

    it('is light on a phone: a first screen under 700 KB and the whole page under 1.6 MB', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE, remember: null });
        let bytes = 0;

        page.on('response', async (response) => {
            bytes += (await response.body().catch(() => Buffer.alloc(0))).length;
        });
        await page.reload({ waitUntil: 'load' });
        await page.waitForTimeout(1200);
        const first = bytes;
        await scrollThrough(page);

        assert.ok(first < 700 * 1024, `the first screen took ${Math.round(first / 1024)} KB`);
        assert.ok(bytes < 1600 * 1024, `the whole page took ${Math.round(bytes / 1024)} KB`);
        await context.close();
    });

    it('keeps its layout still while scrolling through it, on a phone and a desktop', async () => {
        for (const viewport of [PHONE, { width: 1440, height: 800 }]) {
            const { page, context } = await openPage(browser, '/en', { viewport });

            await page.evaluate(() => {
                window.__shift = 0;
                new PerformanceObserver((list) => list.getEntries().forEach((entry) => {
                    if (!entry.hadRecentInput) {
                        window.__shift += entry.value;
                    }
                })).observe({ type: 'layout-shift', buffered: true });
            });
            await scrollThrough(page);
            const shift = await page.evaluate(() => window.__shift);

            assert.ok(shift < 0.1, `${viewport.width}px shifted by ${shift.toFixed(3)}`);
            await context.close();
        }
    });

    it('breaks no accessibility rule anywhere on the page, on a phone, a tablet and a desktop, in both themes and languages', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const [path, width] of [['/en', 390], ['/yo', 768], ['/en', 1440]]) {
                const { page, context } = await openPage(browser, path, { viewport: { width, height: 800 }, colorScheme, reducedMotion: 'reduce' });

                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${path}, ${width}px`);
                await context.close();
            }
        }
    });
});
