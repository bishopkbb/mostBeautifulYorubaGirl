import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { launch, openPage, startServer } from './server.js';

const DESKTOP = { width: 1440, height: 900 };
const PHONE = { width: 390, height: 800 };
const file = (name, type) => ({ name, mimeType: type, buffer: Buffer.from('x') });

const born = (years, days = 0) => {
    const day = new Date();

    day.setFullYear(day.getFullYear() - years);
    day.setDate(day.getDate() + days);

    return day.toISOString().slice(0, 10);
};

const fillValid = async (page, overrides = {}) => {
    const values = { name: 'Ada Obi', email: 'ada@example.com', phone: '+234 806 398 3721', password: 'a long sentence works', confirm: 'a long sentence works', dob: born(22), bio: 'I love Yoruba songs and stories.', ...overrides };

    await page.fill('#apply-name', values.name);
    await page.fill('#apply-email', values.email);
    await page.fill('#apply-phone', values.phone);
    await page.check('#apply-same');
    await page.fill('#apply-password', values.password);
    await page.fill('#apply-confirm', values.confirm);
    await page.fill('#apply-dob', values.dob);
    await page.selectOption('#apply-state', 'oyo');
    await page.fill('#apply-bio', values.bio);
    await page.selectOption('#apply-idkind', 'passport');
    await page.setInputFiles('#apply-idfile', file('id.pdf', 'application/pdf'));
    await page.setInputFiles('#apply-photo', file('me.jpg', 'image/jpeg'));
    for (const id of ['d1', 'd2', 'd3', 'd4', 'd5']) {
        await page.check(`#apply-${id}`);
    }
};

describe('apply and sign-in forms', () => {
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

    it('marks every missing field of the application, says how many, and puts the cursor on the first', async () => {
        const { page, context } = await openPage(browser, '/en/account/register', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.getByRole('button', { name: 'Review and submit' }).click();

        assert.match(await page.getByRole('alert').textContent(), /Please check the 17 fields marked below\./);
        assert.equal(await page.locator('[data-error-for]:visible').count(), 17);
        assert.equal(await page.evaluate(() => document.activeElement.id), 'apply-name');
        assert.equal(await page.locator('#apply-whatsapp').getAttribute('aria-invalid'), 'true');
        assert.equal(await page.locator('#apply-phone-error').textContent(), 'Please fill in this field.');
        assert.equal(await page.locator('#apply-d4-error').textContent(), 'Please tick this box to continue.');
        assert.equal(await page.locator('#apply-idfile-error').textContent(), 'Please choose a file.');
        await context.close();
    });

    it('checks the numbers, the password and the age, each with its own words', async () => {
        const { page, context } = await openPage(browser, '/en/account/register', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await fillValid(page, { phone: '12ab', password: 'short', confirm: 'different', dob: born(17, 1) });
        await page.getByRole('button', { name: 'Review and submit' }).click();

        assert.match(await page.locator('#apply-phone-error').textContent(), /7 to 15 digits/);
        assert.match(await page.locator('#apply-password-error').textContent(), /at least 10 characters/);
        assert.match(await page.locator('#apply-confirm-error').textContent(), /not the same/);
        assert.match(await page.locator('#apply-dob-error').textContent(), /at least 18/);

        await page.fill('#apply-dob', born(29));
        await page.getByRole('button', { name: 'Review and submit' }).click();
        assert.match(await page.locator('#apply-dob-error').textContent(), /upper age is 28/);

        await page.fill('#apply-dob', born(18));
        await page.getByRole('button', { name: 'Review and submit' }).click();
        assert.equal(await page.locator('#apply-dob-error').isVisible(), false);

        await page.fill('#apply-dob', born(28));
        await page.getByRole('button', { name: 'Review and submit' }).click();
        assert.equal(await page.locator('#apply-dob-error').isVisible(), false);
        await context.close();
    });

    it('copies the phone number into the WhatsApp number when they are the same, and follows it as it is typed', async () => {
        const { page, context } = await openPage(browser, '/en/account/register', { viewport: PHONE, reducedMotion: 'reduce' });

        await page.fill('#apply-phone', '08063983721');
        await page.check('#apply-same');
        assert.equal(await page.inputValue('#apply-whatsapp'), '08063983721');
        assert.equal(await page.locator('#apply-whatsapp').getAttribute('readonly'), '');

        await page.fill('#apply-phone', '08011112222');
        assert.equal(await page.inputValue('#apply-whatsapp'), '08011112222');

        await page.uncheck('#apply-same');
        await page.fill('#apply-whatsapp', '08099998888');
        assert.equal(await page.inputValue('#apply-whatsapp'), '08099998888');
        await context.close();
    });

    it('shows and hides the password on request', async () => {
        const { page, context } = await openPage(browser, '/en/account/register', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.fill('#apply-password', 'a long sentence works');
        await page.getByRole('button', { name: 'Show' }).click();
        assert.equal(await page.locator('#apply-password').getAttribute('type'), 'text');
        await page.getByRole('button', { name: 'Hide' }).click();
        assert.equal(await page.locator('#apply-password').getAttribute('type'), 'password');
        await context.close();
    });

    it('accepts a complete application, and says plainly that nothing was sent or kept', async () => {
        const { page, context } = await openPage(browser, '/en/account/register', { viewport: PHONE, reducedMotion: 'reduce' });
        const requests = [];

        page.on('request', (request) => requests.push(request.method()));
        await fillValid(page);
        await page.getByRole('button', { name: 'Review and submit' }).click();

        const notice = page.getByRole('status');

        await notice.waitFor();
        assert.match(await notice.textContent(), /Applications are not sent from this page yet, and nothing you typed has been saved\./);
        assert.equal(await page.getByRole('alert').isVisible(), false);
        assert.equal(requests.filter((method) => method !== 'GET').length, 0);
        await context.close();
    });

    it('checks the sign-in form and, when it is right, says that signing in opens with the accounts', async () => {
        const { page, context } = await openPage(browser, '/en/account/login', { viewport: DESKTOP, reducedMotion: 'reduce' });

        await page.getByRole('button', { name: 'Sign in' }).click();
        assert.equal(await page.locator('[data-error-for]:visible').count(), 2);
        assert.equal(await page.evaluate(() => document.activeElement.id), 'login-email');

        await page.fill('#login-email', 'ada@example.com');
        await page.fill('#login-password', 'a long sentence works');
        await page.getByRole('button', { name: 'Sign in' }).click();
        await page.getByRole('status').waitFor();
        assert.match(await page.getByRole('status').textContent(), /Signing in opens when the accounts do/);
        await context.close();
    });

    it('shows no form to a visitor without scripts, and says what to do instead', async () => {
        const { page, context } = await openPage(browser, '/en/account/register', { viewport: DESKTOP, javaScriptEnabled: false });

        assert.equal(await page.locator('form').isVisible(), false);
        assert.match(await page.locator('main').textContent(), /needs scripts/);
        await context.close();
    });
});
