<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TajweedDrill::query()->updateOrCreate(
            ['surah_name' => 'Surah 1'],
            [
                'surah_name' => 'Surah 1',
                'rule_name' => 'Tajweed rule 1',
                'drilled_on' => '2026-12-02',
                'teacher_name' => 'Teacher 1',
                'correction' => 'Correction 1',
                'passed' => true,
                'minutes' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\TajweedDrill::query()->updateOrCreate(
            ['surah_name' => 'Surah 2'],
            [
                'surah_name' => 'Surah 2',
                'rule_name' => 'Tajweed rule 2',
                'drilled_on' => '2026-12-03',
                'teacher_name' => 'Teacher 2',
                'correction' => 'Correction 2',
                'passed' => false,
                'minutes' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\TajweedDrill::query()->updateOrCreate(
            ['surah_name' => 'Surah 3'],
            [
                'surah_name' => 'Surah 3',
                'rule_name' => 'Tajweed rule 3',
                'drilled_on' => '2026-12-04',
                'teacher_name' => 'Teacher 3',
                'correction' => 'Correction 3',
                'passed' => true,
                'minutes' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Tajweedlab Masjid',
                'reach' => 'desk1@quran-recitation-practice.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Tajweedlab Masjid',
                'reach' => 'desk2@quran-recitation-practice.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Tajweedlab Masjid',
                'reach' => 'desk3@quran-recitation-practice.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
