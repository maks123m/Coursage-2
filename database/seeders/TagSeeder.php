<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class TagSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tags')->insert([
            ['Tag_ID' => 1, 'Tag' => 'Смычковые'],
            ['Tag_ID' => 2, 'Tag' => 'Щипковые'],
            ['Tag_ID' => 3, 'Tag' => 'Струнные'],
            ['Tag_ID' => 4, 'Tag' => 'Духовые'],
            ['Tag_ID' => 5, 'Tag' => 'Ударные'],
            ['Tag_ID' => 6, 'Tag' => 'Клавишные'],
        ]);

    }
}
