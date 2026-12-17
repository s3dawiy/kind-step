<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\TreatmentPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorPlanController extends Controller
{
    public function storeOrUpdate(Request $request, $id)
    {
        $request->validate([
            'plan_details' => 'required|string',
            'activities_list' => 'nullable|array',
            'difficulty_progression' => 'nullable|string',
        ]);

        /** @var User $doctor */
        $doctor = Auth::guard('web')->user();
        $child = Child::where('doctor_id', $doctor->id)->findOrFail($id);

        $plan = TreatmentPlan::updateOrCreate(
            ['child_id' => $child->id],
            [
                'plan_details' => $request->plan_details,
                'activities_list' => $request->activities_list ?? [],
                'difficulty_progression' => $request->difficulty_progression,
            ]
        );

        return back()->with('success', 'Treatment plan updated successfully.');
    }
}
