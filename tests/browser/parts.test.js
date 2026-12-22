import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

const blocks = (page) => page.locator('#parts-title').locator('xpath=ancestor::section').locator('article');
const reach = (page) => page.locator('#parts-title').evaluate((element) => element.scrollIntoView({ block: 'start' }));

describe('the pageant in three parts', () => {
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

    it('alternates the photograph and the tinted panel, with the numerals 01, 02 and 03', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const sides = await blocks(page).evaluateAll((articles) => articles.map((article) => {
            const photo = article.querySelector('img').getBoundingClientRect();
            const panel = article.querySelector('p[aria-hidden]').getBoundingClientRect();

            return [photo.left < panel.left ? 'photo first' : 'panel first', article.querySelector('p[aria-hidden]').textContent.trim()];
        }));

        assert.deepEqual(sides, [['photo first', '01'], ['panel first', '02'], ['photo first', '03']]);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('brings each part in when scrolled to, and shows all of it without motion or scripts', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const hidden = () => page.locator('#parts-title').locator('xpath=ancestor::section').locator('[data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);

        assert.ok((await hidden()) > 0, 'it showed before it was reached');
        await reach(page);
        await page.waitForFunction(() => document.querySelector('#parts-title').getBoundingClientRect().top < 5, null, { timeout: 15000 });
        await context.close();

        for (const options of [{ reducedMotion: 'reduce' }, { javaScriptEnabled: false }]) {
            const calm = await openPage(browser, '/en', { viewport: DESKTOP, ...options });

            assert.equal(await calm.page.locator('#parts-title').locator('xpath=ancestor::section').locator('[data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length), 0, JSON.stringify(options));
            await calm.context.close();
        }
    });

    it('slides each photograph in from its own edge, settles the image, and never scrolls sideways while doing so', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const second = blocks(page).nth(1);
        const photo = second.locator('[data-scroll=glide-right]');
        const picture = photo.locator('img');
        const fits = () => page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth);

        await second.evaluate((element) => element.scrollIntoView({ block: 'center' }));
        await page.waitForTimeout(250);
        assert.equal(await fits(), true, 'the page scrolled sideways during the slide');
        assert.ok((await photo.boundingBox()).x > DESKTOP.width * 0.6, 'the photograph did not start at the right edge');

        await page.waitForFunction(() => getComputedStyle(document.querySelectorAll('article img')[1]).transform === 'none', null, { timeout: 6000 });
        const box = await photo.boundingBox();
        assert.ok(Math.abs(box.x + box.width - DESKTOP.width) < 2, 'the photograph did not come to rest at the right edge');
        assert.equal(await picture.evaluate((image) => getComputedStyle(image).opacity), '1');
        await context.close();
    });

    it('stacks every photograph over its words on a phone, without scrolling sideways', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE, reducedMotion: 'reduce' });
        const stacked = await blocks(page).evaluateAll((articles) => articles.every((article) => article.querySelector('img').getBoundingClientRect().bottom <= article.querySelector('h3').getBoundingClientRect().top));

        assert.equal(stacked, true);
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
        await context.close();
    });

    it('breaks no accessibility rule, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme, reducedMotion: 'reduce' });

                await reach(page);
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                await context.close();
            }
        }
    });
});
