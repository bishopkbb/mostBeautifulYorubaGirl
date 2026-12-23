import assert from 'node:assert/strict';
import { existsSync } from 'node:fs';
import { after, before, describe, it } from 'node:test';
import { accessibilityIssues, base, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const SHORT = { width: 1280, height: 720 };
const PHONE = { width: 390, height: 800 };
const HAS_VIDEO = existsSync('public/media/hero.mp4');

const words = (page) => page.locator('[data-reveal]');
const video = (page) => page.locator('section video');
const pause = (page) => page.getByRole('button', { name: /background video/ });
const opacities = (page) => words(page).evaluateAll((elements) => elements.map((element) => Number(getComputedStyle(element).opacity)));
const all = (values, expected) => values.length > 0 && values.every((value) => value === expected);

describe('hero', () => {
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

    it('fills the screen with the video and offers the two buttons, which fade in, under a two-line heading', async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });

        const heading = (await page.locator('h1').textContent()).replace(/\s+/g, ' ').trim();
        assert.equal(heading, 'The Most Beautiful Yoruba Girl Rooted in culture. Crowned in glory.');
        assert.equal(await page.locator('h1').isVisible(), true);
        assert.ok((await page.locator('section').first().boundingBox()).height >= DESKTOP.height, 'the hero is shorter than the screen');

        await page.waitForFunction(() => [...document.querySelectorAll('[data-reveal]')].every((element) => getComputedStyle(element).opacity === '1'), null, { timeout: 5000 });
        assert.equal(await page.getByRole('link', { name: 'Register now' }).last().getAttribute('href'), `${base}/en/account/register`);
        assert.equal(await page.getByRole('link', { name: 'Meet the contestants' }).getAttribute('href'), `${base}/en/contestants`);
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('moves the filled look between the two buttons as the pointer or the keyboard moves, so one is always filled', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        await page.waitForTimeout(1800);
        const register = page.getByRole('link', { name: 'Register now' }).last();
        const contestants = page.getByRole('link', { name: 'Meet the contestants' });
        const filled = async () => {
            await page.waitForTimeout(500);

            return Promise.all([register, contestants].map((link) => link.evaluate((element) => getComputedStyle(element, '::before').opacity)));
        };

        await page.mouse.move(5, 400);
        assert.deepEqual(await filled(), ['1', '0'], 'at rest');

        await contestants.hover();
        assert.deepEqual(await filled(), ['0', '1'], 'pointing at Meet the contestants');

        await register.hover();
        assert.deepEqual(await filled(), ['1', '0'], 'pointing at Register now');

        await page.mouse.move(5, 400);
        await contestants.focus();
        await page.keyboard.press('Shift+Tab');
        await page.keyboard.press('Tab');
        assert.deepEqual(await filled(), ['0', '1'], 'focusing Meet the contestants by keyboard');
        await context.close();
    });

    it('keeps the buttons on screen, low and centred, on a desktop and a phone', async () => {
        for (const viewport of [DESKTOP, SHORT, PHONE]) {
            const { page, context } = await openPage(browser, '/en', { viewport });
            const first = await page.getByRole('link', { name: 'Register now' }).last().boundingBox();
            const second = await page.getByRole('link', { name: 'Meet the contestants' }).boundingBox();
            const middle = (first.x + second.x + second.width) / 2;

            assert.ok(Math.max(first.y + first.height, second.y + second.height) <= viewport.height - 16, `the buttons run off a ${viewport.height}px screen`);
            assert.ok(first.y > viewport.height * 0.5, 'the buttons are not in the lower half');
            assert.ok(Math.abs(middle - viewport.width / 2) < 30, 'the buttons are not centred');
            await context.close();
        }
    });

    it('shows the buttons at once, and no video, to a visitor who prefers less motion', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, reducedMotion: 'reduce' });
        await page.waitForTimeout(300);

        assert.ok(all(await opacities(page), 1), 'the buttons are not visible');
        assert.equal(await video(page).getAttribute('src'), null);
        assert.equal(await pause(page).isVisible(), false);
        await context.close();
    });

    it('plays the video on a phone too, filling the screen, with the buttons still on screen', { skip: !HAS_VIDEO && 'the video file is not on this machine' }, async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE });

        await page.waitForFunction(() => document.querySelector('section video')?.currentTime > 0, null, { timeout: 30000 });
        await page.waitForTimeout(2500);
        assert.ok(all(await opacities(page), 1), 'the buttons are not visible');
        assert.equal(await pause(page).isVisible(), true);
        const box = await video(page).boundingBox();
        assert.ok(box.width >= PHONE.width - 1 && box.height >= PHONE.height - 1, 'the video does not fill the screen');
        assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true);
        await context.close();
    });

    it('shows only the poster and the buttons on a phone that saves data or asks for less motion', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: PHONE, reducedMotion: 'reduce' });
        await page.waitForTimeout(1500);

        assert.ok(all(await opacities(page), 1), 'the buttons are not visible');
        assert.equal(await video(page).getAttribute('src'), null);
        assert.equal(await pause(page).isVisible(), false);
        assert.equal(await page.locator('section img').first().isVisible(), true);
        await context.close();
    });

    it('shows the buttons when scripts are off', async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP, javaScriptEnabled: false });

        assert.ok(all(await opacities(page), 1), 'the buttons are not visible');
        await context.close();
    });

    it('shows the buttons anyway when the script fails to load', async () => {
        const context = await browser.newContext({ viewport: DESKTOP });
        await context.route('**/*.js', (route) => route.abort());
        const page = await context.newPage();
        await page.goto(`${base}/en`, { waitUntil: 'domcontentloaded' });

        assert.ok(all(await opacities(page), 0), 'the buttons should wait for the script');
        await page.waitForTimeout(3200);
        assert.ok(all(await opacities(page), 1), 'the buttons are not visible');
        await context.close();
    });

    it('names the pageant in Yoruba, with the dotted letters and tone marks, and the buttons too', async () => {
        const { page, context } = await openPage(browser, '/yo', { viewport: DESKTOP });

        assert.equal((await page.locator('h1').textContent()).replace(/\s+/g, ' ').trim(), 'Ọmọbìnrin Yorùbá Tó Lẹ́wà Jùlọ Gbòǹgbò nínú àṣà. Adé nínú ògo.');
        assert.equal(await page.getByRole('link', { name: 'Pàdé àwọn olùdíje' }).isVisible(), true);
        await context.close();
    });

    it('breaks no accessibility rule, on a desktop and a phone, in both themes', async () => {
        for (const colorScheme of ['dark', 'light']) {
            for (const viewport of [DESKTOP, PHONE]) {
                const { page, context } = await openPage(browser, '/en', { viewport, colorScheme });
                await page.waitForTimeout(1800);

                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${viewport.width}px`);
                await context.close();
            }
        }
    });

    it('plays silently on a desktop, and can be paused and played', { skip: !HAS_VIDEO && 'the video file is not on this machine' }, async () => {
        const { page, context, problems } = await openPage(browser, '/en', { viewport: DESKTOP });

        await page.waitForFunction(() => document.querySelector('section video')?.currentTime > 0.5, null, { timeout: 15000 });
        assert.equal(await video(page).evaluate((element) => element.muted && element.loop), true);

        await pause(page).click();
        assert.equal(await video(page).evaluate((element) => element.paused), true);
        assert.equal(await pause(page).getAttribute('aria-label'), 'Play the background video');

        await pause(page).click();
        await page.waitForFunction(() => !document.querySelector('section video').paused);
        await page.waitForFunction(() => document.querySelector('section video').closest('section').querySelector('button[aria-label="Pause the background video"]'));
        assert.equal(await pause(page).getAttribute('aria-label'), 'Pause the background video');
        assert.deepEqual(problems, []);
        await context.close();
    });

    it('is silent until the visitor turns the sound on, and can turn it off again', { skip: !HAS_VIDEO && 'the video file is not on this machine' }, async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const sound = page.getByRole('button', { name: /video sound/ });
        const muted = () => video(page).evaluate((element) => element.muted);

        await page.waitForFunction(() => document.querySelector('section video')?.currentTime > 0.5, null, { timeout: 15000 });
        assert.equal(await muted(), true, 'it started with sound');
        assert.equal(await sound.getAttribute('aria-label'), 'Turn the video sound on');

        await sound.click();
        assert.equal(await muted(), false);
        assert.equal(await sound.getAttribute('aria-label'), 'Turn the video sound off');

        await sound.click();
        assert.equal(await muted(), true);
        assert.equal(await sound.getAttribute('aria-label'), 'Turn the video sound on');
        await context.close();
    });

    it('stops playing when scrolled out of sight, resumes if the visitor did not pause it, and stays paused if they did', { skip: !HAS_VIDEO && 'the video file is not on this machine' }, async () => {
        const { page, context } = await openPage(browser, '/en', { viewport: DESKTOP });
        const scroll = async (y) => {
            await page.evaluate((top) => window.scrollTo(0, top), y);
            await page.waitForTimeout(700);
        };
        const paused = () => video(page).evaluate((element) => element.paused);

        await page.waitForFunction(() => document.querySelector('section video')?.currentTime > 0.5, null, { timeout: 15000 });

        await scroll(1500);
        assert.equal(await paused(), true, 'it kept playing out of sight');
        await scroll(0);
        assert.equal(await paused(), false, 'it did not resume');

        await pause(page).click();
        await scroll(1500);
        await scroll(0);
        assert.equal(await paused(), true, 'it restarted although the visitor paused it');
        await context.close();
    });
});
