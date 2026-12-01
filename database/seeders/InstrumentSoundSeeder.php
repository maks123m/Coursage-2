<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class InstrumentSoundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('instrument_sounds')->insert([
            ['Sound_ID' => 1, 'Sound' => 'sounds/Guitar1.mp3'],
            ['Sound_ID' => 2, 'Sound' => 'sounds/Guitar2.mp3'],
            ['Sound_ID' => 3, 'Sound' => 'sounds/Violonchel1.mp3'],
            ['Sound_ID' => 4, 'Sound' => 'sounds/Violonchel2.mp3'],
            ['Sound_ID' => 5, 'Sound' => 'sounds/Scripka1.mp3'],
            ['Sound_ID' => 6, 'Sound' => 'sounds/Scripka2.mp3'],
            ['Sound_ID' => 7, 'Sound' => 'sounds/Electroguitar1.mp3'],
            ['Sound_ID' => 8, 'Sound' => 'sounds/Electroguitar2.mp3'],
        ]);

    }
}
