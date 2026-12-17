<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\Child;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show($id)
    {
        $activity = Activity::where('type', 'game')->findOrFail($id);
        $childId = session('child_id');
        
        // Ensure child hasn't played this game today
        $playedToday = ActivityLog::where('child_id', $childId)
                                  ->where('activity_id', $activity->id)
                                  ->whereDate('completed_at', now()->toDateString())
                                  ->exists();
        if ($playedToday) {
            return redirect()->route('child.dashboard')->with('error', 'You have already played this game today! Come back tomorrow.');
        }
        
        return view('child.game', compact('activity'));
    }

    public function finish(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|numeric',
            'completion_time' => 'required|numeric', // in seconds
            'moves' => 'nullable|numeric' // extract moves if available
        ]);

        $activity = Activity::where('type', 'game')->findOrFail($id);
        $child = Child::findOrFail(session('child_id'));

        // Prevent playing again today
        $recentLog = ActivityLog::where('child_id', $child->id)
                                ->where('activity_id', $activity->id)
                                ->whereDate('completed_at', now()->toDateString())
                                ->first();
        if ($recentLog) {
            return redirect()->route('child.dashboard')->with('error', 'You have already played this game today! Come back tomorrow.');
        }

        // Calculate exact points assigned to this game activity by the doctor/admin
        $earned_points = $activity->points_reward;
        
        $details = [
            'report_name' => 'Activity Type Breakdown',
            'moves' => $request->moves ?? 0,
            'completion_time_seconds' => $request->completion_time,
            'game_score' => $request->score
        ];

        // Save log
        ActivityLog::create([
            'child_id' => $child->id,
            'activity_id' => $activity->id,
            'score' => $request->score,
            'completion_time' => $request->completion_time,
            'points_earned' => $earned_points,
            'completed_at' => now(),
            'details' => $details
        ]);

        // Update total points
        $child->increment('points', $earned_points);

        return redirect()->route('child.dashboard')->with('success', "Great job! You earned $earned_points points!");
    }
}
