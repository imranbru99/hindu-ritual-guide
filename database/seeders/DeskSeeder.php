<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RitualStep::query()->updateOrCreate(
            ['step_name' => 'Step 1'],
            [
                'step_name' => 'Step 1',
                'samskara' => 'namakarana',
                'done_on' => '2026-12-02',
                'performer' => 'Performer 1',
                'completed' => true,
                'family_name' => 'Family 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\RitualStep::query()->updateOrCreate(
            ['step_name' => 'Step 2'],
            [
                'step_name' => 'Step 2',
                'samskara' => 'annaprashana',
                'done_on' => '2026-12-03',
                'performer' => 'Performer 2',
                'completed' => false,
                'family_name' => 'Family 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\RitualStep::query()->updateOrCreate(
            ['step_name' => 'Step 3'],
            [
                'step_name' => 'Step 3',
                'samskara' => 'upanayana',
                'done_on' => '2026-12-04',
                'performer' => 'Performer 3',
                'completed' => true,
                'family_name' => 'Family 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Karmakriya Temple',
                'reach' => 'desk1@hindu-ritual-guide.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Karmakriya Temple',
                'reach' => 'desk2@hindu-ritual-guide.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Karmakriya Temple',
                'reach' => 'desk3@hindu-ritual-guide.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
