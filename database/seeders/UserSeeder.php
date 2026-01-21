<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id' => 1,
            'name' => 'admin',
            'role' => '1',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
            'phone' => 9988776655,
            'address' => 'underworld'
        ]);
    }
}
