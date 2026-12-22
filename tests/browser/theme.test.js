import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { launch, openPage, startServer } from './server.js';

const DARK_PAGE = 'rgb(22, 15, 9)';
const LIGHT_PAGE = 'rgb(255, 253, 208)';

const background = (page) => page.evaluate(() => getComputedStyle(document.body).backgroundColor);
const themeAttribute = (page) => page.evaluate(() => document.documentElement.dataset.theme ?? null);
const switchButton = (page) => page.locator('header button[data-to-dark]:visible');

describe('theme', () => {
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

    it('starts light for everyone, whatever the device prefers, and sets no theme of its own at first', async () => {
        for (const colorScheme of ['dark', 'light']) {
            const { page, context } = await openPage(browser, '/en', { colorScheme, remember: null });

            assert.equal(await themeAttribute(page), null, `${colorScheme} device`);
            assert.equal(await background(page), LIGHT_PAGE, `${colorScheme} device`);
            assert.equal(await switchButton(page).getAttribute('aria-label'), 'Switch to the dark theme', `${colorScheme} device`);
            await context.close();
        }
    });

    it('lets a first-time visitor on a dark device choose the dark theme, and remembers it', async () => {
        const { page, context } = await openPage(browser, '/en', { colorScheme: 'dark', remember: null });

        await switchButton(page).click();
        assert.equal(await background(page), DARK_PAGE);
        await page.reload({ waitUntil: 'domcontentloaded' });
        assert.equal(await themeAttribute(page), 'dark');
        assert.equal(await background(page), DARK_PAGE);
        await context.close();
    });

    it('switches to the other theme and back, with a label that says what a click does', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { colorScheme: 'dark' });
        const button = switchButton(page);

        assert.equal(await button.getAttribute('aria-label'), 'Switch to the light theme');

        await button.click();
        assert.equal(await themeAttribute(page), 'light');
        assert.equal(await background(page), LIGHT_PAGE);
        assert.equal(await button.getAttribute('aria-label'), 'Switch to the dark theme');

        await button.click();
        assert.equal(await themeAttribute(page), 'dark');
        assert.equal(await background(page), DARK_PAGE);

        assert.deepEqual(problems, []);
        await context.close();
    });

    it('remembers the choice and applies it before the page is painted', async () => {
        const { page, context } = await openPage(browser, '/en', { colorScheme: 'dark' });

        await switchButton(page).click();
        await page.reload({ waitUntil: 'domcontentloaded' });

        assert.equal(await themeAttribute(page), 'light');
        assert.equal(await background(page), LIGHT_PAGE);
        await context.close();
    });

    it('remembers the choice on the other language too', async () => {
        const { page, context } = await openPage(browser, '/en', { colorScheme: 'dark' });

        await switchButton(page).click();
        await page.goto('http://127.0.0.1:8123/yo', { waitUntil: 'domcontentloaded' });

        assert.equal(await themeAttribute(page), 'light');
        await context.close();
    });

    it('forgets nothing when the saved value is not a theme', async () => {
        const { page, context } = await openPage(browser, '/en', { colorScheme: 'light' });

        await page.evaluate(() => localStorage.setItem('theme', 'purple'));
        await page.reload({ waitUntil: 'domcontentloaded' });

        assert.equal(await themeAttribute(page), null);
        assert.equal(await background(page), LIGHT_PAGE);
        await context.close();
    });

    it('labels the switch in Yoruba on the Yoruba page', async () => {
        const { page, context } = await openPage(browser, '/yo', { colorScheme: 'light' });

        assert.equal(await switchButton(page).getAttribute('aria-label'), 'Yí sí ìrísí dúdú');
        await context.close();
    });

    it('works from the keyboard', async () => {
        const { page, context } = await openPage(browser, '/en', { colorScheme: 'light' });

        await switchButton(page).focus();
        assert.equal(await page.evaluate(() => document.activeElement?.hasAttribute('data-to-dark')), true);

        await page.keyboard.press('Enter');
        assert.equal(await themeAttribute(page), 'dark');
        assert.equal(await background(page), DARK_PAGE);
        await context.close();
    });

    it('breaks no rule of the content policy', async () => {
        const { page, context, problems } = await openPage(browser, '/en');

        await switchButton(page).click();
        await page.waitForTimeout(800); // the page streams a video, so the network never goes quiet

        assert.deepEqual(problems.filter((text) => /Content Security Policy|Refused to/i.test(text)), []);
        await context.close();
    });
});
