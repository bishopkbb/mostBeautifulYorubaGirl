<?php

namespace App\Contestants;

/**
 * The contestants to show, from `site.contestants`, with the number made as D-79 says and the state named in the language of the page. There is no vote
 * count, ranking or score anywhere in this list and none can be added to it (D-11).
 *
 * @phpstan-type Card array{code: string, state: string, state_name: string, image: string, alt: string, sample: bool}
 */
final class Roster
{
    /**
     * @return list<Card>
     */
    public function all(): array
    {
        $cards = [];
        $year = config()->integer('site.contestants_year');

        foreach (config()->array('site.contestants') as $entry) {
            if (! is_array($entry) || ! is_int($entry['sequence'] ?? null) || ! is_string($entry['state'] ?? null) || ! is_string($entry['image'] ?? null)) {
                continue;
            }

            $name = $this->stateName($entry['state']);

            $cards[] = [
                'code' => EntryNumber::format($year, $entry['sequence']),
                'state' => $entry['state'],
                'state_name' => $name,
                'image' => $entry['image'],
                'alt' => $this->text(__('ui.contestants_alt', ['state' => $name])),
                'sample' => (bool) ($entry['sample'] ?? false),
            ];
        }

        return $cards;
    }

    /**
     * The first few, in the order of the list: what the home page shows.
     *
     * @return list<Card>
     */
    public function featured(int $count = 4): array
    {
        return array_slice($this->all(), 0, $count);
    }

    /**
     * The contestants for the page of all of them: by state name, then by number.
     *
     * @return list<Card>
     */
    public function sorted(): array
    {
        $cards = $this->all();
        usort($cards, fn (array $first, array $second) => [$first['state_name'], $first['code']] <=> [$second['state_name'], $second['code']]);

        return $cards;
    }

    /**
     * The states that have a contestant, by name.
     *
     * @return array<string, string> state key => name
     */
    public function states(): array
    {
        $states = [];

        foreach ($this->all() as $card) {
            $states[$card['state']] = $card['state_name'];
        }

        asort($states);

        return $states;
    }

    private function stateName(string $state): string
    {
        return match ($state) {
            'lag' => $this->text(__('ui.state_lag')),
            'oyo' => $this->text(__('ui.state_oyo')),
            'osu' => $this->text(__('ui.state_osu')),
            'eki' => $this->text(__('ui.state_eki')),
            'kwa' => $this->text(__('ui.state_kwa')),
            default => strtoupper($state),
        };
    }

    private function text(mixed $translated): string
    {
        return is_string($translated) ? $translated : '';
    }
}
