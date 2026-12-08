<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MusicInstrumentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('music_instruments')->insert([
            ['Instrument_ID' => 25, 'Sound_ID' => 1, 'Sound_ID_2' => 2, 'Photo_ID' => 1, 'Photo_ID_2' => null, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Шестиструнный щипковый музыкальный инструмент.', 'Name' => 'Гитара'],
            ['Instrument_ID' => 26, 'Sound_ID' => 5, 'Sound_ID_2' => 6, 'Photo_ID' => 2, 'Photo_ID_2' => null, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Смычковый струнный музыкальный инструмент высокого регистра.', 'Name' => 'Скрипка'],
            ['Instrument_ID' => 27, 'Sound_ID' => 3, 'Sound_ID_2' => 4, 'Photo_ID' => 3, 'Photo_ID_2' => null, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Смычковый струнный музыкальный инструмент низкого регистра.', 'Name' => 'Виолончель'],
            ['Instrument_ID' => 28, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => 4, 'Photo_ID_2' => null, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Русский народный трёхструнный щипковый инструмент.', 'Name' => 'Балалайка'],
            ['Instrument_ID' => 29, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => 5, 'Photo_ID_2' => null, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Струнный щипковый музыкальный инструмент.', 'Name' => 'Арфа'],
            ['Instrument_ID' => 30, 'Sound_ID' => 7, 'Sound_ID_2' => 8, 'Photo_ID' => 6, 'Photo_ID_2' => 11, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Разновидность гитары с электромагнитными звукоснимателями.', 'Name' => 'Электрогитара'],
            ['Instrument_ID' => 45, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => 7, 'Photo_ID_2' => null, 'Tag_ID' => 6, 'Category_ID' => 1, 'Description' => 'Синтезатор.', 'Name' => 'Синтезатор'],
            ['Instrument_ID' => 46, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => 8, 'Photo_ID_2' => null, 'Tag_ID' => 5, 'Category_ID' => 2, 'Description' => 'Ударный музыкальный инструмент.', 'Name' => 'Барабаны'],
            ['Instrument_ID' => 47, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => 9, 'Photo_ID_2' => null, 'Tag_ID' => 4, 'Category_ID' => 4, 'Description' => 'Духовой музыкальный инструмент высокого регистра.', 'Name' => 'Труба'],
            ['Instrument_ID' => 48, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => 10, 'Photo_ID_2' => null, 'Tag_ID' => 6, 'Category_ID' => 5, 'Description' => 'Язычковый клавишно-пневматический музыкальный инструмент.', 'Name' => 'Аккордеон'],
            ['Instrument_ID' => 51, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 3, 'Category_ID' => 3, 'Description' => 'Четырёхструнный инструмент низкого регистра, основа ритм-секции.', 'Name' => 'Бас-гитара'],
            ['Instrument_ID' => 52, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 6, 'Category_ID' => 3, 'Description' => 'Клавишный струнный инструмент с горизонтальным расположением струн.', 'Name' => 'Рояль'],
            ['Instrument_ID' => 53, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 6, 'Category_ID' => 1, 'Description' => 'Электромеханический или электронный клавишный инструмент.', 'Name' => 'Орган'],
            ['Instrument_ID' => 54, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 4, 'Category_ID' => 4, 'Description' => 'Духовой язычковый инструмент с одиночной тростью.', 'Name' => 'Саксофон'],
            ['Instrument_ID' => 55, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 4, 'Category_ID' => 4, 'Description' => 'Духовой деревянный инструмент с одиночной тростью.', 'Name' => 'Кларнет'],
            ['Instrument_ID' => 56, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 4, 'Category_ID' => 4, 'Description' => 'Духовой инструмент, звук извлекается потоком воздуха поперёк отверстия.', 'Name' => 'Флейта'],
            ['Instrument_ID' => 57, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 4, 'Category_ID' => 4, 'Description' => 'Медный духовой инструмент низкого регистра с подвижной кулисой.', 'Name' => 'Тромбон'],
            ['Instrument_ID' => 58, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 4, 'Category_ID' => 5, 'Description' => 'Малая язычковая гармоника, используется в блюзе и роке.', 'Name' => 'Губная гармоника'],
            ['Instrument_ID' => 59, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 6, 'Category_ID' => 5, 'Description' => 'Язычковый клавишно-пневматический инструмент, распространён в народной музыке.', 'Name' => 'Баян'],
            ['Instrument_ID' => 60, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 1, 'Category_ID' => 3, 'Description' => 'Крупнейший смычковый струнный инструмент, играет в низком регистре.', 'Name' => 'Контрабас'],
            ['Instrument_ID' => 61, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 5, 'Category_ID' => 2, 'Description' => 'Ударный инструмент с мембраной и металлическими тарелочками.', 'Name' => 'Бубен'],
            ['Instrument_ID' => 62, 'Sound_ID' => null, 'Sound_ID_2' => null, 'Photo_ID' => null, 'Photo_ID_2' => null, 'Tag_ID' => 5, 'Category_ID' => 1, 'Description' => 'Электронный инструмент для программирования ритмических партий.', 'Name' => 'Драм-машина'],
        ]);
    }
}