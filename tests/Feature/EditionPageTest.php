<?php

use App\Models\Edition;
use App\Models\Event;
use App\Models\Stage;
use App\Models\Window;
use App\Time\Dates;
use App\Translation\Translation;
use Carbon\CarbonImmutable;
use Database\Seeders\SampleEditionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Support\FakeClock;

use function Pest\Laravel\get;

uses(RefreshDatabase::class);

/** @param array<string, mixed> $overrides */
function pageEdition(array $overrides = []): Edition
{
    return Edition::create([...['slug' => 'e-'.Edition::count(), 'name' => Translation::of('Edition 2027', 'Ìdíje 2027'), 'year' => 2027, 'status' => 'published'], ...$overrides]);
}

function pageStage(Edition $edition, string $kind = 'auditions', int $position = 1, string $name = 'Auditions'): Stage
{
    return Stage::create(['edition_id' => $edition->id, 'kind' => $kind, 'name' => Translation::of($name), 'position' => $position]);
}

/** @param array<string, mixed> $overrides */
function pageWindow(Stage $stage, array $overrides = []): Window
{
    return Window::create([...['stage_id' => $stage->id, 'kind' => 'registration', 'opens_at' => '2027-03-01 08:00:00+00', 'closes_at' => '2027-03-10 18:00:00+00'], ...$overrides]);
}

it('says the next edition will be announced when none is published', function () {
    pageEdition(['status' => 'draft']);

    get('/en/edition')->assertOk()->assertSee('The next edition will be announced soon')->assertDontSee('data-target', false);
    get('/yo/edition')->assertOk()->assertSee('A ó kéde ìdíje tó kàn láìpẹ́');
});

it('shows only a published or live edition, the newest year first, and never a draft, closed or archived one', function () {
    pageEdition(['name' => Translation::of('Draft one'), 'year' => 2030, 'status' => 'draft']);
    pageEdition(['name' => Translation::of('Archived one'), 'year' => 2029, 'status' => 'archived']);
    pageEdition(['name' => Translation::of('Closed one'), 'year' => 2028, 'status' => 'closed']);
    pageEdition(['name' => Translation::of('Older live'), 'year' => 2026, 'status' => 'live']);
    pageEdition(['name' => Translation::of('Newest published'), 'year' => 2027, 'status' => 'published']);

    $html = (string) get('/en/edition')->assertOk()->getContent();

    expect($html)->toContain('Newest published');
    foreach (['Draft one', 'Archived one', 'Closed one', 'Older live'] as $hidden) {
        expect($html)->not->toContain($hidden);
    }
});

it('lists the stages in order, each with its events in Lagos time and its venue', function () {
    $edition = pageEdition(['starts_on' => '2027-06-01', 'ends_on' => '2027-11-18']);
    $second = pageStage($edition, 'finale', 2, 'The Finale');
    $first = pageStage($edition, 'auditions', 1, 'The Auditions');
    Event::create(['stage_id' => $second->id, 'name' => Translation::of('Finale night'), 'venue' => 'Grand Hall', 'starts_at' => '2027-11-18 13:00:00+00', 'ends_at' => '2027-11-18 18:00:00+00']);

    $html = (string) get('/en/edition')->assertOk()->getContent();

    expect(strpos($html, 'The Auditions'))->toBeLessThan((int) strpos($html, 'The Finale'));
    expect($html)->toContain('From 1 June 2027 to 18 November 2027');
    expect($html)->toContain('Finale night')->toContain('18 November 2027, 14:00 · Grand Hall');
    expect($first->events)->toHaveCount(0);
});

it('works out the state of a window from its own times and the clock, whatever the stored state says', function (string $now, string $badge, bool $counts) {
    FakeClock::at($now);
    $window = pageWindow(pageStage(pageEdition()));
    expect($window->fresh()?->state->value)->toBe('scheduled');

    $html = (string) get('/en/edition')->assertOk()->getContent();

    expect($html)->toContain($badge);
    expect(str_contains($html, 'data-target'))->toBe($counts);
})->with([
    'before it opens' => ['2027-02-28 12:00:00+00', 'Not open yet', true],
    'the second it opens' => ['2027-03-01 08:00:00+00', 'Open now', true],
    'one second before it closes' => ['2027-03-10 17:59:59+00', 'Open now', true],
    'the second it closes' => ['2027-03-10 18:00:00+00', 'Closing', false],
    'when the grace has run out' => ['2027-03-10 18:05:00+00', 'Closed', false],
]);

it('counts down to the opening before it opens and to the closing while it is open', function () {
    $clock = FakeClock::at('2027-02-28 12:00:00+00');
    pageWindow(pageStage(pageEdition()));

    get('/en/edition')->assertSee('Opens in')->assertSee('data-target="2027-03-01T08:00:00+00:00"', false);

    $clock->to('2027-03-02 12:00:00+00');
    get('/en/edition')->assertSee('Closes in')->assertSee('data-target="2027-03-10T18:00:00+00:00"', false);
});

it('explains a window in grace and a closed one in words', function () {
    $clock = FakeClock::at('2027-03-10 18:01:00+00');
    pageWindow(pageStage(pageEdition()));

    get('/en/edition')->assertSee('New orders are closed. A payment already started still counts for a few more minutes.');

    $clock->to('2027-03-11 12:00:00+00');
    get('/en/edition')->assertSee('This window has closed.');
});

it('shows an early close as the closing time, and the window as closing as soon as it happens', function () {
    FakeClock::at('2027-03-05 12:01:00+00');
    pageWindow(pageStage(pageEdition()), ['manual_status' => 'closed_early', 'manual_at' => '2027-03-05 12:00:00+00']);

    get('/en/edition')->assertSee('Closing')->assertSee('5 March 2027, 13:00');
});

it('carries the server time with every countdown and ignores any time the visitor sends', function () {
    FakeClock::at('2027-03-02 12:00:00+00');
    $stage = pageStage(pageEdition());
    pageWindow($stage);
    pageWindow($stage, ['kind' => 'voting']);

    $plain = (string) get('/en/edition')->getContent();
    $tricked = (string) get('/en/edition?now=2030-01-01&drift=99', ['X-Client-Time' => '2030-01-01T00:00:00Z'])->getContent();

    // Each response carries its own security nonce, which is the only thing allowed to differ.
    $withoutNonce = fn (string $html) => preg_replace('/nonce="[^"]*"/', 'nonce=""', $html);

    expect(substr_count($plain, 'data-now="2027-03-02T12:00:00+00:00"'))->toBe(2);
    expect($withoutNonce($tricked))->toBe($withoutNonce($plain));
});

it('names a ticket window after its event, and a stage wide one plainly', function () {
    FakeClock::at('2027-03-02 12:00:00+00');
    $stage = pageStage(pageEdition(), 'finale', 1, 'The Finale');
    $event = Event::create(['stage_id' => $stage->id, 'name' => Translation::of('Finale night'), 'venue' => 'Hall', 'starts_at' => '2027-11-18 13:00:00+00', 'ends_at' => '2027-11-18 18:00:00+00']);
    pageWindow($stage, ['kind' => 'ticket_sales', 'event_id' => $event->id]);
    pageWindow($stage, ['kind' => 'ticket_sales', 'opens_at' => '2027-01-01 08:00:00+00', 'closes_at' => '2027-02-01 08:00:00+00']);

    get('/en/edition')->assertSee('Tickets: Finale night')->assertSee('Ticket sales');
});

it('speaks Yoruba on the Yoruba page', function () {
    FakeClock::at('2027-03-02 12:00:00+00');
    pageWindow(pageStage(pageEdition(), 'finale', 1, 'The Finale'));

    get('/yo/edition')->assertSee('Ìdíje 2027')->assertSee('Ìforúkọsílẹ̀')->assertSee('Ó ṣí báyìí')->assertSee('Ayẹyẹ ìkẹyìn ńlá');
});

it('is shared for five seconds only, and fits in a few queries however many windows there are', function () {
    FakeClock::at('2027-03-02 12:00:00+00');
    $edition = pageEdition();
    foreach (range(1, 4) as $position) {
        $stage = pageStage($edition, 'other', $position, "Stage $position");
        pageWindow($stage);
        pageWindow($stage, ['kind' => 'voting']);
    }

    DB::enableQueryLog();
    $response = get('/en/edition')->assertOk();
    $queries = count(DB::getQueryLog());

    expect($response->headers->get('Cache-Control'))->toContain('s-maxage=5')->toContain('public');
    expect($queries)->toBeLessThanOrEqual(5);
});

it('is a page of the site: skip link, canonical address, language alternates and the menu marks it', function () {
    $html = (string) get('/en/edition')->assertOk()->getContent();

    expect($html)->toContain('<link rel="canonical" href="'.url('/en/edition').'">');
    expect($html)->toContain('hreflang="yo" href="'.url('/yo/edition').'"');
    expect($html)->toContain('Skip to the main content');
    expect($html)->toContain('<title>The Current Edition | The Most Beautiful Yoruba Girl</title>');
    expect($html)->toMatch('/href="[^"]*\/en\/edition"[^>]*aria-current="page"/');
});

it('seeds a sample edition whose finale is the next event of the home page, with an audition in Ibadan, and replaces it when run again', function () {
    FakeClock::at('2026-12-22 12:00:00+00');

    (new SampleEditionSeeder)->run();
    (new SampleEditionSeeder)->run();

    $html = (string) get('/en/edition')->assertOk()->getContent();
    $next = config()->array('site.events')[0];
    assert(is_array($next) && is_string($next['starts_at']));

    expect(Edition::count())->toBe(1);
    expect(Window::count())->toBe(4);
    expect($html)->toContain('Ibadan auditions');
    expect($html)->not->toContain('Lagos auditions');
    expect($html)->toContain('18 November 2027, 14:00');
    expect(CarbonImmutable::parse($next['starts_at'], Dates::ZONE)->equalTo(Event::where('name->en', 'Grand Finale night')->firstOrFail()->starts_at))->toBeTrue();
});

it('refuses to seed the sample in production', function () {
    app()->detectEnvironment(fn () => 'production');

    expect(fn () => (new SampleEditionSeeder)->run())->toThrow(LogicException::class, 'never be seeded in production');
});
