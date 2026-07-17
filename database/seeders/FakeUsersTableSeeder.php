<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;

class FakeUsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->count(1000)->create();
    }
}
