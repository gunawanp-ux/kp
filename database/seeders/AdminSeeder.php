<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!Admin::where('email', 'admin@example.com')->exists()) {
            Admin::create([
                'nama' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('12345678'),
            ]);
        }
    }
}
