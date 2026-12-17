<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Child;
use Illuminate\Support\Facades\Hash;

class ChildController extends Controller
{
    public function index()
    {
        $child = Auth::guard('child')->user();
        if (!$child) {
            return redirect()->route('child.login');
        }

        $activities = \App\Models\Activity::paginate(20);
        return view('child.dashboard', compact('child', 'activities'));
    }

    public function loginForm()
    {
        return view('child.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $child = Child::where('username', $request->username)->first();

        if ($child && Hash::check($request->password, $child->password)) {
            // Check if approved by doctor
            if (!$child->is_approved_by_doctor) {
                return back()->withErrors(['username' => 'Your account is waiting for doctor approval.']);
            }

            // Check access expiry
            if ($child->isAccessExpired()) {
                return back()->withErrors(['username' => 'Your access has expired. Please contact your doctor to renew.']);
            }

            // Create a new login session record
            $session = \App\Models\ChildSession::create([
                'child_id' => $child->id,
                'login_at' => now(),
            ]);

            Auth::guard('child')->login($child);

            session([
                'session_id' => $session->id,
                'child_id'   => $child->id,
            ]);

            return redirect()->route('child.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials.']);
    }

    public function logout()
    {
        if (session()->has('session_id')) {
            $session = \App\Models\ChildSession::find(session('session_id'));
            if ($session) {
                $logoutAt = now();
                $duration = $logoutAt->isAfter($session->login_at) 
                    ? $logoutAt->diffInSeconds($session->login_at) 
                    : 0;
                $session->update([
                    'logout_at' => $logoutAt,
                    'duration' => $duration
                ]);
            }
        }

        Auth::guard('child')->logout();
        session()->forget(['session_id']);
        return redirect()->route('child.login');
    }
}
