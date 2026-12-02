<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class GroupInstrumentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('group_instruments')->insert([
            // Король и Шут: гитара, бас, скрипка, барабаны
            ['Group_ID' => 1, 'Instrument_ID' => 25],
            ['Group_ID' => 1, 'Instrument_ID' => 51],
            ['Group_ID' => 1, 'Instrument_ID' => 26],
            ['Group_ID' => 1, 'Instrument_ID' => 46],
            // Queen: электрогитара, бас, рояль, барабаны
            ['Group_ID' => 2, 'Instrument_ID' => 30],
            ['Group_ID' => 2, 'Instrument_ID' => 51],
            ['Group_ID' => 2, 'Instrument_ID' => 52],
            ['Group_ID' => 2, 'Instrument_ID' => 46],
            // Metallica: электрогитара, бас, барабаны
            ['Group_ID' => 3, 'Instrument_ID' => 30],
            ['Group_ID' => 3, 'Instrument_ID' => 51],
            ['Group_ID' => 3, 'Instrument_ID' => 46],
            // The Beatles: гитара, бас, рояль, барабаны
            ['Group_ID' => 4, 'Instrument_ID' => 25],
            ['Group_ID' => 4, 'Instrument_ID' => 51],
            ['Group_ID' => 4, 'Instrument_ID' => 52],
            ['Group_ID' => 4, 'Instrument_ID' => 46],
            // Nirvana: электрогитара, бас, барабаны
            ['Group_ID' => 5, 'Instrument_ID' => 30],
            ['Group_ID' => 5, 'Instrument_ID' => 51],
            ['Group_ID' => 5, 'Instrument_ID' => 46],
            // Градусы: синтезатор, бас, драм-машина
            ['Group_ID' => 6, 'Instrument_ID' => 45],
            ['Group_ID' => 6, 'Instrument_ID' => 51],
            ['Group_ID' => 6, 'Instrument_ID' => 62],
            // Dabro: синтезатор, драм-машина
            ['Group_ID' => 7, 'Instrument_ID' => 45],
            ['Group_ID' => 7, 'Instrument_ID' => 62],
            // Ария: электрогитара, бас, барабаны
            ['Group_ID' => 8, 'Instrument_ID' => 30],
            ['Group_ID' => 8, 'Instrument_ID' => 51],
            ['Group_ID' => 8, 'Instrument_ID' => 46],
            // Кино: электрогитара, бас, барабаны
            ['Group_ID' => 9, 'Instrument_ID' => 30],
            ['Group_ID' => 9, 'Instrument_ID' => 51],
            ['Group_ID' => 9, 'Instrument_ID' => 46],
            // Алиса: гитара, электрогитара, бас, барабаны
            ['Group_ID' => 10, 'Instrument_ID' => 25],
            ['Group_ID' => 10, 'Instrument_ID' => 30],
            ['Group_ID' => 10, 'Instrument_ID' => 51],
            ['Group_ID' => 10, 'Instrument_ID' => 46],
            // Rammstein: электрогитара, синтезатор, драм-машина
            ['Group_ID' => 11, 'Instrument_ID' => 30],
            ['Group_ID' => 11, 'Instrument_ID' => 45],
            ['Group_ID' => 11, 'Instrument_ID' => 62],
            // AC/DC: электрогитара, бас, барабаны
            ['Group_ID' => 12, 'Instrument_ID' => 30],
            ['Group_ID' => 12, 'Instrument_ID' => 51],
            ['Group_ID' => 12, 'Instrument_ID' => 46],
        ]);
    }

}
