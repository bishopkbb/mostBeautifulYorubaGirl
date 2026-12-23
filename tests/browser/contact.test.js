import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 900 };
const PHONE = { width: 390, height: 800 };

describe('contact form', () => {
    let stop;
    let browser;

    before(async () => {
        stop = await startServer();
        browser = await launch();
    });

    after(async () => {
        await browser?.close();
        await stop?.();
    });

    it('asks for each missing field, marks it, and puts the cursor on the first one', async () => {
        const { page, context } = await openPage(browser, '/en/contact', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.getByRole('button', { name: 'Open my email app' }).click();

        assert.equal(await page.getByRole('alert').isVisible(), true);
        for (const id of ['contact-name', 'contact-email', 'contact-message']) {
            assert.equal(await page.locator(`#${id}`).getAttribute('aria-invalid'), 'true', id);
            assert.equal(await page.locator(`#${id}-error`).isVisible(), true, id);
        }
        assert.equal(await page.evaluate(() => document.activeElement.id), 'contact-name');
        assert.equal(await page.locator('#contact-name-error').textContent(), 'Please fill in this field.');
        await context.close();
    });

    it('says what is wrong with an email address and with a message that is too short, and clears the marks once they are right', async () => {
        const { page, context } = await openPage(browser, '/en/contact', { viewport: PHONE, reducedMotion: 'reduce' });

        await page.fill('#contact-name', 'Ada');
        await page.fill('#contact-email', 'ada-at-example');
        await page.fill('#contact-message', 'Hi');
        await page.getByRole('button', { name: 'Open my email app' }).click();

        assert.match(await page.locator('#contact-email-error').textContent(), /full email address/);
        assert.match(await page.locator('#contact-message-error').textContent(), /at least ten characters/);
        assert.equal(await page.locator('#contact-name').getAttribute('aria-invalid'), 'false');
        assert.equal(await page.evaluate(() => document.activeElement.id), 'contact-email');

        await page.fill('#contact-email', 'ada@example.com');
        await page.fill('#contact-message', 'How can a brand take a stand at the finale?');
        await page.getByRole('button', { name: 'Open my email app' }).click();

        assert.equal(await page.getByRole('alert').isVisible(), false);
        assert.equal(await page.locator('[data-error]:visible').count(), 0);
        await context.close();
    });

    it('hands a valid enquiry to the email app, addressed to the pageant, with the topic, the message and the sender', async () => {
        const { page, context } = await openPage(browser, '/en/contact', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.selectOption('#contact-topic', 'sponsorship');
        await page.fill('#contact-name', 'Ada Obi');
        await page.fill('#contact-email', 'ada@example.com');
        await page.fill('#contact-message', 'We would like to sponsor the next finale.');
        await page.getByRole('button', { name: 'Open my email app' }).click();

        const link = await page.getByRole('link', { name: 'open it again here' });
        await link.waitFor();
        const href = await link.getAttribute('href');
        const url = new URL(href);

        assert.equal(url.protocol, 'mailto:');
        assert.equal(url.pathname, 'mostbeautifulyorubagirl@gmail.com');
        assert.equal(url.searchParams.get('subject'), 'MBYG website: Sponsorship');
        assert.equal(url.searchParams.get('body'), 'We would like to sponsor the next finale.\n\nAda Obi\nada@example.com');
        await context.close();
    });

    it('does not show the form to a visitor without scripts, who still has the email and the phone', async () => {
        const { page, context } = await openPage(browser, '/en/contact', { viewport: DESKTOP, javaScriptEnabled: false });

        assert.equal(await page.locator('form').isVisible(), false);
        assert.equal(await page.locator('main').getByRole('link', { name: 'mostbeautifulyorubagirl@gmail.com' }).isVisible(), true);
        assert.equal(await page.locator('main').getByRole('link', { name: '+234 806 398 3721' }).isVisible(), true);
        await context.close();
    });
});
