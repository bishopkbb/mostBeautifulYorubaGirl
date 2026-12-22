import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const track = (page) => page.locator('#gallery-track');
const left = (page) => track(page).evaluate((row) => Math.round(row.scrollLeft));
const reach = (page) => page.locator('#gallery-title').evaluate((element) => element.scrollIntoView({ block: 'start' }));
const next = (page) => page.getByRole('button', { name: 'Next photographs' });
const previous = (page) => page.getByRole('button', { name: 'Previous photographs' });

describe('gallery teaser', () => {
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

    it('scrolls a page at a time with the arrows, and each arrow gives way at its end of the row', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });

        await reach(page);
        assert.equal(await previous(page).isDisabled(), true, 'the left arrow works at the start');
        await next(page).click();
        await page.waitForFunction(() => document.querySelector('#gallery-track').scrollLeft > 300, null, { timeout: 4000 });
        assert.equal(await previous(page).isDisabled(), false);

        for (let step = 0; step < 6 && !(await next(page).isDisabled()); step++) {
            await next(page).click();
            await page.waitForTimeout(700);
        }
        assert.equal(await next(page).isDisabled(), true, 'the right arrow works at the end');
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('scrolls with the arrow keys on the focused row, and by dragging with the mouse without opening a card', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });

        await reach(page);
        await track(page).focus();
        await page.keyboard.press('ArrowRight');
        await page.waitForFunction(() => document.querySelector('#gallery-track').scrollLeft > 300, null, { timeout: 4000 });
        await page.keyboard.press('ArrowLeft');
        await page.waitForFunction(() => document.querySelector('#gallery-track').scrollLeft < 4, null, { timeout: 4000 });

        const url = page.url();
        const box = await track(page).boundingBox();
        await page.mouse.move(box.x + 700, box.y + 200);
        await page.mouse.down();
        await page.mouse.move(box.x + 300, box.y + 200, { steps: 8 });
        await page.mouse.up();
        assert.ok((await left(page)) > 200, 'the drag did not scroll the row');
        assert.equal(page.url(), url, 'letting go of a drag opened a card');
        await context.close();
    });

    it('opens the gallery page from a photograph, and the reel in a new tab from the video', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await reach(page);
        const video = page.locator('#gallery-track a[href*=instagram]');
        const results = page.locator('#gallery-track a[href*=facebook]');
        assert.equal(await video.getAttribute('href'), 'https://www.instagram.com/reel/Dg-xBTlCjwe/');
        assert.equal(await video.getAttribute('rel'), 'noopener');
        assert.equal(await results.getAttribute('href'), 'https://www.facebook.com/watch/?v=1147864077727230');
        assert.equal(await results.getAttribute('target'), '_blank');
        assert.match(await page.locator('#gallery-track a:not([target])').first().getAttribute('href'), /\/en\/gallery$/);
        await context.close();
    });

    it('brings every card in once it is seen, and shows them at once without motion or scripts', async () => {
        const hidden = (page) => page.locator('#gallery-title').locator('xpath=ancestor::section').locator('[data-scroll]').evaluateAll((items) => items.filter((item) => getComputedStyle(item).opacity !== '1').length);
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });

        assert.ok((await hidden(page)) > 0, 'they showed before they were reached');
        await reach(page);
        await page.waitForFunction(() => [...document.querySelectorAll('#gallery-track a')].slice(0, 3).every((card) => getComputedStyle(card).opacity === '1'), null, { timeout: 7000 });
        await context.close();

        for (const options of [{ reducedMotion: 'reduce' }, { javaScriptEnabled: false }]) {
            const calm = await openPage(browser, '/en', { viewport: DESKTOP, ...options });

            assert.equal(await hidden(calm.page), 0, JSON.stringify(options));
            await calm.context.close();
        }
    });

    it('swipes on a phone without arrows, and breaks no accessibility rule or sideways scroll, in both themes and languages', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const [path, viewport] of [['/en', DESKTOP], ['/yo', PHONE]]) {
                const { page, context } = await openPage(browser, path, { viewport, colorScheme, reducedMotion: 'reduce' });

                await reach(page);
                if (viewport === PHONE) {
                    assert.equal(await next(page).isVisible().catch(() => false), false);
                }
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${path}`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
                await context.close();
            }
        }
    });
});
