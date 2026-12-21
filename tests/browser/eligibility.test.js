import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const parts = (page) => page.locator('#eligibility-title').locator('xpath=ancestor::section').locator('[data-scroll]');
const hidden = (page) => parts(page).evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);

describe('who can take part', () => {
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

    it('waits out of sight, then comes in from both sides when scrolled to, without scrolling the page sideways', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });

        assert.ok((await hidden(page)) > 0, 'it showed before it was reached');
        await page.locator('#eligibility-title').evaluate((element) => element.scrollIntoView({ block: 'center' }));
        await page.waitForTimeout(300);
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true, 'the page scrolled sideways during the slide');
        await page.waitForFunction(() => [...document.querySelectorAll('#eligibility-title ~ [data-scroll]')].every((element) => getComputedStyle(element).transform === 'none'), null, { timeout: 7000 });
        assert.equal(await hidden(page), 0);
        await context.close();
    });

    it('shows everything at once without motion or scripts, and in Yoruba too', async () => {
        for (const [path, options] of [['/en', { reducedMotion: 'reduce' }], ['/en', { javaScriptEnabled: false }], ['/yo', { reducedMotion: 'reduce' }]]) {
            const { page, context } = await openPage(browser, path, { viewport: DESKTOP, ...options });

            assert.equal(await hidden(page), 0, `${path} ${JSON.stringify(options)}`);
            await context.close();
        }
    });

    it('breaks no accessibility rule, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme, reducedMotion: 'reduce' });

                await page.locator('#eligibility-title').evaluate((element) => element.scrollIntoView({ block: 'center' }));
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
                await context.close();
            }
        }
    });
});
