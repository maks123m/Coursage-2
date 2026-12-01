<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhotoInstrumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('photo_instruments')->insert([
            ['Photo_ID' => 1, 'Photo' => 'instruments/guitarfoto.jpg'],
            ['Photo_ID' => 2, 'Photo' => 'instruments/skripka.jpg'],
            ['Photo_ID' => 3, 'Photo' => 'instruments/violonchel.jpg'],
            ['Photo_ID' => 4, 'Photo' => 'instruments/balalaka.jpg'],
            ['Photo_ID' => 5, 'Photo' => 'instruments/arfa.jpg'],
            ['Photo_ID' => 6, 'Photo' => 'instruments/electroguitar.jpg'],
            ['Photo_ID' => 7, 'Photo' => 'instruments/piano.png'],
            ['Photo_ID' => 8, 'Photo' => 'instruments/baraban.jpg'],
            ['Photo_ID' => 9, 'Photo' => 'instruments/dudka.jpg'],
            ['Photo_ID' => 10, 'Photo' => 'instruments/akkordeon.jpg'],
        ]);

    }
}
