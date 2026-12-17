<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizBuilderController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('doctor_id', Auth::id())->withCount('questions')->get();
        return view('doctor.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        return view('doctor.quizzes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'condition_focus' => 'required|in:OCD,ADHD,All',
            'difficulty_level' => 'required|integer|min:1|max:5',
            'points_reward' => 'required|integer|min:1',
        ]);

        // 1. Create the base Activity
        $activity = Activity::create([
            'type' => 'quiz',
            'title' => $request->title,
            'description' => $request->description,
            'points_reward' => $request->points_reward,
            'condition_focus' => $request->condition_focus,
            'difficulty_level' => $request->difficulty_level,
        ]);

        // 2. Create the Quiz
        $quiz = Quiz::create([
            'doctor_id' => Auth::id(),
            'activity_id' => $activity->id,
            'title' => $request->title,
            'settings' => json_encode(['time_limit' => $request->time_limit ?? 0]),
        ]);

        return redirect()->route('doctor.quizzes.show', $quiz->id)->with('success', 'Quiz created successfully. Now add some questions.');
    }

    public function show(Quiz $quiz)
    {
        if ($quiz->doctor_id !== Auth::id()) abort(403);
        
        $quiz->load('questions', 'activity');
        return view('doctor.quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz)
    {
        if ($quiz->doctor_id !== Auth::id()) abort(403);
        
        return view('doctor.quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        if ($quiz->doctor_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'condition_focus' => 'required|in:OCD,ADHD,All',
            'difficulty_level' => 'required|integer|min:1|max:5',
            'points_reward' => 'required|integer|min:1',
        ]);

        $quiz->update(['title' => $request->title]);
        if($quiz->activity) {
            $quiz->activity->update([
                'title' => $request->title,
                'description' => $request->description,
                'condition_focus' => $request->condition_focus,
                'difficulty_level' => $request->difficulty_level,
                'points_reward' => $request->points_reward,
            ]);
        }

        return redirect()->route('doctor.quizzes.index')->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Quiz $quiz)
    {
        if ($quiz->doctor_id !== Auth::id()) abort(403);

        if($quiz->activity) {
            $quiz->activity->delete(); // This handles cascade if set up, or just deletes activity
        }
        $quiz->delete();

        return redirect()->route('doctor.quizzes.index')->with('success', 'Quiz deleted successfully.');
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        if ($quiz->doctor_id !== Auth::id()) abort(403);

        $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:mcq,text,true_false',
            'points' => 'required|integer|min:1',
        ]);

        $options = null;
        $correct = null;

        if ($request->type === 'mcq') {
            $options = json_encode($request->options); // associative array ['a' => 'Option A', 'b' => 'Option B']
            $correct = json_encode($request->correct_option); 
        } elseif ($request->type === 'true_false') {
            $options = json_encode(['true' => 'True', 'false' => 'False']);
            $correct = json_encode($request->correct_boolean); // "true" or "false"
        } else {
            // text type
            $correct = json_encode($request->correct_text);
        }

        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $request->question,
            'type' => $request->type,
            'options' => $options,
            'correct' => $correct,
            'points' => $request->points,
        ]);

        return redirect()->route('doctor.quizzes.show', $quiz->id)->with('success', 'Question added.');
    }

    public function destroyQuestion(QuizQuestion $question)
    {
        $quiz = $question->quiz;
        if ($quiz->doctor_id !== Auth::id()) abort(403);

        $question->delete();

        return redirect()->route('doctor.quizzes.show', $quiz->id)->with('success', 'Question removed.');
    }
}
