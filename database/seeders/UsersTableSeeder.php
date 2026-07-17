<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@civicfix.com',
            'password' => bcrypt('Terasar.1'),
            'role' => 'admin',
        ]);
    }
}
