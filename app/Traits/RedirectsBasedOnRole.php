<?php

namespace App\Traits;

trait RedirectsBasedOnRole
{
    /**
     * Redirect the given user to their role-appropriate dashboard.
     */
    protected function redirectBasedOnRole($user)
    {
        if ($user->role === 'pending') {
            return redirect()->route('selection.role');
        }

        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->role === 'doctor') {
            if (!$user->doctorProfile || !$user->doctorProfile->is_verified) {
                return redirect()->route('doctor.onboarding');
            }
            return redirect()->intended('/doctor/dashboard');
        }

        if ($user->role === 'parent') {
            return redirect()->intended('/dashboard');
        }

        if ($user->role === 'child') {
            return redirect()->intended('/child/dashboard');
        }

        return redirect()->intended('/dashboard');
    }
}
