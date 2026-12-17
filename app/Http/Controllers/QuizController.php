<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Activity;
use App\Models\Child;
use App\Models\ChildQuizSubmission;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function show($activityId)
    {
        $child = Auth::guard('child')->user();
        if (!$child) {
            return redirect()->route('child.login');
        }

        $activity = Activity::findOrFail($activityId);
        $quiz = Quiz::where('activity_id', $activityId)->with('questions')->first();

        // Check if already completed
        if ($quiz) {
            $alreadyTaken = ChildQuizSubmission::where('child_id', $child->id)->where('quiz_id', $quiz->id)->exists();
            if ($alreadyTaken) {
                return redirect()->route('child.dashboard')->with('error', 'You have already completed this quiz!');
            }
        }

        if (!$quiz) {
            return view('child.quiz', compact('activity'));
        }

        return view('child.quiz_player', compact('activity', 'quiz'));
    }

    public function submit(Request $request, $activityId)
    {
        $child = Auth::guard('child')->user();
        if (!$child) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $activity = Activity::findOrFail($activityId);
        $quiz = Quiz::where('activity_id', $activityId)->with('questions')->first();

        $score = 0;
        $totalPoints = 0;

        if ($quiz) {
            $alreadyTaken = ChildQuizSubmission::where('child_id', $child->id)->where('quiz_id', $quiz->id)->exists();
            if ($alreadyTaken) {
                return redirect()->route('child.dashboard')->with('error', 'You have already completed this quiz!');
            }

            $answers = $request->input('answers', []);
            foreach ($quiz->questions as $question) {
                $totalPoints += $question->points;
                
                if (isset($answers[$question->id])) {
                    $childAnswer = strtolower(trim($answers[$question->id]));
                    $correctAnswer = strtolower(trim(json_decode($question->correct) ?? ''));
                    
                    if ($question->type === 'text') {
                        if ($correctAnswer !== '' && str_contains($childAnswer, $correctAnswer)) {
                            $score += $question->points;
                        }
                    } else {
                        if ($childAnswer === $correctAnswer) {
                            $score += $question->points;
                        }
                    }
                }
            }

            ChildQuizSubmission::create([
                'child_id' => $child->id,
                'quiz_id' => $quiz->id,
                'answers' => json_encode($answers),
                'score' => $score,
                'completed_at' => now(),
            ]);
        } else {
            // Placeholder logic for the old quiz mock
            $score = 100;
            $totalPoints = 100;
        }

        // Calculate points earned based on performance
        $pointsEarned = ($totalPoints > 0) ? round(($score / $totalPoints) * $activity->points_reward) : $activity->points_reward;

        // Log the activity
        ActivityLog::create([
            'child_id' => $child->id,
            'activity_id' => $activity->id,
            'details' => json_encode(['score' => $score, 'total_points' => $totalPoints]),
            'points_earned' => $pointsEarned,
            'completed_at' => now(),
        ]);

        // Update child points
        /** @var \App\Models\Child $child */
        $child->increment('points', $pointsEarned);

        return redirect()->route('child.dashboard')->with('success', "Great job! You scored {$score}/{$totalPoints} and earned {$pointsEarned} points!");
    }
}
