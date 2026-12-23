<?php

use function Pest\Laravel\get;

it('serves the apply and the sign-in pages in both languages, never cached or shared', function (string $path) {
    $response = get($path)->assertOk();
    $cache = (string) $response->headers->get('Cache-Control');

    expect($cache)->toContain('no-store')->toContain('private');
    expect($cache)->not->toContain('public');
    expect(substr_count((string) $response->getContent(), '<h1'))->toBe(1);
})->with(['/en/account/register', '/yo/account/register', '/en/account/login', '/yo/account/login']);

it('asks for the phone number and the WhatsApp number, both required, and offers to use one number for both', function () {
    $html = (string) get('/en/account/register')->getContent();

    expect($html)->toMatch('/<input id="apply-phone" name="phone" type="tel"[^>]*required data-rule="required phone"/');
    expect($html)->toMatch('/<input id="apply-whatsapp" name="whatsapp" type="tel"[^>]*required data-rule="required phone"/');
    expect($html)->toContain('Same as my phone number')->toContain('id="apply-same"');
    expect($html)->toContain('Phone number')->toContain('WhatsApp number');
});

it('collects what the owner decided is needed: the account, the person, the documents and the declarations', function () {
    $html = (string) get('/en/account/register')->getContent();

    foreach (['apply-name', 'apply-email', 'apply-phone', 'apply-whatsapp', 'apply-password', 'apply-confirm', 'apply-dob', 'apply-state', 'apply-bio', 'apply-idkind', 'apply-idfile', 'apply-photo', 'apply-photos', 'apply-d1', 'apply-d2', 'apply-d3', 'apply-d4', 'apply-d5'] as $id) {
        expect($html)->toContain('id="'.$id.'"');
    }
    foreach (['apply-name', 'apply-email', 'apply-phone', 'apply-whatsapp', 'apply-password', 'apply-confirm', 'apply-dob', 'apply-state', 'apply-bio', 'apply-idkind', 'apply-idfile', 'apply-photo', 'apply-d1', 'apply-d2', 'apply-d3', 'apply-d4', 'apply-d5'] as $id) {
        expect($html)->toMatch('/id="'.$id.'"[^>]*required data-rule="required/');
    }
    expect($html)->toMatch('/id="apply-password" name="password" type="password" autocomplete="new-password"/');
    expect($html)->toContain('At least 10 characters');
    expect(substr_count($html, 'data-error-for='))->toBe(17);
});

it('offers the states of the pageant and a way to name another Yoruba-speaking state', function () {
    $html = (string) get('/en/account/register')->getContent();
    $select = explode('</select>', explode('id="apply-state"', $html)[1])[0];

    foreach (['Lagos', 'Ogun', 'Oyo', 'Osun', 'Ondo', 'Ekiti', 'Kwara', 'Kogi', 'Another Yoruba-speaking state'] as $state) {
        expect($select)->toContain($state);
    }
    expect(strpos($select, 'Kwara'))->toBeLessThan((int) strpos($select, 'Kogi'));
    expect(strpos($select, 'Kogi'))->toBeLessThan((int) strpos($select, 'Another Yoruba-speaking state'));
    foreach (['Kogi'] as $state) {
        expect($select)->toContain($state);
    }
});

it('says it is a preview, takes no data to a server and leaves its eligibility to the rules', function () {
    $html = (string) get('/en/account/register')->getContent();

    expect($html)->not->toContain('action=');
    expect($html)->not->toContain('method=');
    expect($html)->toMatch('/<form x-data="accountForm" hidden x-bind:hidden="waiting"/');
    expect(strip_tags($html))->toContain('Applications are not sent from this page yet, and nothing you typed has been saved.');
    foreach (['You are between 18 and 28 years old', 'You are not married', 'secondary school certificate', 'up to two representatives'] as $rule) {
        expect($html)->toContain($rule);
    }
    expect($html)->toContain('href="'.url('/en/edition').'"')->toContain('href="'.url('/en/account/login').'"');
});

it('tells the deletion period of the identity document, as decided', function () {
    expect(strip_tags((string) get('/en/account/register')->getContent()))->toContain('deleted 90 days after the decision on your application');
});

it('links the rules, the terms and the privacy policy from the consent, each in a new tab', function () {
    $html = (string) get('/en/account/register')->getContent();
    $consent = explode('</p>', explode('id="apply-d4-links"', $html)[1])[0];

    foreach (['/en/rules', '/en/terms', '/en/privacy'] as $path) {
        expect($consent)->toContain('href="'.url($path).'"');
    }
    expect(substr_count($consent, 'target="_blank" rel="noopener"'))->toBe(3);
});

it('has a sign-in form with the email, the password, a remember choice that says how long, and the way to apply', function () {
    $html = (string) get('/en/account/login')->getContent();

    expect($html)->toContain('id="login-email"')->toContain('autocomplete="current-password"')->toContain('Keep me signed in on this device for up to 14 days');
    expect($html)->toContain('href="'.url('/en/account/register').'"')->toContain('href="'.url('/en/contact').'"');
    expect($html)->not->toContain('action=');
    expect($html)->not->toContain('method=');
});

it('links Apply and Login under the language of the page', function () {
    $yoruba = (string) get('/yo')->getContent();

    expect($yoruba)->toContain('href="'.url('/yo/account/register').'"')->toContain('href="'.url('/yo/account/login').'"');
    expect($yoruba)->not->toContain('href="'.url('/account/register').'"');
});

it('speaks Yoruba on both pages', function () {
    $apply = strip_tags((string) get('/yo/account/register')->getContent());
    $login = strip_tags((string) get('/yo/account/login')->getContent());

    expect($apply)->toContain('Nọ́mbà WhatsApp')->toContain('Nọ́mbà fóònù')->toContain('Àkọọ́lẹ̀ rẹ')->toContain('Yẹ̀ ẹ́ wò kí o sì fi ránṣẹ́');
    expect($login)->toContain('Káàbọ̀ padà')->toContain('Wọlé');
});
