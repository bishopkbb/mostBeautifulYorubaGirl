import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const footer = (page) => page.locator('footer');
const bottom = (page) => page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));

describe('footer', () => {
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

    it('closes the page: it is the last thing, in view when scrolled to the end, with no gap below it', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await bottom(page);
        const box = await footer(page).boundingBox();
        assert.ok(Math.abs(box.y + box.height - DESKTOP.height) < 2, 'something sits below the footer');
        assert.equal(await footer(page).getByRole('link', { name: 'Apply now' }).isVisible(), true);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('does not leave a wide gap between the gallery and the footer', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const gap = await page.evaluate(() => {
            const button = [...document.querySelectorAll('#gallery-title ~ p a, section[aria-labelledby=gallery-title] p a')].pop();

            return document.querySelector('footer').getBoundingClientRect().top - button.getBoundingClientRect().bottom;
        });

        assert.ok(gap < 100, `${Math.round(gap)} px between the gallery button and the footer`);
        await context.close();
    });

    it('switches the language and the theme from the footer', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, colorScheme: 'dark', reducedMotion: 'reduce' });

        await bottom(page);
        await footer(page).locator('button[data-to-dark]').click();
        assert.equal(await page.evaluate(() => document.documentElement.dataset.theme), 'light');
        await footer(page).getByRole('link', { name: 'Yorùbá' }).click();
        await page.waitForURL(/\/yo$/);
        assert.equal(await footer(page).getByRole('link', { name: 'Ìlànà àṣírí' }).isVisible(), true);
        await context.close();
    });

    it('stacks into one readable column on a phone without scrolling sideways', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE, reducedMotion: 'reduce' });

        await bottom(page);
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
        const widest = await footer(page).locator('a, p').evaluateAll((items) => Math.max(...items.map((item) => item.getBoundingClientRect().right)));
        assert.ok(widest <= PHONE.width, `something reaches ${Math.round(widest)} px`);
        await context.close();
    });

    it('breaks no accessibility rule, on a desktop and a phone, in both themes and languages', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const [path, viewport] of [['/en', DESKTOP], ['/yo', PHONE]]) {
                const { page, context } = await openPage(browser, path, { viewport, colorScheme, reducedMotion: 'reduce' });

                await bottom(page);
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${path}`);
                await context.close();
            }
        }
    });
});
