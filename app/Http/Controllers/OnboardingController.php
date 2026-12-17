<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DoctorProfile;
use App\Models\Child;
use App\Traits\RedirectsBasedOnRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationReceived;
use App\Mail\AdminRegistrationAlert;

class OnboardingController extends Controller
{
    use RedirectsBasedOnRole;
    public function showRoleSelection()
    {
        return view('auth.select-role');
    }

    public function storeRoleSelection(Request $request)
    {
        $request->validate([
            'role' => 'required|in:doctor,parent',
        ]);

        session(['selected_role' => $request->role]);

        if ($request->role === 'doctor') {
            return redirect()->route('doctor.onboarding');
        }

        if ($request->role === 'child') {
            return redirect()->route('child.login');
        }

        return redirect()->route('parent.onboarding');
    }


    public function showDoctorForm()
    {
        return view('auth.doctor-onboarding');
    }

    public function storeDoctorApplication(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'specialization' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'experience_years' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'qualification_proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $proofPath = $request->file('qualification_proof')->store('proofs', 'public');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'doctor',
            'status' => 'pending',
            'phone' => $request->phone,
            'password' => null, // Google only
        ]);

        DoctorProfile::create([
            'user_id' => $user->id,
            'specialization' => $request->specialization,
            'experience_years' => $request->experience_years,
            'price' => $request->price,
            'qualification_proof' => $proofPath,
            'is_verified' => false,
        ]);

        try {
            $adminAlertEmail = \App\Models\Setting::get('admin_alert_email', config('mail.from.address'));

            if (\App\Models\Setting::get('email_registration_enabled', true)) {
                Mail::to($user->email)->send(new RegistrationReceived($user, [
                    'Specialization' => $request->specialization,
                    'Experience' => $request->experience_years . ' Years',
                    'Consultation Fee' => $request->price . ' EGP',
                ]));
            }

            if (\App\Models\Setting::get('email_admin_alerts_enabled', true)) {
                Mail::to($adminAlertEmail)->send(new AdminRegistrationAlert($user, 'doctor'));
            }
        } catch (\Exception $e) {
            Log::error('Registration Email Error: ' . $e->getMessage());
        }

        return view('auth.waiting-approval', ['type' => 'doctor']);
    }

    public function showParentForm()
    {
        $doctors = User::where('role', 'doctor')
            ->whereHas('doctorProfile', function ($query) {
                $query->where('is_verified', true);
            })->with('doctorProfile')->get();

        return view('auth.parent-onboarding', compact('doctors'));
    }

    public function storeParentApplication(Request $request)
    {
        $request->validate([
            'parent_name' => 'required|string|max:255',
            'parent_email' => 'required|email|unique:users,email',
            'parent_phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'child_name' => 'required|string|max:255',
            'child_age' => 'required|integer|min:1|max:18',
            'condition' => 'required|in:OCD,ADHD,Both',
            'doctor_id' => 'required|exists:users,id',
            'child_username' => 'required|string|unique:children,username',
            'child_password' => 'required|string|min:6',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $user = User::create([
                    'name' => $request->parent_name,
                    'email' => $request->parent_email,
                    'phone' => $request->parent_phone,
                    'address' => $request->address,
                    'role' => 'parent',
                    'status' => 'pending',
                    'password' => null, // Google only
                ]);

                Child::create([
                    'parent_id' => $user->id,
                    'doctor_id' => $request->doctor_id,
                    'name' => $request->child_name,
                    'username' => $request->child_username,
                    'password' => $request->child_password, // Will be hashed by model cast
                    'condition' => $request->condition,
                    'birth_date' => now()->subYears($request->child_age),
                    'is_approved_by_doctor' => false,
                ]);

                try {
                    $adminAlertEmail = \App\Models\Setting::get('admin_alert_email', config('mail.from.address'));

                    if (\App\Models\Setting::get('email_registration_enabled', true)) {
                        Mail::to($user->email)->send(new RegistrationReceived($user, [
                            'Child Name' => $request->child_name,
                            'Condition' => $request->condition,
                            'Selected Specialist' => User::find($request->doctor_id)?->name,
                        ]));
                    }

                    if (\App\Models\Setting::get('email_admin_alerts_enabled', true)) {
                        Mail::to($adminAlertEmail)->send(new AdminRegistrationAlert($user, 'parent'));
                    }
                } catch (\Exception $e) {
                    Log::error('Registration Email Error: ' . $e->getMessage());
                }

                return view('auth.waiting-approval', ['type' => 'parent']);
            });
        } catch (\Exception $e) {
            Log::error('Parent onboarding failure: ' . $e->getMessage());
            return back()->withErrors(['error' => 'An unexpected error occurred. Please try again.'])->withInput();
        }
    }

    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'available' => !$exists,
            'status' => !$exists ? 'success' : 'error',
            'message' => $exists ? 'Email already registered' : 'Email is available'
        ]);
    }

    public function checkPhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ]);

        $exists = User::where('phone', $request->phone)->exists();

        return response()->json([
            'available' => !$exists,
            'status' => !$exists ? 'success' : 'error',
            'message' => $exists ? 'Phone number already registered' : 'Phone is available'
        ]);
    }

    public function checkUsername(Request $request)
    {
        $request->validate([
            'username' => 'required|string'
        ]);

        $exists = Child::where('username', $request->username)->exists();

        return response()->json([
            'available' => !$exists,
            'status' => !$exists ? 'success' : 'error',
            'message' => $exists ? 'Username already taken' : 'Username is available'
        ]);
    }
}
