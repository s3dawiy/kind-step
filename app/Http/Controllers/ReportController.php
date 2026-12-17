<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function generateForDoctor($id)
    {
        /** @var User $doctor */
        $doctor = Auth::guard('web')->user();
        $child = Child::where('doctor_id', $doctor->id)->findOrFail($id);
        return $this->showReport($child, 'doctor');
    }

    public function generateForParent($id)
    {
        /** @var User $parent */
        $parent = Auth::guard('web')->user();
        $child = $parent->children()->findOrFail($id);
        return $this->showReport($child, 'parent');
    }

    private function showReport(Child $child, $viewerRole)
    {
        // Aggregate statistics
        $totalSessions = $child->sessions()->count();
        $totalTimeSpent = $child->sessions()->sum('duration'); // in seconds
        
        $activityStats = $child->logs()
            ->selectRaw('activity_id, COUNT(*) as attempts, AVG(score) as avg_score, SUM(points_earned) as total_points, MAX(score) as best_score')
            ->with('activity')
            ->groupBy('activity_id')
            ->get();

        $overallSuccessRate = $child->logs()->avg('score') ?? 0;
        
        // For a more visual report, we might group by type (Game, Video, Quiz)
        $byType = $child->logs()
            ->join('activities', 'activity_logs.activity_id', '=', 'activities.id')
            ->selectRaw('activities.type, COUNT(*) as count, AVG(score) as avg_score')
            ->groupBy('activities.type')
            ->get();

        // 30-day Trend Data
        $trendData = $child->logs()
            ->where('completed_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(completed_at) as date, AVG(score) as avg_score, SUM(points_earned) as points')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $recentLogs = $child->logs()->with('activity')->orderBy('completed_at', 'desc')->take(25)->get();

        return view('reports.show', compact('child', 'viewerRole', 'totalSessions', 'totalTimeSpent', 'activityStats', 'overallSuccessRate', 'byType', 'trendData', 'recentLogs'));
    }
}
