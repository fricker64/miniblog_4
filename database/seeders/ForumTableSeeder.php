<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Forum;

class ForumTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Forum::create(['name' => 'Nintendo']);
        Forum::create(['name' => 'Sega']);
        Forum::create(['name' => 'PlayStation']);
        
        // Create 5 forums using the factory
        Forum::factory(5)->create();
    }
}

