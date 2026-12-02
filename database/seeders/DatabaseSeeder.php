<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            GenreSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            InstrumentSoundSeeder::class,
            PhotoInstrumentSeeder::class,
            MediaGroupSeeder::class,
            MusicGroupSeeder::class,
            MusicInstrumentSeeder::class,
            GroupInstrumentSeeder::class,
            UserSeeder::class,
        ]);
    }
}
