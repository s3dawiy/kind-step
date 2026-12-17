<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Reward::create([
            'title' => 'Golden Star Badge',
            'description' => 'A shiny golden star for your profile!',
            'points_cost' => 100,
            'icon' => 'star',
            'type' => 'badge',
        ]);

        \App\Models\Reward::create([
            'title' => 'Mystery Gift Box',
            'description' => 'What is inside? Redeem to find out!',
            'points_cost' => 250,
            'icon' => 'gift',
            'type' => 'digital',
        ]);

        \App\Models\Reward::create([
            'title' => 'Super Hero Cape',
            'description' => 'Unlock a cool cape for your avatar.',
            'points_cost' => 500,
            'icon' => 'award',
            'type' => 'digital',
        ]);
    }
}
