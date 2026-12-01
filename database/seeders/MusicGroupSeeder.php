<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MusicGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('music_groups')->insert([
            ['Group_ID' => 1, 'Media_group_ID' => 1, 'Genre_ID' => 1, 'Group_composition' => 'Михаил Горшенёв — вокал, Александр Щиголев — гитара', 'Description' => 'Российская панк-рок-группа.', 'Name' => 'Король и Шут'],
            ['Group_ID' => 2, 'Media_group_ID' => 2, 'Genre_ID' => 1, 'Group_composition' => 'Фредди Меркьюри — вокал, Брайан Мэй — гитара', 'Description' => 'Легендарная британская рок-группа.', 'Name' => 'Queen'],
            ['Group_ID' => 3, 'Media_group_ID' => 3, 'Genre_ID' => 1, 'Group_composition' => 'Джеймс Хетфилд — вокал, Кирк Хэмметт — гитара', 'Description' => 'Американская метал-группа.', 'Name' => 'Metallica'],
            ['Group_ID' => 4, 'Media_group_ID' => 4, 'Genre_ID' => 2, 'Group_composition' => 'Джон Леннон, Пол Маккартни, Джордж Харрисон, Ринго Старр', 'Description' => 'Британская рок-группа.', 'Name' => 'The Beatles'],
            ['Group_ID' => 5, 'Media_group_ID' => 5, 'Genre_ID' => 1, 'Group_composition' => 'Курт Кобейн, Крист Новоселич, Дэйв Грол', 'Description' => 'Американская рок-группа.', 'Name' => 'Nirvana'],
            ['Group_ID' => 6, 'Media_group_ID' => 6, 'Genre_ID' => 2, 'Group_composition' => 'Роман Пашков, Илья Зудин', 'Description' => 'Российская поп-рок-группа.', 'Name' => 'Градусы'],
            ['Group_ID' => 7, 'Media_group_ID' => 7, 'Genre_ID' => 2, 'Group_composition' => 'Иван Засидкевич, Михаил Жуков', 'Description' => 'Российский дуэт.', 'Name' => 'Dabro'],
            ['Group_ID' => 8, 'Media_group_ID' => 8, 'Genre_ID' => 1, 'Group_composition' => 'Владимир Холстинин, Виталий Дубинин', 'Description' => 'Советская и российская хэви-метал группа.', 'Name' => 'Ария'],
            ['Group_ID' => 9, 'Media_group_ID' => 9, 'Genre_ID' => 1, 'Group_composition' => 'Виктор Цой, Юрий Каспарян', 'Description' => 'Советская рок-группа.', 'Name' => 'Кино'],
            ['Group_ID' => 10, 'Media_group_ID' => 10, 'Genre_ID' => 1, 'Group_composition' => 'Константин Кинчев', 'Description' => 'Советская и российская рок-группа.', 'Name' => 'Алиса'],
            ['Group_ID' => 11, 'Media_group_ID' => 11, 'Genre_ID' => 1, 'Group_composition' => 'Тилль Линдеманн, Рихард Круспе', 'Description' => 'Немецкая индастриал-метал группа.', 'Name' => 'Rammstein'],
            ['Group_ID' => 12, 'Media_group_ID' => 12, 'Genre_ID' => 1, 'Group_composition' => 'Ангус Янг, Малкольм Янг', 'Description' => 'Австралийская рок-группа.', 'Name' => 'AC/DC'],
        ]);

    }
}
