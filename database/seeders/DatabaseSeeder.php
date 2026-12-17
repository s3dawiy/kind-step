<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Activity;
use App\Models\Child;
use App\Models\DoctorProfile;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Parent
        $parent = User::create([
            'name' => 'Parent User',
            'email' => 'parent@example.com',
            'password' => Hash::make('password'),
            'role' => 'parent',
        ]);

        // Doctor
        $doctor = User::create([
            'name' => 'Doctor User',
            'email' => 'doctor@example.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        DoctorProfile::create([
            'user_id' => $doctor->id,
            'specialization' => 'Child Psychology',
            'bio' => 'Expert in ADHD and OCD.',
            'is_verified' => true,
        ]);

        // Child
        Child::create([
            'parent_id' => $parent->id,
            'name' => 'Kiddo',
            'username' => 'kiddo123',
            'password' => Hash::make('password'),
            'condition' => 'ADHD',
            'birth_date' => '2015-01-01',
            'points' => 50,
        ]);

        // Activities
        Activity::create([
            'type' => 'game',
            'title' => 'Focus Master',
            'description' => 'A game to improve focus.',
            'points_reward' => 20,
            'condition_focus' => 'ADHD',
        ]);

        Activity::create([
            'type' => 'video',
            'title' => 'Calming Strategy',
            'description' => 'Learn how to stay calm.',
            'points_reward' => 10,
            'condition_focus' => 'OCD',
        ]);
        
        Activity::create([
            'type' => 'quiz',
            'title' => 'Daily Check-in',
            'description' => 'How are you feeling today?',
            'points_reward' => 5,
            'condition_focus' => 'All',
        ]);
    }
}
