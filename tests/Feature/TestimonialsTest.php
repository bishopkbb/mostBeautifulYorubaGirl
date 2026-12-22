<?php

use function Pest\Laravel\get;

/** @return array<string, mixed> */
function quote(string $text, string $role = 'Guest', bool $sample = false): array
{
    return ['quote' => ['en' => $text, 'yo' => "$text yo"], 'role' => ['en' => $role, 'yo' => "$role yo"], 'placeholder' => $sample];
}

it('shows each quote with the role of the speaker, in the language of the page', function () {
    config(['site.testimonials' => [quote('First words', 'Parent'), quote('Second words', 'Guest')]]);

    get('/en')->assertSee('First words')->assertSee('Parent')->assertSee('Second words')->assertSee('id="testimonials-title"', false);
    get('/yo')->assertSee('First words yo')->assertSee('Ẹ̀rí Àwọn Ènìyàn');
});

it('numbers every slide for assistive tools and gives each dot its own label', function () {
    config(['site.testimonials' => [quote('A'), quote('B'), quote('C')]]);

    get('/en')->assertSee('aria-roledescription="carousel"', false)
        ->assertSee('Testimonial 2 of 3')->assertSee('Show testimonial 3')->assertSee('Previous testimonial')->assertSee('Next testimonial');
    get('/yo')->assertSee('Ẹ̀rí 2 nínú 3');
});

it('tags a sample quote as a sample and a confirmed one not at all', function () {
    config(['site.testimonials' => [quote('Words', sample: true)]]);
    get('/en')->assertSee('Sample quote');

    config(['site.testimonials' => [quote('Words', sample: false)]]);
    get('/en')->assertDontSee('Sample quote');
});

it('leaves the section out altogether when there is no quote', function () {
    config(['site.testimonials' => []]);

    get('/en')->assertOk()->assertDontSee('id="testimonials-title"', false);
});

it('names no one: every shipped quote carries a role and nothing else about the speaker', function () {
    foreach (config()->array('site.testimonials') as $entry) {
        expect(is_array($entry))->toBeTrue();
        expect(array_keys((array) $entry))->toBe(['quote', 'role', 'placeholder']);
    }
});
