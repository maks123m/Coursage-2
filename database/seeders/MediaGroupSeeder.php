<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MediaGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('media_groups')->insert([
            ['Media_group_ID' => 1, 'Media_file' => 'Korol-i-Shut.png', 'Video_File' => 'videos/korol-i-shut.mp4'],
            ['Media_group_ID' => 2, 'Media_file' => 'Queen.jpg', 'Video_File' => null],
            ['Media_group_ID' => 3, 'Media_file' => 'Metallica.jpg', 'Video_File' => null],
            ['Media_group_ID' => 4, 'Media_file' => 'The Beatles.jpg', 'Video_File' => null],
            ['Media_group_ID' => 5, 'Media_file' => 'Nirvana.jpg', 'Video_File' => null],
            ['Media_group_ID' => 6, 'Media_file' => 'Gradus.jpg', 'Video_File' => null],
            ['Media_group_ID' => 7, 'Media_file' => 'Dabro.jpg', 'Video_File' => null],
            ['Media_group_ID' => 8, 'Media_file' => 'Aria.jpg', 'Video_File' => null],
            ['Media_group_ID' => 9, 'Media_file' => 'Kino.jpg', 'Video_File' => null],
            ['Media_group_ID' => 10, 'Media_file' => 'Alisa.jpg', 'Video_File' => null],
            ['Media_group_ID' => 11, 'Media_file' => 'Rammstein.jpg', 'Video_File' => null],
            ['Media_group_ID' => 12, 'Media_file' => 'AC_DC.jpg', 'Video_File' => null],
        ]);
    }
}
