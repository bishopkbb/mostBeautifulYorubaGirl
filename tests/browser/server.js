import { spawn } from 'node:child_process';
import AxeBuilder from '@axe-core/playwright';
import { chromium } from 'playwright-core';

const PORT = 8123;
export const base = `http://127.0.0.1:${PORT}`;

/** Starts the application on its own port and returns a function that stops it. */
export async function startServer() {
    // PHP's own server, started from the public folder as `artisan serve` does, so stopping it leaves no second process behind.
    const router = '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
    // The same database and Redis slot as the PHP tests, so the health check passes wherever those do.
    const env = { ...process.env, DB_DATABASE: 'mbyg_test', REDIS_DB: '9' };
    const server = spawn('php', ['-S', `127.0.0.1:${PORT}`, router], { cwd: 'public', env, stdio: 'ignore' });
    let last = 'no answer';

    for (let attempt = 0; attempt < 50; attempt++) {
        try {
            const response = await fetch(`${base}/health`);
            if (response.ok) {
                return () => server.kill();
            }
            last = `${response.status} ${await response.text()}`;
        } catch (error) {
            last = String(error);
        }
        await new Promise((resolve) => setTimeout(resolve, 200));
    }

    server.kill();
    throw new Error(`The application did not start. Last answer from /health: ${last}`);
}

export const launch = () => chromium.launch({ channel: 'chrome' });

/** Opens a page in a fresh browser context and records anything the content policy or the page rejects. */
export async function openPage(browser, path, options = {}) {
    const context = await browser.newContext(options);
    const page = await context.newPage();
    const problems = [];

    page.on('console', (message) => {
        if (['error', 'warning'].includes(message.type())) {
            problems.push(message.text());
        }
    });
    page.on('pageerror', (error) => problems.push(error.message));

    // The development server now and then drops the very first request of a test; one more try is the honest answer to that.
    await page.goto(`${base}${path}`, { waitUntil: 'domcontentloaded' }).catch(() => page.goto(`${base}${path}`, { waitUntil: 'domcontentloaded' }));

    return { context, page, problems };
}

/**
 * The accessibility rules the page breaks, as short lines. Empty when the page is clean (D-64).
 * `overMedia` skips the colour contrast rule only: a scanner cannot see through a fixed bar to the hero or
 * video behind it, so it measures the page colour instead. That pair is pinned by the token test (on-media on scrim).
 */
export async function accessibilityIssues(page, { overMedia = false } = {}) {
    const builder = new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa']);
    const { violations } = await (overMedia ? builder.disableRules(['color-contrast']) : builder).analyze();

    return violations.map((violation) => `${violation.id}: ${violation.help} (${violation.nodes.length})`);
}
