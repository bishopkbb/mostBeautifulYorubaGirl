import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const track = (page) => page.locator('#testimonial-track');
const current = (page) => page.locator('[x-ref=dots] [aria-current]').getAttribute('data-position');
const reach = (page) => page.locator('#testimonials-title').evaluate((element) => element.scrollIntoView({ block: 'start' }));
const settled = (page, position) => page.waitForFunction((index) => {
    const row = document.querySelector('#testimonial-track');

    return Math.abs(row.scrollLeft - index * row.clientWidth) < 2 && document.querySelector('[x-ref=dots] [aria-current]')?.dataset.position === String(index);
}, position, { timeout: 4000 });

describe('testimonials', () => {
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

    it('moves with the arrows, wraps round at both ends, and the dots follow', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });

        await reach(page);
        assert.equal(await current(page), '0');
        await page.getByRole('button', { name: 'Next testimonial' }).click();
        await settled(page, 1);
        await page.getByRole('button', { name: 'Next testimonial' }).click();
        await settled(page, 2);
        await page.getByRole('button', { name: 'Next testimonial' }).click();
        await settled(page, 0);
        await page.getByRole('button', { name: 'Previous testimonial' }).click();
        await settled(page, 2);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('jumps with the dots and with the left and right keys, and never moves by itself', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });

        await reach(page);
        await page.getByRole('button', { name: 'Show testimonial 3' }).click();
        await settled(page, 2);
        await track(page).focus();
        await page.keyboard.press('ArrowLeft');
        await settled(page, 1);
        await page.keyboard.press('ArrowRight');
        await settled(page, 2);

        await page.waitForTimeout(6500);
        assert.equal(await current(page), '2', 'it moved without being asked');
        await context.close();
    });

    it('swipes on a phone: the dots follow the finger, and the arrows give way to the dots', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE });

        await reach(page);
        assert.equal(await page.getByRole('button', { name: 'Next testimonial' }).isVisible(), false);
        await track(page).evaluate((row) => row.scrollTo({ left: row.clientWidth * 1, behavior: 'instant' }));
        await settled(page, 1);
        await context.close();
    });

    it('shows the slide at once without motion or scripts, and in Yoruba', async () => {
        for (const [path, options] of [['/en', { reducedMotion: 'reduce' }], ['/en', { javaScriptEnabled: false }], ['/yo', { reducedMotion: 'reduce' }]]) {
            const { page, context } = await openPage(browser, path, { viewport: DESKTOP, ...options });
            const hidden = await page.locator('#testimonials-title').locator('xpath=ancestor::section').locator('[data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);

            assert.equal(hidden, 0, `${path} ${JSON.stringify(options)}`);
            await context.close();
        }
    });

    it('breaks no accessibility rule, and does not scroll sideways, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme, reducedMotion: 'reduce' });

                await reach(page);
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
                await context.close();
            }
        }
    });
});
