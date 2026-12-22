import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const strip = (page) => page.locator('.marquee');
const offset = (page) => strip(page).evaluate((element) => new DOMMatrixReadOnly(getComputedStyle(element).transform).m41);
const reach = (page) => page.locator('#sponsors-title').evaluate((element) => element.scrollIntoView({ block: 'start' }));

describe('sponsors strip', () => {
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

    it('slides slowly to the left, and stops when pointed at and when paused with the button', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });

        await reach(page);
        const first = await offset(page);
        await page.waitForTimeout(1500);
        const second = await offset(page);
        assert.ok(second < first, `the strip did not move left (${first} to ${second})`);

        const frame = await strip(page).locator('xpath=..').boundingBox();
        await page.mouse.move(frame.x + frame.width / 2, frame.y + frame.height / 2);
        const held = await offset(page);
        await page.waitForTimeout(800);
        assert.ok(Math.abs((await offset(page)) - held) < 1, 'it kept moving under the pointer');

        await page.mouse.move(5, 5);
        const button = page.getByRole('button', { name: 'Pause the sponsors strip' });
        await button.click();
        await page.mouse.move(5, 5);
        const paused = await offset(page);
        await page.waitForTimeout(800);
        assert.ok(Math.abs((await offset(page)) - paused) < 1, 'it kept moving after the pause');
        assert.equal(await page.getByRole('button', { name: 'Play the sponsors strip' }).isVisible(), true);

        await page.getByRole('button', { name: 'Play the sponsors strip' }).click();
        await page.mouse.move(5, 5);
        const resumed = await offset(page);
        await page.waitForTimeout(800);
        assert.ok((await offset(page)) < resumed, 'it did not start again');
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('is a still, wrapped row without the copy and without the pause button for a visitor who prefers less motion', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const hiddenCopy = await page.locator('.marquee [data-copy]').evaluate((element) => getComputedStyle(element).display);

        assert.equal(hiddenCopy, 'none');
        assert.equal(await strip(page).evaluate((element) => getComputedStyle(element).animationName), 'none');
        assert.equal(await page.getByRole('button', { name: /sponsors strip/ }).isVisible(), false);
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
        await context.close();
    });

    it('breaks no accessibility rule, and does not scroll sideways, on a desktop and a phone, in both themes and languages', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const [path, viewport] of [['/en', DESKTOP], ['/yo', PHONE]]) {
                const { page, context } = await openPage(browser, path, { viewport, colorScheme, reducedMotion: 'reduce' });

                await reach(page);
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${path}`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
                await context.close();
            }
        }
    });
});
