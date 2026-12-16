<?php

use App\Database\Constraints;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * The three-letter codes other than LAG are proposed, not agreed (D-4). The organisers confirm them
 * before the first number is issued. Yoruba names are given only where they are certain, and the glossary
 * of D-65 settles the rest.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('state_codes', function (Blueprint $table) {
            $table->comment('The 36 states and the Federal Capital Territory, with the code used in contestant numbers. Reference data.');
            $table->char('code', 3)->primary()->comment('Three capital letters, for example LAG');
            $table->jsonb('name')->comment('Translated name, English required');
        });

        Constraints::requireEnglish('state_codes', 'name');
        DB::statement("ALTER TABLE state_codes ADD CONSTRAINT state_codes_code_format CHECK (code ~ '^[A-Z]{3}$')");

        foreach ($this->states() as $code => $names) {
            DB::table('state_codes')->insert([
                'code' => $code,
                'name' => json_encode(['en' => $names[0], ...(isset($names[1]) ? ['yo' => $names[1]] : [])], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        }
    }

    /** @return array<string, array{0: string, 1?: string}> */
    private function states(): array
    {
        return [
            'ABI' => ['Abia'], 'ADA' => ['Adamawa'], 'AKW' => ['Akwa Ibom'], 'ANA' => ['Anambra'],
            'BAU' => ['Bauchi'], 'BAY' => ['Bayelsa'], 'BEN' => ['Benue'], 'BOR' => ['Borno'],
            'CRO' => ['Cross River'], 'DEL' => ['Delta'], 'EBO' => ['Ebonyi'], 'EDO' => ['Edo'],
            'EKI' => ['Ekiti', 'Èkìtì'], 'ENU' => ['Enugu'], 'FCT' => ['Federal Capital Territory'],
            'GOM' => ['Gombe'], 'IMO' => ['Imo'], 'JIG' => ['Jigawa'], 'KAD' => ['Kaduna'],
            'KAN' => ['Kano'], 'KAT' => ['Katsina'], 'KEB' => ['Kebbi'], 'KOG' => ['Kogi'],
            'KWA' => ['Kwara'], 'LAG' => ['Lagos', 'Èkó'], 'NAS' => ['Nasarawa'], 'NIG' => ['Niger'],
            'OGU' => ['Ogun', 'Ògùn'], 'OND' => ['Ondo', 'Òndó'], 'OSU' => ['Osun', 'Ọ̀ṣun'],
            'OYO' => ['Oyo', 'Ọ̀yọ́'], 'PLA' => ['Plateau'], 'RIV' => ['Rivers'], 'SOK' => ['Sokoto'],
            'TAR' => ['Taraba'], 'YOB' => ['Yobe'], 'ZAM' => ['Zamfara'],
        ];
    }
};
