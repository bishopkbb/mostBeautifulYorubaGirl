import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const current = (page) => page.locator('nav[aria-label="On this page"] a[aria-current]').allTextContents();

describe('rules page contents', () => {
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

    it('follows the reader: the link of the section being read is marked', async () => {
        const { page, context } = await openPage(browser, '/en/rules', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.waitForLoadState('load');
        await page.evaluate(() => document.getElementById('voting').scrollIntoView({ block: 'start' }));
        await page.waitForFunction(() => document.querySelector('nav[aria-label="On this page"] a[aria-current]')?.getAttribute('href') === '#voting', null, { timeout: 4000 });
        assert.deepEqual(await current(page), ['Voting']);

        await page.evaluate(() => document.getElementById('tickets').scrollIntoView({ block: 'start' }));
        await page.waitForFunction(() => document.querySelector('nav[aria-label="On this page"] a[aria-current]')?.getAttribute('href') === '#tickets', null, { timeout: 4000 });
        assert.deepEqual(await current(page), ['Tickets'], 'two links are marked at once');
        await context.close();
    });

    it('takes the reader to the section from its link, with the heading in view below the bar', async () => {
        const { page, context } = await openPage(browser, '/en/rules', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.waitForLoadState('load');
        await page.getByRole('link', { name: 'Windows and late payments' }).first().click();
        await page.waitForFunction(() => location.hash === '#windows');
        const top = await page.locator('#windows-title').evaluate((heading) => heading.getBoundingClientRect().top);

        assert.ok(top >= 70 && top < 300, `the heading is at ${Math.round(top)} px`);
        await context.close();
    });

    it('lists the contents above the sections on a phone, and keeps the links tappable', async () => {
        const { page, context } = await openPage(browser, '/yo/rules', { viewport: PHONE, reducedMotion: 'reduce' });

        await page.waitForLoadState('load');
        const nav = await page.locator('nav[aria-label="Lórí ojú-ìwé yìí"]').boundingBox();
        const first = await page.locator('main section[id=who]').boundingBox();

        assert.ok(nav.y + nav.height <= first.y + 1, 'the contents are not above the first section');
        for (const box of await page.locator('nav[aria-label="Lórí ojú-ìwé yìí"] a').evaluateAll((links) => links.map((link) => link.getBoundingClientRect().height))) {
            assert.ok(box >= 24, `a link is ${box} px tall`);
        }
        await context.close();
    });
});
