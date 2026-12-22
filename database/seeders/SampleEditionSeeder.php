<?php

namespace Database\Seeders;

use App\Models\Edition;
use App\Models\Event;
use App\Models\Stage;
use App\Models\Window;
use App\Time\Dates;
use App\Translation\Translation;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use LogicException;

/**
 * SAMPLE data for a developer's own machine, so the Edition page has something to show. The one real date is the Grand
 * Finale, Thursday 18 November 2027 at 14:00 Lagos time, which is the next event of the home page (`site.events`). Every
 * other date is invented to fit around it, and the venues are placeholders: the organisers' real schedule goes in through
 * the admin area (F6). Run with `php artisan db:seed --class=SampleEditionSeeder`; running it again replaces the sample.
 * It refuses to run in production.
 */
class SampleEditionSeeder extends Seeder
{
    public function run(): void
    {
        app()->isProduction() && throw new LogicException('The sample edition must never be seeded in production.');

        $this->forget();

        $finale = CarbonImmutable::parse('2027-11-18 14:00', Dates::ZONE)->utc();
        $auditions = CarbonImmutable::parse('2027-03-20 10:00', Dates::ZONE)->utc();

        $edition = Edition::create([
            'slug' => 'sample-edition',
            'name' => Translation::of('The Most Beautiful Yoruba Girl 2027', 'Ọmọbìnrin Yorùbá Tó Lẹ́wà Jùlọ 2027'),
            'year' => 2027,
            'status' => 'published',
            'starts_on' => $auditions->toDateString(),
            'ends_on' => $finale->toDateString(),
        ]);

        $auditionStage = Stage::create(['edition_id' => $edition->id, 'kind' => 'auditions', 'name' => Translation::of('Auditions', 'Ìdánwò'), 'position' => 1]);
        $finaleStage = Stage::create(['edition_id' => $edition->id, 'kind' => 'finale', 'name' => Translation::of('The Grand Finale', 'Ayẹyẹ Ìkẹyìn Ńlá'), 'position' => 2]);

        Event::create(['stage_id' => $auditionStage->id, 'name' => Translation::of('Ibadan auditions', 'Ìdánwò Ìbàdàn'), 'venue' => 'Ibadan, venue to be announced', 'starts_at' => $auditions, 'ends_at' => $auditions->addHours(7)]);
        $night = Event::create(['stage_id' => $finaleStage->id, 'name' => Translation::of('Grand Finale night', 'Òru ayẹyẹ ìkẹyìn ńlá'), 'venue' => 'Venue to be announced', 'starts_at' => $finale, 'ends_at' => $finale->addHours(5)]);

        Window::create(['stage_id' => $auditionStage->id, 'kind' => 'registration', 'opens_at' => $auditions->subDays(60), 'closes_at' => $auditions->subDays(7)]);
        Window::create(['stage_id' => $finaleStage->id, 'kind' => 'voting', 'opens_at' => $finale->subDays(60), 'closes_at' => $finale->subDays(1)]);
        Window::create(['stage_id' => $finaleStage->id, 'kind' => 'ticket_sales', 'event_id' => $night->id, 'opens_at' => $finale->subDays(120), 'closes_at' => $finale]);
        Window::create(['stage_id' => $auditionStage->id, 'kind' => 'ticket_sales', 'opens_at' => $auditions->subDays(90), 'closes_at' => $auditions]);
    }

    /** Removes an earlier run, children first, because the database refuses to delete a stage or an edition that is still in use. */
    private function forget(): void
    {
        $edition = Edition::where('slug', 'sample-edition')->first();

        if ($edition === null) {
            return;
        }

        $stages = Stage::where('edition_id', $edition->id)->pluck('id');
        Window::whereIn('stage_id', $stages)->delete();
        Event::whereIn('stage_id', $stages)->delete();
        Stage::whereIn('id', $stages)->delete();
        $edition->delete();
    }
}
