import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const section = (page) => page.locator('#events-title').locator('xpath=ancestor::section');
const numbers = (page) => section(page).locator('[x-text]').allTextContents();
const reach = (page) => page.locator('#events-title').evaluate((element) => element.scrollIntoView({ block: 'start' }));

describe('events and tickets', () => {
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

    it('counts down, one second at a time, to the first event', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.waitForFunction(() => !document.querySelector('[x-text=days]').textContent.includes('--'));
        const first = await numbers(page);
        await page.waitForTimeout(2200);
        const later = await numbers(page);

        assert.equal(first.length, 4);
        assert.ok(first.every((value) => /^\d+$/.test(value.trim())), first.join(','));
        assert.notEqual(first[3], later[3], 'the seconds did not move');
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('shows the server time even when the visitor clock is five years wrong', async () => {
        const right = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const wrong = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await wrong.context.addInitScript(() => {
            const real = Date.now.bind(Date);
            Date.now = () => real() + 5 * 365 * 86400 * 1000;
        });
        await wrong.page.reload({ waitUntil: 'domcontentloaded' });
        await Promise.all([right, wrong].map(({ page }) => page.waitForFunction(() => !document.querySelector('[x-text=days]').textContent.includes('--'))));

        const [a, b] = await Promise.all([numbers(right.page), numbers(wrong.page)]);
        assert.equal(a[0], b[0], 'the days differ');
        assert.equal(a[1], b[1], 'the hours differ');
        await right.context.close();
        await wrong.context.close();
    });

    it('says the event has started when the count reaches zero', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.waitForFunction(() => !document.querySelector('[x-text=days]').textContent.includes('--'));
        await page.evaluate(() => {
            const root = document.querySelector('[x-data=countdown]');
            root._x_dataStack[0].target = Date.now() - 1000;
            root._x_dataStack[0].tick();
        });
        await page.waitForFunction(() => document.querySelector('[x-text=days]').textContent === '0');
        await page.getByText('The event has started').waitFor({ state: 'visible', timeout: 3000 });
        await context.close();
    });

    it('names the event and its date for assistive tools, and hides the ticking numbers from them', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });

        assert.equal(await section(page).locator('.sr-only').first().textContent().then((text) => /\d{4}/.test(text)), true);
        assert.equal(await section(page).locator('[aria-hidden=true]').first().locator('[x-text]').count(), 4);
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
