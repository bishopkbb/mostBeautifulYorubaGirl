import { spawn } from 'node:child_process';
import { chromium } from 'playwright-core';

const PORT = 8123;
export const base = `http://127.0.0.1:${PORT}`;

/** Starts the application on its own port and returns a function that stops it. */
export async function startServer() {
    // PHP's own server, started from the public folder as `artisan serve` does, so stopping it leaves no second process behind.
    const router = '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
    const server = spawn('php', ['-S', `127.0.0.1:${PORT}`, router], { cwd: 'public', stdio: 'ignore' });

    for (let attempt = 0; attempt < 50; attempt++) {
        try {
            if ((await fetch(`${base}/health`)).ok) {
                return () => server.kill();
            }
        } catch {
            // the server is not up yet
        }
        await new Promise((resolve) => setTimeout(resolve, 200));
    }

    server.kill();
    throw new Error('The application did not start');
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

    await page.goto(`${base}${path}`, { waitUntil: 'domcontentloaded' });

    return { context, page, problems };
}
