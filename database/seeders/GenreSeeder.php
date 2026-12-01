<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genres')->insert([
            ['Genre_ID' => 1, 'Genre' => 'Рок'],
            ['Genre_ID' => 2, 'Genre' => 'Поп'],
            ['Genre_ID' => 3, 'Genre' => 'Фолк'],
        ]);
    }
}
