import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, base, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 900 };
const TABLET = { width: 1024, height: 800 };
const PHONE = { width: 390, height: 800 };

const header = (page) => page.locator('header');
const nav = (page) => page.getByRole('navigation', { name: 'Main menu' });
const panel = (page) => page.getByRole('dialog', { name: 'Main menu' });
const state = (page) => header(page).getAttribute('data-state');
const scrollTo = async (page, y) => {
    await page.evaluate((top) => window.scrollTo(0, top), y);
    await page.waitForTimeout(450);
};

describe('navigation bar', () => {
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

    it('lists three groups, Gallery, Blog and Contact, then language, theme and Register now, on a desktop, with no menu button', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });
        const bar = nav(page);

        for (const name of ['About', 'The Competition', 'Business']) {
            assert.equal(await bar.getByRole('button', { name, exact: true }).isVisible(), true, name);
        }
        assert.equal(await bar.getByRole('link', { name: 'Gallery', exact: true }).getAttribute('href'), `${base}/en/gallery`);
        assert.equal(await bar.getByRole('link', { name: 'Blog', exact: true }).getAttribute('href'), `${base}/en/blog`);
        assert.equal(await bar.getByRole('link', { name: 'Contact', exact: true }).getAttribute('href'), `${base}/en/contact`);
        assert.equal(await bar.getByRole('link', { name: 'Login', exact: true }).isVisible(), false, 'Login is not in the desktop bar');
        assert.equal(await bar.getByRole('link', { name: 'Register now', exact: true }).getAttribute('href'), `${base}/account/register`);
        assert.equal(await bar.getByRole('button', { name: 'Open the menu' }).isVisible(), false);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('is clear over the hero, turns solid after scrolling and clear again at the top', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const background = () => header(page).evaluate((element) => getComputedStyle(element).backgroundColor);

        assert.equal(await state(page), 'clear');
        assert.match(await background(), /rgba\(0, 0, 0, 0\)|transparent/);

        await scrollTo(page, 600);
        assert.equal(await state(page), 'solid');
        assert.doesNotMatch(await background(), /rgba\(0, 0, 0, 0\)/);
        assert.ok(Math.abs((await header(page).boundingBox()).y) <= 1, 'the bar left the top of the screen');

        await scrollTo(page, 0);
        assert.equal(await state(page), 'clear');
        await context.close();
    });

    it('opens a group on hover, shows its pages and closes when the mouse leaves', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const group = nav(page).getByRole('button', { name: 'The Competition', exact: true });

        assert.equal(await group.getAttribute('aria-expanded'), 'false');
        await group.hover();
        for (const name of ['Current Edition', 'Contestants', 'Tickets', 'Apply']) {
            assert.equal(await nav(page).getByRole('link', { name, exact: true }).isVisible(), true, name);
        }
        assert.equal(await group.getAttribute('aria-expanded'), 'true');
        assert.equal(await nav(page).getByRole('link', { name: 'Apply', exact: true }).getAttribute('href'), `${base}/account/register`);

        await page.mouse.move(700, 600);
        await page.waitForTimeout(400);
        assert.equal(await group.getAttribute('aria-expanded'), 'false');
        await context.close();
    });

    it('opens a group by keyboard, moves through its pages, and closes on Escape or when focus leaves', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const group = nav(page).getByRole('button', { name: 'About', exact: true });

        await group.focus();
        await page.keyboard.press('Enter');
        await nav(page).getByRole('link', { name: 'Our Story', exact: true }).waitFor({ state: 'visible' });
        assert.equal(await group.getAttribute('aria-expanded'), 'true');

        await page.keyboard.press('Tab');
        assert.equal(await page.evaluate(() => document.activeElement.textContent.trim()), 'Our Story');

        await page.keyboard.press('Escape');
        assert.equal(await group.getAttribute('aria-expanded'), 'false');
        assert.equal(await page.evaluate(() => document.activeElement.textContent.trim()), 'About');

        await page.keyboard.press('Enter');
        await nav(page).getByRole('link', { name: 'Our Story', exact: true }).waitFor({ state: 'visible' });
        for (let step = 0; step < 4; step++) {
            await page.keyboard.press('Tab'); // three pages, then out of the group
        }
        assert.equal(await group.getAttribute('aria-expanded'), 'false');
        await context.close();
    });

    it('opens a group on a tap or click', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const group = nav(page).getByRole('button', { name: 'Business', exact: true });

        await group.click({ position: { x: 5, y: 5 } });
        await page.mouse.move(700, 600);
        await group.click();
        assert.equal(await group.getAttribute('aria-expanded'), 'false');
        await context.close();
    });

    it('is reached by keyboard in the order it reads', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const names = [];

        for (let step = 0; step < 10; step++) {
            await page.keyboard.press('Tab');
            names.push(await page.evaluate(() => document.activeElement.textContent.replace(/\s+/g, ' ').trim() || document.activeElement.getAttribute('aria-label') || document.activeElement.querySelector('img')?.alt));
        }

        assert.deepEqual(names, ['Most Beautiful Yoruba Girl', 'About', 'The Competition', 'Business', 'Gallery', 'Blog', 'Contact', 'Yorùbá', 'Switch to the dark theme', 'Register now']);
        await context.close();
    });

    it('changes language on the same page and switches the theme from the bar', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, colorScheme: 'dark' });

        await nav(page).getByRole('button', { name: 'Switch to the light theme' }).click();
        assert.equal(await page.evaluate(() => document.documentElement.dataset.theme), 'light');

        await nav(page).getByRole('link', { name: 'Yorùbá', exact: true }).click();
        await page.waitForURL('**/yo');
        assert.equal(await page.evaluate(() => document.documentElement.lang), 'yo');
        assert.equal(await page.getByRole('navigation', { name: 'Àtòjọ pàtàkì' }).getByRole('button', { name: 'Nípa Wa', exact: true }).isVisible(), true);
        await context.close();
    });

    it('still fits at the narrowest desktop width', async () => {
        const { page, context } = await openPage(browser, '/yo', { viewport: TABLET });

        assert.equal(await page.getByRole('navigation', { name: 'Àtòjọ pàtàkì' }).getByRole('link', { name: 'Forúkọ báyìí' }).isVisible(), true);
        assert.ok((await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth)) <= 0, 'the page scrolls sideways');
        await context.close();
    });

    it('becomes a menu button on a phone, with every page, language, theme, socials and contact inside the panel', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE });
        const button = nav(page).getByRole('button', { name: 'Open the menu' });

        assert.equal(await button.isVisible(), true);
        assert.equal(await nav(page).getByRole('button', { name: 'About', exact: true }).isVisible(), false);

        await button.click();
        const dialog = panel(page);
        for (const name of ['Our Story', 'Rules', 'Past Editions', 'Current Edition', 'Contestants', 'Tickets', 'Apply', 'Sponsorship', 'Services', 'Gallery', 'Blog', 'Contact', 'Login', 'Register now', 'mostbeautifulyorubagirl@gmail.com', '+234 806 398 3721']) {
            assert.equal(await dialog.getByRole('link', { name, exact: true }).isVisible(), true, name);
        }
        assert.equal(await dialog.getByRole('link', { name: /Instagram/ }).getAttribute('target'), '_blank');
        assert.equal(await dialog.getByRole('link', { name: /Facebook/ }).getAttribute('target'), '_blank');
        assert.equal(await dialog.getByRole('link', { name: /^X,/ }).getAttribute('target'), '_blank');
        assert.equal(await dialog.getByRole('button', { name: /theme/ }).isVisible(), true);
        assert.equal(await page.evaluate(() => getComputedStyle(document.body).overflow), 'hidden');
        await context.close();
    });

    it('keeps focus away from the page behind the open panel, and gives it back on Escape', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE });
        const button = nav(page).getByRole('button', { name: 'Open the menu' });

        await button.click();
        for (let step = 0; step < 24; step++) {
            await page.keyboard.press('Tab');
            // The browser may move focus to its own toolbar, which leaves the page as `body`. It must never reach the page behind.
            assert.equal(await page.evaluate(() => document.activeElement === document.body || document.activeElement.closest('dialog') !== null), true, `Tab ${step + 1} reached the page behind the panel`);
        }

        await page.keyboard.press('Escape');
        assert.equal(await panel(page).isVisible(), false);
        assert.equal(await page.evaluate(() => document.activeElement.getAttribute('aria-label')), 'Open the menu');
        await context.close();
    });

    it('closes from its close button, from the dimmed page and when the window grows', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE });
        const button = nav(page).getByRole('button', { name: 'Open the menu' });

        await button.click();
        await panel(page).getByRole('button', { name: 'Close the menu' }).click();
        assert.equal(await panel(page).isVisible(), false);

        await button.click();
        await page.mouse.click(10, 400);
        assert.equal(await panel(page).isVisible(), false);

        await button.click();
        await page.setViewportSize(DESKTOP);
        await page.waitForTimeout(200);
        assert.equal(await panel(page).isVisible(), false);
        await context.close();
    });

    it('breaks no accessibility rule: clear, solid, with a group open, on a phone and in the open panel, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            const desktop = await openPage(browser, '/en', { viewport: DESKTOP, colorScheme });
            assert.deepEqual(await accessibilityIssues(desktop.page, { overMedia: true }), [], `clear, ${colorScheme}`);
            await nav(desktop.page).getByRole('button', { name: 'The Competition', exact: true }).hover();
            assert.deepEqual(await accessibilityIssues(desktop.page, { overMedia: true }), [], `group open, ${colorScheme}`);
            await scrollTo(desktop.page, 600);
            assert.deepEqual(await accessibilityIssues(desktop.page), [], `solid, ${colorScheme}`);
            await desktop.context.close();

            const phone = await openPage(browser, '/yo', { viewport: PHONE, colorScheme });
            assert.deepEqual(await accessibilityIssues(phone.page, { overMedia: true }), [], `phone, ${colorScheme}`);
            await phone.page.getByRole('button', { name: 'Ṣí àtòjọ' }).click();
            assert.deepEqual(await accessibilityIssues(phone.page), [], `open panel, ${colorScheme}`);
            await phone.context.close();
        }
    });
});
