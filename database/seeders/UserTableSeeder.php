<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create hardcoded users
        User::create([
            'name' => 'dan',
            'email' => 'dan@dan.com',
            'password' => Hash::make('dan12345'),
        ]);

        User::create([
            'name' => 'tom',
            'email' => 'tom@tom.com',
            'password' => Hash::make('tom12345'),
        ]);

        User::factory(50)->create(); // Create 50 users without additional relations
    }
}
