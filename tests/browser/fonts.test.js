import assert from 'node:assert/strict';
import { after, before, describe, it } from 'node:test';
import { base, launch, openPage, startServer } from './server.js';

// Yoruba letters with their dots and tone marks, the naira sign and plain English.
const SPECIMEN = 'Ẹ̀ṣọ́ ọmọ Yorùbá ₦5,000 ẹ̀ṣẹ̀ Ọ̀yọ́ Èkó Àbújá ìmọ́lẹ̀ The Most Beautiful';

describe('fonts', () => {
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

    for (const [name, family] of [['sans', 'Montserrat'], ['serif', 'Noto Serif Display']]) {
        it(`draws every Yoruba letter, tone mark and the naira sign with ${family}, never a system font`, async () => {
            const { page, context } = await openPage(browser, '/yo');

            // The style API is allowed by the content policy, an inline style attribute is not.
            await page.evaluate(([text, variable]) => {
                const paragraph = document.createElement('p');
                paragraph.id = 'specimen';
                paragraph.textContent = text;
                paragraph.style.fontFamily = `var(${variable})`;
                document.body.append(paragraph);
            }, [SPECIMEN, `--font-${name}`]);
            await page.evaluate(async (text) => {
                await document.fonts.load('16px "Montserrat Variable"', text);
                await document.fonts.load('16px "Noto Serif Display Variable"', text);
                await document.fonts.ready;
            }, SPECIMEN);

            const client = await context.newCDPSession(page);
            await client.send('DOM.enable');
            await client.send('CSS.enable');
            const { root } = await client.send('DOM.getDocument');
            const { nodeId } = await client.send('DOM.querySelector', { nodeId: root.nodeId, selector: '#specimen' });
            const { fonts } = await client.send('CSS.getPlatformFontsForNode', { nodeId });

            assert.ok(fonts.length > 0, 'no font was reported');
            for (const font of fonts) {
                assert.equal(font.isCustomFont, true, `${font.familyName} is a system font`);
                assert.match(font.familyName, new RegExp(family), `drawn with ${font.familyName}`);
            }
            await context.close();
        });
    }

    it('loads fonts from our own site only', async () => {
        const context = await browser.newContext();
        const page = await context.newPage();
        const requested = [];
        page.on('request', (request) => requested.push(request.url()));
        await page.goto(`${base}/yo`, { waitUntil: 'domcontentloaded' });

        await page.evaluate(async () => {
            const paragraph = document.createElement('p');
            paragraph.textContent = 'ṣ ₦ ẹ̀';
            paragraph.style.fontFamily = 'var(--font-serif)';
            document.body.append(paragraph);
            await document.fonts.load('16px "Noto Serif Display Variable"', 'ṣ ₦ ẹ̀');
        });

        const fontFiles = requested.filter((url) => url.endsWith('.woff2'));
        assert.ok(fontFiles.length > 0, 'no font file was requested');
        assert.ok(fontFiles.every((url) => url.startsWith('http://127.0.0.1:8123/')), fontFiles.join(', '));
        await context.close();
    });
});
