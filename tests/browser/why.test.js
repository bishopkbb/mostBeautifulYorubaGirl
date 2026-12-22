import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const picture = (page) => page.locator('img[data-parallax]');
const reach = (page) => page.locator('#why-title').evaluate((element) => element.scrollIntoView({ block: 'center' }));
const shift = (page) => picture(page).evaluate((image) => new DOMMatrixReadOnly(getComputedStyle(image).transform).m42);

describe('why join', () => {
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

    it('fills the width, keeps the card in the middle of the picture, and the photograph is taller than its frame', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await reach(page);
        const frame = await page.locator('#why-title').locator('xpath=ancestor::section').boundingBox();
        const card = await page.locator('#why-title').locator('xpath=..').boundingBox();
        const image = await picture(page).boundingBox();

        assert.equal(Math.round(frame.width), DESKTOP.width);
        assert.ok(Math.abs(card.x + card.width / 2 - DESKTOP.width / 2) < 2, 'the card is off centre');
        assert.ok(image.height > frame.height * 1.2, 'the photograph is not taller than its frame');
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('moves the photograph slowly against the page as it scrolls, and leaves it still without motion', async () => {
        const moving = await openPage(browser, '/en', { viewport: DESKTOP });

        await reach(moving.page);
        await moving.page.waitForTimeout(2200);
        const before = await shift(moving.page);
        await moving.page.evaluate(() => window.scrollBy(0, 300));
        await moving.page.waitForTimeout(300);
        const after = await shift(moving.page);

        assert.ok(Math.abs(after - before) > 20, `the photograph did not move (${before} to ${after})`);
        assert.ok(Math.abs(after - before) < 300, 'the photograph moved as fast as the page');
        await moving.context.close();

        const still = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await reach(still.page);
        await still.page.evaluate(() => window.scrollBy(0, 300));
        assert.equal(await shift(still.page), 0);
        await still.context.close();
    });

    it('shows the card at once without motion or scripts, in Yoruba too', async () => {
        for (const [path, options] of [['/en', { reducedMotion: 'reduce' }], ['/en', { javaScriptEnabled: false }], ['/yo', { reducedMotion: 'reduce' }]]) {
            const { page, context } = await openPage(browser, path, { viewport: DESKTOP, ...options });
            const hidden = await page.locator('#why-title').locator('xpath=ancestor::section').locator('[data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);

            assert.equal(hidden, 0, `${path} ${JSON.stringify(options)}`);
            await context.close();
        }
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
