<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardManagerController extends Controller
{
    public function index()
    {
        $rewards = Reward::latest()->get();
        return view('admin.rewards.index', compact('rewards'));
    }

    public function create()
    {
        return view('admin.rewards.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'points_cost' => 'required|integer|min:1',
            'icon' => 'required|string|max:50',
            'type' => 'required|in:digital,physical,badge',
        ]);

        Reward::create($request->all());

        return redirect()->route('admin.rewards.index')->with('success', 'Reward created successfully.');
    }

    public function edit(Reward $reward)
    {
        return view('admin.rewards.edit', compact('reward'));
    }

    public function update(Request $request, Reward $reward)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'points_cost' => 'required|integer|min:1',
            'icon' => 'required|string|max:50',
            'type' => 'required|in:digital,physical,badge',
        ]);

        $reward->update($request->all());

        return redirect()->route('admin.rewards.index')->with('success', 'Reward updated successfully.');
    }

    public function destroy(Reward $reward)
    {
        $reward->delete();

        return redirect()->route('admin.rewards.index')->with('success', 'Reward deleted successfully.');
    }
}
