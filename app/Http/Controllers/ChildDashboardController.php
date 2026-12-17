<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ChildDashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\Child|null $child */
        $child = Auth::guard('child')->user();
        if (!$child) {
            return redirect()->route('child.login');
        }

        $child->load(['plan', 'logs.activity']);

        // Identify activities suited for the child's condition
        // If condition is 'Both', show activities meant for ADHD, OCD, or All
        $conditionQ = Activity::query();
        if ($child->condition !== 'Both') {
            $conditionQ->whereIn('condition_focus', [$child->condition, 'All']);
        }

        // Determine available activities based on difficulty and payment status
        // Usually difficulty progression from plan affects this, but for now we fetch all relevant
        $activities = $conditionQ->orderBy('difficulty_level')->get();

        $completedLogs = $child->logs;
        $completedTodayGameIds = $completedLogs->where('completed_at', '>=', now()->startOfDay())
                                               ->where('activity.type', 'game')
                                               ->pluck('activity_id')->toArray();
        $completedLifetimeIds = $completedLogs->whereIn('activity.type', ['video', 'quiz'])
                                              ->pluck('activity_id')->toArray();

        foreach ($activities as $activity) {
            $type = strtolower($activity->type);
            if ($type === 'game') {
                $activity->is_completed = in_array($activity->id, $completedTodayGameIds);
            } else {
                $activity->is_completed = in_array($activity->id, $completedLifetimeIds);
            }
        }

        // Calculate progress (e.g., total points or number of completed activities)
        $completedGames = $child->logs->where('activity.type', 'game')->count();
        $completedVideos = $child->logs->where('activity.type', 'video')->count();
        $completedQuizzes = $child->logs->where('activity.type', 'quiz')->count();

        // Check if access is expired
        if ($child->isAccessExpired()) {
            return redirect()->route('child.login')->withErrors(['username' => 'Your access has expired. Please ask your parents to contact the doctor.']);
        }

        return view('child.dashboard', compact('child', 'activities', 'completedGames', 'completedVideos', 'completedQuizzes'));
    }
}
