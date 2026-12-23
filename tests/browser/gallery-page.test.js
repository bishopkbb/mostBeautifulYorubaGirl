import assert from 'node:assert/strict';
import { after, before, describe, test } from 'node:test';
import { launch, openPage, startServer } from './server.js';

let stop;
let browser;

before(async () => {
    stop = await startServer();
    browser = await launch();
});

after(async () => {
    await browser?.close();
    await stop?.();
});

describe('gallery page', () => {
    test('filters by finale and says how many are shown', async () => {
        const { page, context } = await openPage(browser, '/en/gallery', { viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });

        assert.equal(await page.locator('[data-photo]:visible').count(), 100);
        await page.locator('[data-edition-button][data-edition="2025"]').click();
        assert.equal(await page.locator('[data-photo]:visible').count(), 50);
        await page.getByText('Showing 50 of 100 photographs').waitFor();
        assert.equal(await page.locator('[data-edition-button][data-edition="2025"]').getAttribute('aria-pressed'), 'true');
        await context.close();
    });

    test('opens a photograph large, moves with the keys and closes with Escape', async () => {
        const { page, context } = await openPage(browser, '/en/gallery', { viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });

        await page.locator('[data-photo] a').first().click();
        const viewer = page.locator('dialog[aria-label="Photograph viewer"]');
        await viewer.waitFor();
        assert.match(await viewer.locator('p').first().innerText(), /1 \/ 100/);
        await page.keyboard.press('ArrowRight');
        assert.match(await viewer.locator('p').first().innerText(), /2 \/ 100/);
        await page.keyboard.press('ArrowLeft');
        await page.keyboard.press('ArrowLeft');
        assert.match(await viewer.locator('p').first().innerText(), /100 \/ 100/);
        await page.keyboard.press('Escape');
        assert.equal(await viewer.isVisible(), false);
        await context.close();
    });
});
