import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };

const visible = (page) => page.locator('[data-contestant]:not([hidden])').evaluateAll((cards) => cards.map((card) => card.dataset.state));
const summary = (page) => page.locator('[role=status]').textContent();

describe('contestants page filter', () => {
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

    it('starts with everyone shown and the count said aloud', async () => {
        const { page, context } = await openPage(browser, '/en/contestants', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.waitForLoadState('load');
        await page.locator('[role=status]').waitFor();
        assert.equal((await visible(page)).length, 5);
        assert.equal((await summary(page)).trim(), 'Showing 5 of 5 contestants');
        assert.equal(await page.getByRole('button', { name: 'All states' }).getAttribute('aria-pressed'), 'true');
        await context.close();
    });

    it('shows only the contestants of the state chosen, says how many, and marks the choice', async () => {
        const { page, context } = await openPage(browser, '/en/contestants', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.waitForLoadState('load');
        await page.getByRole('button', { name: 'Oyo' }).click();
        assert.deepEqual(await visible(page), ['oyo']);
        assert.equal((await summary(page)).trim(), 'Showing 1 of 5 contestants');
        assert.equal(await page.getByRole('button', { name: 'Oyo' }).getAttribute('aria-pressed'), 'true');
        assert.equal(await page.getByRole('button', { name: 'All states' }).getAttribute('aria-pressed'), 'false');

        await page.getByRole('button', { name: 'Lagos' }).click();
        assert.deepEqual(await visible(page), ['lag']);
        assert.equal(await page.getByRole('button', { name: 'Oyo' }).getAttribute('aria-pressed'), 'false');

        await page.getByRole('button', { name: 'All states' }).click();
        assert.equal((await visible(page)).length, 5);
        await context.close();
    });

    it('brings in cards that were hidden when they are shown, and works by keyboard', async () => {
        const { page, context } = await openPage(browser, '/en/contestants', { viewport: DESKTOP });

        await page.waitForLoadState('load');
        const button = page.getByRole('button', { name: 'Ekiti' });

        await button.focus();
        await page.keyboard.press('Enter');
        assert.deepEqual(await visible(page), ['eki']);
        await page.waitForFunction(() => [...document.querySelectorAll('[data-contestant]:not([hidden])')].every((card) => getComputedStyle(card).opacity === '1'), null, { timeout: 5000 });
        await context.close();
    });

    it('speaks Yoruba, and offers no choice of state but shows everyone when scripts are off', async () => {
        const yoruba = await openPage(browser, '/yo/contestants', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await yoruba.page.waitForLoadState('load');
        await yoruba.page.getByRole('button', { name: 'Ọ̀ṣun' }).click();
        assert.equal((await summary(yoruba.page)).trim(), 'Ó ń fi 1 nínú 5 olùdíje hàn');
        await yoruba.context.close();

        const plain = await openPage(browser, '/en/contestants', { viewport: DESKTOP, javaScriptEnabled: false });
        // The styles decide what is visible, so wait until they are in.
        await plain.page.waitForLoadState('load');

        assert.equal((await visible(plain.page)).length, 5);
        assert.equal(await plain.page.locator('[data-state-button]').first().isVisible(), false);
        assert.equal(await plain.page.locator('[data-contestant]').first().isVisible(), true);
        await plain.context.close();
    });
});
