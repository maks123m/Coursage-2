<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['Role_ID' => 1, 'Role' => 'Пользователь'],
            ['Role_ID' => 2, 'Role' => 'Администратор'],
        ]);
    }
}
