<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;
use App\Models\Quiz;
use App\Models\QuizQuestion;

class SeedQuiz extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating test quiz...');

        $activity = Activity::where('type', 'quiz')->first();

        if (!$activity) {
            $this->command->warn('No quiz activity found. Please create one in admin first.');
            return;
        }

        $quiz = Quiz::create([
            'title'       => 'Test Quiz for ' . $activity->title,
            'activity_id' => $activity->id,
            'doctor_id'   => 1, // Assuming admin/doctor with ID 1 exists
        ]);

        QuizQuestion::create([
            'quiz_id'  => $quiz->id,
            'question' => 'How do you feel about this new system?',
            'type'     => 'mcq',
            'options'  => ['great' => 'Great!', 'ok' => 'Okay', 'bad' => 'Not so good'],
            'correct'  => 'great',
            'points'   => 10,
        ]);

        QuizQuestion::create([
            'quiz_id'  => $quiz->id,
            'question' => 'Is this system better than the old one?',
            'type'     => 'true_false',
            'options'  => ['true' => 'Yes', 'false' => 'No'],
            'correct'  => 'true',
            'points'   => 5,
        ]);

        $this->command->info('Test quiz created for activity ID: ' . $activity->id);
    }
}
