<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\Child;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function show($id)
    {
        $activity = Activity::where('type', 'video')->findOrFail($id);
        $child = Child::findOrFail(session('child_id'));

        // Prevent rewrites
        $alreadyWatched = ActivityLog::where('child_id', $child->id)->where('activity_id', $activity->id)->exists();
        if ($alreadyWatched) {
            return redirect()->route('child.dashboard')->with('error', 'You have already watched this video!');
        }

        // Access check
        if ($activity->difficulty_level > 1 && $child->payment_status === 'unpaid') {
            return redirect()->route('child.dashboard')
                ->withErrors(['access' => 'This is a premium video. Ask your parents to unlock it!']);
        }

        return view('child.video', compact('activity'));
    }

    public function finish(Request $request, $id)
    {
        $request->validate([
            'completion_time' => 'required|numeric'
        ]);

        $activity = Activity::where('type', 'video')->findOrFail($id);
        $child = Child::findOrFail(session('child_id'));

        $alreadyWatched = ActivityLog::where('child_id', $child->id)->where('activity_id', $activity->id)->exists();
        if ($alreadyWatched) {
            return redirect()->route('child.dashboard')->with('error', 'You have already watched this video!');
        }

        $earned_points = $activity->points_reward;

        ActivityLog::create([
            'child_id' => $child->id,
            'activity_id' => $activity->id,
            'score' => 100, // Concept of score doesn't really apply to videos usually
            'completion_time' => $request->completion_time,
            'points_earned' => $earned_points,
            'completed_at' => now(),
        ]);

        $child->increment('points', $earned_points);

        return redirect()->route('child.dashboard')->with('success', "Video completed! You earned $earned_points points!");
    }
}
