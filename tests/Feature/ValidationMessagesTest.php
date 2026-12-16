<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

use function Pest\Laravel\postJson;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.debug' => false]);
    Route::middleware(SetLocale::class)->prefix('{locale}')->where(['locale' => 'en|yo'])
        ->post('/probe-validate', fn () => request()->validate(['email' => 'required|email', 'name' => 'required|string|max:5']));
});

/** @return array<string, array{0: string, 1: mixed}> */
function failingRules(): array
{
    return [
        'required' => ['required', null],
        'email' => ['email', 'not-an-email'],
        'string' => ['string', ['a']],
        'max on text' => ['string|max:3', 'abcdef'],
        'max on a number' => ['numeric|max:3', 9],
        'max on a file' => ['file|max:1', UploadedFile::fake()->create('big.pdf', 100)],
        'max on a list' => ['array|max:1', [1, 2]],
        'min on text' => ['string|min:3', 'a'],
        'min on a number' => ['numeric|min:3', 1],
        'min on a file' => ['file|min:50', UploadedFile::fake()->create('small.pdf', 1)],
        'min on a list' => ['array|min:2', [1]],
        'confirmed' => ['confirmed', 'a'],
        'in' => ['in:a,b', 'c'],
        'unique' => ['unique:users,email', 'taken@example.com'],
        'exists' => ['exists:users,email', 'nobody@example.com'],
        'integer' => ['integer', 'x'],
        'numeric' => ['numeric', 'x'],
        'date' => ['date', 'x'],
        'before' => ['date|before:2000-01-01', '2020-01-01'],
        'after' => ['date|after:2030-01-01', '2020-01-01'],
        'digits' => ['digits:6', '12'],
        'regex' => ['regex:/^[A-Z]+$/', 'abc'],
        'accepted' => ['accepted', 'no'],
        'file' => ['file', 'text'],
        'image' => ['image', UploadedFile::fake()->create('a.pdf', 1)],
        'mimes' => ['mimes:png,jpg', UploadedFile::fake()->create('a.pdf', 1)],
    ];
}

it('has a readable message in both languages for every rule the app supports', function (string $locale) {
    DB::table('users')->insert(['name' => 'T', 'email' => 'taken@example.com', 'password' => 'x']);
    app()->setLocale($locale);

    foreach (failingRules() as $name => [$rules, $value]) {
        $message = Validator::make(['field' => $value], ['field' => $rules])->errors()->first('field');

        expect($message)->not->toBe('', $name)
            ->and($message)->not->toStartWith('validation.', $name)
            ->and($message)->not->toMatch('/:[a-z_]+/', $name);
    }
})->with(['en', 'yo']);

it('words the same rule differently in each language', function () {
    $messages = [];

    foreach (['en', 'yo'] as $locale) {
        app()->setLocale($locale);
        $messages[$locale] = Validator::make([], ['email' => 'required'])->errors()->first('email');
    }

    expect($messages)->toBe(['en' => 'The email field is required.', 'yo' => 'Àyè email pọn dandan.']);
});

it('answers a failed form in the language of the address', function (string $locale, string $expected) {
    postJson("/$locale/probe-validate", ['name' => 'Ada'])
        ->assertStatus(422)
        ->assertJsonPath('code', 'validation_failed')
        ->assertJsonPath('errors.email.0', $expected)
        ->assertJsonStructure(['code', 'message' => ['en', 'yo'], 'request_id', 'errors']);
})->with([
    'English' => ['en', 'The email field is required.'],
    'Yoruba' => ['yo', 'Àyè email pọn dandan.'],
]);

it('lists each failing field with its own message', function () {
    postJson('/en/probe-validate', ['email' => 'x', 'name' => 'toolongname'])
        ->assertStatus(422)
        ->assertJsonPath('errors.email.0', 'The email must be a valid email address.')
        ->assertJsonPath('errors.name.0', 'The name must not be greater than 5 characters.');
});
