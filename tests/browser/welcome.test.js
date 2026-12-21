import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const parts = (page) => page.locator('#welcome-title').locator('xpath=ancestor::section').locator('[data-scroll]');
const opacities = (page) => parts(page).evaluateAll((elements) => elements.map((element) => Number(getComputedStyle(element).opacity)));
// The heading floats all the time, so the page scrolls to it itself instead of waiting for it to hold still.
const bringIntoView = (page) => page.locator('#welcome-title').evaluate((element) => element.scrollIntoView({ block: 'center' }));
const sideways = (page) => page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth);

describe('welcome section', () => {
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

    it('waits out of sight, then rises into view, word block by word block, when scrolled to', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });

        await page.waitForTimeout(500);
        assert.deepEqual([...new Set(await opacities(page))], [0], 'it showed before it was reached');

        await bringIntoView(page);
        await page.waitForFunction(() => [...document.querySelectorAll('#welcome [data-scroll]')].every((element) => getComputedStyle(element).opacity === '1'), null, { timeout: 6000 });
        assert.deepEqual([...new Set(await opacities(page))], [1]);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('shows everything at once to a visitor who prefers less motion, and when scripts are off', async () => {
        for (const options of [{ reducedMotion: 'reduce' }, { javaScriptEnabled: false }]) {
            const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, ...options });

            assert.deepEqual([...new Set(await opacities(page))], [1], JSON.stringify(options));
            await context.close();
        }
    });

    it('is worded in Yoruba on the Yoruba page', async () => {
        const { page, context } = await openPage(browser, '/yo', { viewport: DESKTOP, reducedMotion: 'reduce' });

        assert.equal(await page.locator('#welcome-title').textContent(), 'Ọmọbìnrin Yorùbá Tó Lẹ́wà Jùlọ');
        await context.close();
    });

    it('breaks no accessibility rule, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme, reducedMotion: 'reduce' });

                await bringIntoView(page);
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                await context.close();
            }
        }
    });

    it('does not scroll sideways on a phone', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE, reducedMotion: 'reduce' });

        assert.equal(await sideways(page), true);
        await context.close();
    });

    it('offers an arrow under the hero that lands on the welcome, in both languages', async () => {
        for (const [path, label] of [['/en', 'Scroll down to the welcome'], ['/yo', 'Yí sísàlẹ̀ sí àlàyé káàbọ̀']]) {
            const { page, context } = await openPage(browser, path, { viewport: DESKTOP, reducedMotion: 'reduce' });

            await page.getByRole('link', { name: label }).click();
            await page.waitForFunction(() => location.hash === '#welcome');
            assert.ok(Math.abs((await page.locator('#welcome').boundingBox()).y) < 130, `${path}: the welcome is not under the bar`);
            await context.close();
        }
    });
});
