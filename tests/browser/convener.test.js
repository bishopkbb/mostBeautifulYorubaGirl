import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

describe('convener section', () => {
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

    it('brings its words in, the message gliding from the left edge, when scrolled to', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });
        const heading = page.locator('#convener-title');

        await page.waitForTimeout(400);
        assert.equal(await heading.evaluate((element) => getComputedStyle(element).opacity), '0', 'it showed before it was reached');

        await page.locator('#convener-title').scrollIntoViewIfNeeded();
        await page.waitForTimeout(1500);
        await page.getByRole('main').getByRole('link', { name: 'Our Story' }).scrollIntoViewIfNeeded();
        await page.waitForFunction(() => [...document.querySelector('#convener-title').closest('section').querySelectorAll('[data-scroll]')].every((element) => getComputedStyle(element).opacity === '1'), null, { timeout: 6000 });
        assert.equal(await page.locator('section img[src*="convener"]').evaluate((image) => image.complete && image.naturalWidth > 0), true, 'the portrait did not load');
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('shows everything at once without motion or scripts, in Yoruba too', async () => {
        for (const [path, options] of [['/en', { reducedMotion: 'reduce' }], ['/en', { javaScriptEnabled: false }], ['/yo', { reducedMotion: 'reduce' }]]) {
            const { page, context } = await openPage(browser, path, { viewport: DESKTOP, ...options });
            const hidden = await page.locator('#convener-title').locator('xpath=ancestor::section').locator('[data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);

            assert.equal(hidden, 0, `${path} ${JSON.stringify(options)}`);
            await context.close();
        }
    });

    it('stacks the portrait over the words on a phone without scrolling sideways', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE, reducedMotion: 'reduce' });
        const picture = await page.locator('[data-portrait]').boundingBox();
        const heading = await page.locator('#convener-title').boundingBox();

        assert.ok(heading.y > picture.y + picture.height - 1, 'the words are not under the portrait');
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
        await context.close();
    });

    it('keeps the portrait pinned to the full height of the screen while the message scrolls past', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const portrait = page.locator('[data-portrait]');
        const section = page.locator('#convener-title').locator('xpath=ancestor::section');
        const top = async () => Math.round((await portrait.boundingBox()).y);

        const start = await section.evaluate((element) => element.getBoundingClientRect().top + window.scrollY);
        await page.evaluate((y) => window.scrollTo(0, y), start + 150);
        const first = await top();
        await page.evaluate((y) => window.scrollTo(0, y), start + 350);

        assert.equal(await top(), first, 'the portrait moved with the page');
        assert.equal(Math.round((await portrait.boundingBox()).height), DESKTOP.height);
        assert.ok((await section.boundingBox()).height > DESKTOP.height * 1.5, 'the message is not longer than the screen');
        await context.close();
    });

    it('breaks no accessibility rule, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme, reducedMotion: 'reduce' });

                await page.locator('#convener-title').scrollIntoViewIfNeeded();
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                await context.close();
            }
        }
    });
});
