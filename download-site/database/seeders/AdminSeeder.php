<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@freedownload.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('12345678'),
            ]
        );
    }
}
