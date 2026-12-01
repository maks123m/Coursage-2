<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MusicInstrumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('music_instruments')->insert([
            ['Instrument_ID' => 25, 'Sound_ID' => 1, 'Photo_ID' => 1, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Шестиструнный щипковый музыкальный инструмент.', 'Name' => 'Гитара'],
            ['Instrument_ID' => 26, 'Sound_ID' => 5, 'Photo_ID' => 2, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Смычковый струнный музыкальный инструмент высокого регистра.', 'Name' => 'Скрипка'],
            ['Instrument_ID' => 27, 'Sound_ID' => 3, 'Photo_ID' => 3, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Смычковый струнный музыкальный инструмент низкого регистра.', 'Name' => 'Виолончель'],
            ['Instrument_ID' => 28, 'Sound_ID' => null, 'Photo_ID' => 4, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Русский народный трёхструнный щипковый инструмент.', 'Name' => 'Балалайка'],
            ['Instrument_ID' => 29, 'Sound_ID' => null, 'Photo_ID' => 5, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Струнный щипковый музыкальный инструмент.', 'Name' => 'Арфа'],
            ['Instrument_ID' => 30, 'Sound_ID' => 7, 'Photo_ID' => 6, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Разновидность гитары с электромагнитными звукоснимателями.', 'Name' => 'Электрогитара'],
            ['Instrument_ID' => 45, 'Sound_ID' => null, 'Photo_ID' => 7, 'Tag_ID' => 6, 'Category_ID' => 1, 'Description' => 'Синтезатор.', 'Name' => 'Синтезатор'],
            ['Instrument_ID' => 46, 'Sound_ID' => null, 'Photo_ID' => 8, 'Tag_ID' => 5, 'Category_ID' => 2, 'Description' => 'Ударный музыкальный инструмент.', 'Name' => 'Барабаны'],
            ['Instrument_ID' => 47, 'Sound_ID' => null, 'Photo_ID' => 9, 'Tag_ID' => 4, 'Category_ID' => 4, 'Description' => 'Духовой музыкальный инструмент высокого регистра.', 'Name' => 'Труба'],
            ['Instrument_ID' => 48, 'Sound_ID' => null, 'Photo_ID' => 10, 'Tag_ID' => 6, 'Category_ID' => 5, 'Description' => 'Язычковый клавишно-пневматический музыкальный инструмент.', 'Name' => 'Аккордеон'],
        ]);
    }
}
