import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

/** An address that does not exist, to see the page shown for it as every other page is seen. */
const MISSING = 'this-page-does-not-exist';

/** Every inner page. Add a page here when it is built and it gets every check below. */
const PAGES = ['about', 'rules', 'archive', 'contestants', 'tickets', 'gallery', 'blog', 'business', 'services', 'contact', 'privacy', 'terms', 'account/register', 'account/login', MISSING];
const WIDTHS = [320, 390, 768, 1024, 1440, 2560];

describe('inner pages', () => {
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

    for (const slug of PAGES) {
        describe(`/${slug}`, () => {
            it('shows its one heading, and breaks no accessibility rule, on a desktop and a phone, in both themes and languages', async () => {
                for (const colorScheme of ['dark', 'light']) {
                    for (const [locale, width] of [['en', 1440], ['yo', 390]]) {
                        const { page, context, problems } = await openPage(browser, `/${locale}/${slug}`, { viewport: { width, height: 800 }, colorScheme, reducedMotion: 'reduce' });

                        await page.waitForLoadState('load');
                        assert.equal(await page.getByRole('heading', { level: 1 }).count(), 1, `${locale} ${colorScheme}`);
                        assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${locale}, ${width}px`);
                        // The browser itself logs a 404 for the page that is meant to be missing.
                        assert.deepEqual(problems.filter((problem) => !(slug === MISSING && /status of 404/.test(problem))), [], `${locale} ${colorScheme}`);
                        await context.close();
                    }
                }
            });

            it('keeps every box and word on screen at every size, in both languages', async () => {
                for (const locale of ['en', 'yo']) {
                    for (const width of WIDTHS) {
                        const { page, context } = await openPage(browser, `/${locale}/${slug}`, { viewport: { width, height: 800 }, reducedMotion: 'reduce' });

                        await page.waitForLoadState('load');
                        await page.waitForTimeout(250);
                        const outside = await page.evaluate(() => {
                            const wide = window.innerWidth;

                            return [...document.querySelectorAll('body *')]
                                .filter((element) => {
                                    const box = element.getBoundingClientRect();

                                    return box.width > 0 && box.height > 0 && element.closest('.sr-only, [aria-hidden=true], svg') === null && (box.right > wide + 1 || box.left < -1);
                                })
                                .map((element) => `${element.tagName} ${(element.innerText ?? '').trim().slice(0, 30)}`)
                                .slice(0, 5);
                        });

                        assert.deepEqual(outside, [], `${locale} at ${width}px`);
                        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true, `${locale} at ${width}px`);
                        await context.close();
                    }
                }
            });

            it('keeps every link and button at least 24 by 24 pixels and shows the keyboard on every stop', async () => {
                const { page, context } = await openPage(browser, `/en/${slug}`, { viewport: { width: 390, height: 800 }, reducedMotion: 'reduce' });

                await page.waitForLoadState('load');
                const small = await page.evaluate(() => [...document.querySelectorAll('a, button')]
                    .filter((element) => {
                        const box = element.getBoundingClientRect();

                        return box.width > 0 && box.height > 0 && element.closest('[aria-hidden=true]') === null && (box.width < 24 || box.height < 24);
                    })
                    .map((element) => `${(element.innerText || element.getAttribute('aria-label') || '').trim().slice(0, 24)} ${Math.round(element.getBoundingClientRect().width)}x${Math.round(element.getBoundingClientRect().height)}`));

                assert.deepEqual(small, []);

                const lost = [];
                for (let step = 0; step < 80; step++) {
                    await page.keyboard.press('Tab');
                    const stop = await page.evaluate(() => {
                        const element = document.activeElement;

                        if (!element || element === document.body) {
                            return null;
                        }

                        const style = getComputedStyle(element);
                        const box = element.getBoundingClientRect();

                        return { name: (element.innerText || element.getAttribute('aria-label') || element.tagName).trim().slice(0, 30), seen: box.width > 0 && box.height > 0, marked: (style.outlineStyle !== 'none' && parseFloat(style.outlineWidth) > 0) || style.boxShadow !== 'none' };
                    });

                    if (stop === null) {
                        break;
                    }
                    if (stop.seen && !stop.marked) {
                        lost.push(stop.name);
                    }
                }

                assert.deepEqual(lost, []);
                await context.close();
            });

            it('shows all of its words at once without motion or scripts', async () => {
                for (const options of [{ reducedMotion: 'reduce' }, { javaScriptEnabled: false }]) {
                    const { page, context } = await openPage(browser, `/en/${slug}`, { viewport: { width: 1440, height: 800 }, ...options });
                    const hidden = await page.locator('main [data-scroll]').evaluateAll((elements) => elements.filter((element) => getComputedStyle(element).opacity !== '1').length);

                    assert.equal(hidden, 0, JSON.stringify(options));
                    await context.close();
                }
            });
        });
    }
});
