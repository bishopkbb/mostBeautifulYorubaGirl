import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1280, height: 800 };
const PHONE = { width: 390, height: 800 };

const topbar = (page) => page.locator('[data-topbar]');

describe('top bar', () => {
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

    it('shows language, theme, contact details and Instagram on a desktop', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });
        const bar = topbar(page);

        assert.equal(await bar.getByRole('link', { name: 'info@example.com' }).getAttribute('href'), 'mailto:info@example.com');
        assert.equal(await bar.getByRole('link', { name: '+234 800 000 0000' }).getAttribute('href'), 'tel:+2348000000000');
        for (const [name, href] of [[/Instagram/, 'https://www.instagram.com/mostbeautifulyorubagirl/'], [/Facebook/, 'https://www.facebook.com/officialmbygpageant'], [/^X,/, 'https://x.com/MBYG_']]) {
            const link = bar.getByRole('link', { name });
            assert.equal(await link.getAttribute('href'), href);
            assert.equal(await link.getAttribute('target'), '_blank');
        }
        assert.equal(await bar.getByRole('link', { name: 'en', exact: true }).getAttribute('aria-current'), 'true');
        assert.equal(await bar.getByRole('button').count(), 1);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('keeps only language, theme and Instagram on a phone, inside the screen', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE });
        const bar = topbar(page);

        assert.equal(await bar.getByRole('link', { name: 'info@example.com' }).isVisible(), false);
        assert.equal(await bar.getByRole('link', { name: '+234 800 000 0000' }).isVisible(), false);

        for (const target of [bar.getByRole('link', { name: 'yo', exact: true }), bar.getByRole('button'), bar.getByRole('link', { name: /Instagram/ }), bar.getByRole('link', { name: /Facebook/ }), bar.getByRole('link', { name: /^X,/ })]) {
            const box = await target.boundingBox();
            assert.ok(box && box.x >= 0 && box.x + box.width <= PHONE.width, 'an item is cut off by the screen');
        }

        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        assert.ok(overflow <= 0, `the page scrolls sideways by ${overflow}px`);
        await context.close();
    });

    it('moves to the same page in Yoruba and says so', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });

        await topbar(page).getByRole('link', { name: 'yo', exact: true }).click();
        await page.waitForURL('**/yo');

        assert.equal(await page.evaluate(() => document.documentElement.lang), 'yo');
        assert.equal(await topbar(page).getByRole('link', { name: 'yo', exact: true }).getAttribute('aria-current'), 'true');
        assert.equal(await topbar(page).getByRole('list', { name: 'Èdè' }).count(), 1);
        await context.close();
    });

    it('switches the theme from the bar', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, colorScheme: 'dark' });

        await topbar(page).getByRole('button').click();

        assert.equal(await page.evaluate(() => document.documentElement.dataset.theme), 'light');
        await context.close();
    });

    it('can be reached in order by keyboard, with a visible focus ring', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const order = [];

        for (let step = 0; step < 8; step++) {
            await page.keyboard.press('Tab');
            order.push(await page.evaluate(() => {
                const element = document.activeElement;

                return `${element.textContent.trim() || element.getAttribute('aria-label')}|${getComputedStyle(element).outlineWidth}`;
            }));
        }

        assert.deepEqual(order.map((entry) => entry.split('|')[0]), ['en', 'yo', 'Switch to the dark theme', 'info@example.com', '+234 800 000 0000', 'Instagram, opens in a new tab', 'Facebook, opens in a new tab', 'X, opens in a new tab']);
        assert.ok(order.every((entry) => entry.endsWith('|2px')), order.join(' / '));
        await context.close();
    });

    it('breaks no accessibility rule in either theme, on a desktop or a phone', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme });

                assert.deepEqual(await accessibilityIssues(page), [], `${colorScheme}, ${viewport.width}px`);
                await context.close();
            }
        }
    });
});
