<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\LuachDay::query()->updateOrCreate(
            ['civil_label' => 'Civil label 1'],
            [
                'civil_label' => 'Civil label 1',
                'civil_on' => '2026-12-02',
                'hebrew_date' => 'Hebrew date 1',
                'parasha' => 'Parasha 1',
                'festival' => 'Festival 1',
                'candle_note' => 'Candle note 1',
                'erev' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\LuachDay::query()->updateOrCreate(
            ['civil_label' => 'Civil label 2'],
            [
                'civil_label' => 'Civil label 2',
                'civil_on' => '2026-12-03',
                'hebrew_date' => 'Hebrew date 2',
                'parasha' => 'Parasha 2',
                'festival' => 'Festival 2',
                'candle_note' => 'Candle note 2',
                'erev' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\LuachDay::query()->updateOrCreate(
            ['civil_label' => 'Civil label 3'],
            [
                'civil_label' => 'Civil label 3',
                'civil_on' => '2026-12-04',
                'hebrew_date' => 'Hebrew date 3',
                'parasha' => 'Parasha 3',
                'festival' => 'Festival 3',
                'candle_note' => 'Candle note 3',
                'erev' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Luachdesk Shul',
                'reach' => 'desk1@hebrew-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Luachdesk Shul',
                'reach' => 'desk2@hebrew-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Luachdesk Shul',
                'reach' => 'desk3@hebrew-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
