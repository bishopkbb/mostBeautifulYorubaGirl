import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const section = (page) => page.locator('#contestants-title').locator('xpath=ancestor::section');
const hidden = (page) => section(page).locator('[data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);
const reach = (page) => page.locator('#contestants-title').evaluate((element) => element.scrollIntoView({ block: 'start' }));

describe('featured contestants', () => {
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

    it('lays four cards in a row on a desktop and two by two on a phone', async () => {
        for (const [viewport, rows] of [[DESKTOP, 1], [PHONE, 2]]) {
            const { page, context } = await openPage(browser, '/en', { viewport, reducedMotion: 'reduce' });
            const tops = await section(page).locator('li').evaluateAll((items) => [...new Set(items.map((item) => Math.round(item.getBoundingClientRect().top + window.scrollY)))]);

            assert.equal(tops.length, rows, `${viewport.width}px`);
            assert.equal(await section(page).locator('li').count(), 4);
            await context.close();
        }
    });

    it('brings the cards in one after another when scrolled to, and shows them at once without motion or scripts', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });

        assert.ok((await hidden(page)) > 0, 'they showed before they were reached');
        await reach(page);
        await page.waitForFunction(() => [...document.querySelectorAll('#contestants-title ~ ul li, #contestants-title')].every((element) => getComputedStyle(element).opacity === '1'), null, { timeout: 7000 });
        await context.close();

        for (const options of [{ reducedMotion: 'reduce' }, { javaScriptEnabled: false }]) {
            const calm = await openPage(browser, '/en', { viewport: DESKTOP, ...options });

            assert.equal(await hidden(calm.page), 0, JSON.stringify(options));
            await calm.context.close();
        }
    });

    it('opens the list of contestants from a card by keyboard, in the language of the page', async () => {
        const { page, context } = await openPage(browser, '/yo', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const card = section(page).locator('li a').first();

        await card.focus();
        assert.equal(await card.evaluate((element) => element === document.activeElement), true);
        assert.match(await card.getAttribute('href'), /\/yo\/contestants$/);
        await context.close();
    });

    it('breaks no accessibility rule, and does not scroll sideways, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme, reducedMotion: 'reduce' });

                await reach(page);
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
                await context.close();
            }
        }
    });
});
