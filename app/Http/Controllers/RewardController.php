<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\ChildReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RewardController extends Controller
{
    public function index()
    {
        $child = Auth::guard('child')->user();
        $rewards = Reward::all();
        $myRewards = $child->rewards()->with('reward')->latest()->get();

        return view('child.rewards', compact('rewards', 'myRewards', 'child'));
    }

    public function redeem(Request $request, $id)
    {
        $child = Auth::guard('child')->user();
        $reward = Reward::findOrFail($id);

        if ($child->points < $reward->points_cost) {
            return back()->with('error', 'You do not have enough points for this reward!');
        }

        // Transactional logic would be better here
        $child->decrement('points', $reward->points_cost);
        
        ChildReward::create([
            'child_id' => $child->id,
            'reward_id' => $reward->id,
            'redeemed_at' => now(),
        ]);

        return back()->with('success', "Congratulations! You've redeemed: {$reward->title}");
    }
}
