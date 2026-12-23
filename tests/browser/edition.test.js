import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { after, afterEach, before, describe, it } from 'node:test';
import { accessibilityIssues, launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 800 };
const PHONE = { width: 390, height: 800 };

/** Runs a little PHP against the same database the test server uses. */
const php = (code) => execFileSync('php', ['artisan', 'tinker', '--execute', code], { env: { ...process.env, DB_DATABASE: 'mbyg_test', REDIS_DB: '9' }, encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] });

const seed = (slug, year, windows) => php(`
    $edition = App\\Models\\Edition::create(['slug' => '${slug}', 'name' => App\\Translation\\Translation::of('Browser Edition ${year}', 'Ìdíje Aṣàwárí ${year}'), 'year' => ${year}, 'status' => 'published']);
    $stage = App\\Models\\Stage::create(['edition_id' => $edition->id, 'kind' => 'auditions', 'name' => App\\Translation\\Translation::of('Browser Stage'), 'position' => 1]);
    foreach (${windows} as [$kind, $opens, $closes]) {
        App\\Models\\Window::create(['stage_id' => $stage->id, 'kind' => $kind, 'opens_at' => now()->addSeconds($opens), 'closes_at' => now()->addSeconds($closes)]);
    }
`);

const clear = (slug) => php(`
    $edition = App\\Models\\Edition::where('slug', '${slug}')->first();
    if ($edition) {
        $stages = App\\Models\\Stage::where('edition_id', $edition->id)->pluck('id');
        App\\Models\\Window::whereIn('stage_id', $stages)->delete();
        App\\Models\\Stage::whereIn('id', $stages)->delete();
        $edition->delete();
    }
`);

describe('edition page', () => {
    let stop;
    let browser;

    before(async () => {
        clear('browser-edition');
        clear('browser-soon');
        stop = await startServer();
        browser = await launch();
    });

    // A test that fails halfway must not leave its edition behind for the next one.
    afterEach(() => {
        clear('browser-edition');
        clear('browser-soon');
    });

    after(async () => {
        await browser?.close();
        stop?.();
        clear('browser-edition');
        clear('browser-soon');
    });

    it('shows each window in its own state, in order of opening, with a countdown only where there is something to wait for', async () => {
        seed('browser-edition', 2099, "[['ticket_sales', -432000, -86400], ['registration', -3600, 7200], ['voting', 86400, 172800]]");
        const { page, context, problems } = await openPage(browser, '/en/edition', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const cards = page.locator('[data-window-state]');

        assert.deepEqual(await cards.evaluateAll((items) => items.map((item) => item.dataset.windowState)), ['closed', 'open', 'scheduled']);
        assert.equal(await page.getByRole('heading', { name: 'Browser Edition 2099' }).isVisible(), true);
        assert.equal(await cards.nth(0).locator('[x-data=countdown]').count(), 0, 'a closed window counts down');
        assert.equal(await cards.nth(1).locator('[x-data=countdown]').count(), 1);
        assert.equal(await cards.nth(2).locator('[x-data=countdown]').count(), 1);
        assert.deepEqual(problems, []);
        await context.close();
        clear('browser-edition');
    });

    it('counts down by the server clock, one second at a time, even when the visitor clock is five years wrong', async () => {
        // Closes in 1 h 30 min 30 s: the two page loads, a second or two apart, cannot straddle an hour or a minute.
        seed('browser-edition', 2099, "[['registration', -3600, 5430]]");
        const right = await openPage(browser, '/en/edition', { viewport: DESKTOP, reducedMotion: 'reduce' });
        const wrong = await openPage(browser, '/en/edition', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await wrong.context.addInitScript(() => {
            const real = Date.now.bind(Date);
            Date.now = () => real() + 5 * 365 * 86400 * 1000;
        });
        await wrong.page.reload({ waitUntil: 'domcontentloaded' });

        const read = (page) => page.locator('[data-window-state=open] [x-text]').allTextContents();

        for (const { page } of [right, wrong]) {
            await page.waitForFunction(() => !document.querySelector('[data-window-state=open] [x-text=days]').textContent.includes('--'));
        }
        const [a, b] = await Promise.all([read(right.page), read(wrong.page)]);

        assert.equal(a[1], b[1], 'the hours differ');
        assert.equal(a[2], b[2], 'the minutes differ');

        await right.page.waitForTimeout(2200);
        assert.notEqual((await read(right.page))[3], a[3], 'the seconds did not move');
        await right.context.close();
        await wrong.context.close();
        clear('browser-edition');
    });

    it('refreshes itself a moment after a window opens and then shows it as open', async () => {
        seed('browser-soon', 2100, "[['voting', 7, 86400]]");
        const { page, context } = await openPage(browser, '/en/edition', { viewport: DESKTOP, reducedMotion: 'reduce' });
        let loads = 0;

        page.on('load', () => loads++);
        assert.equal(await page.locator('[data-window-state]').first().getAttribute('data-window-state'), 'scheduled');

        await page.waitForFunction(() => document.querySelector('[data-window-state]')?.dataset.windowState === 'open', null, { timeout: 30000 });
        assert.ok(loads >= 1, 'the page did not ask for itself again');
        assert.equal(await page.getByText('Open now').first().isVisible(), true);
        await context.close();
        clear('browser-soon');
    });

    it('says the next edition will be announced when there is none, in both languages', async () => {
        for (const [path, words] of [['/en/edition', 'The next edition will be announced soon'], ['/yo/edition', 'A ó kéde ìdíje tó kàn láìpẹ́']]) {
            const { page, context } = await openPage(browser, path, { viewport: DESKTOP, reducedMotion: 'reduce' });

            assert.equal(await page.getByRole('heading', { name: words }).isVisible(), true, path);
            await context.close();
        }
    });

    it('breaks no accessibility rule and never scrolls sideways, with and without data, on a phone and a desktop, in both themes', async () => {
        seed('browser-edition', 2099, "[['registration', -3600, 7200], ['voting', 86400, 172800], ['ticket_sales', -432000, -86400]]");

        for (const colorScheme of ['dark', 'light']) {
            for (const [path, viewport] of [['/en/edition', DESKTOP], ['/yo/edition', PHONE]]) {
                const { page, context } = await openPage(browser, path, { viewport, colorScheme, reducedMotion: 'reduce' });

                await page.waitForLoadState('load');
                assert.deepEqual(await accessibilityIssues(page, { overMedia: true }), [], `${colorScheme}, ${path}`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth), true, `${colorScheme}, ${path}`);
                await context.close();
            }
        }
        clear('browser-edition');
    });
});
