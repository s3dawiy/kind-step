<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\RedirectsBasedOnRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class GoogleAuthController extends Controller
{
    use RedirectsBasedOnRole;
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            Log::info('Google Auth Success', ['email' => $googleUser->email]);
        } catch (\Exception $e) {
            Log::error('Google Auth Failed', ['error' => $e->getMessage()]);
            return redirect('/login')->with('error', 'Google authentication failed.');
        }

        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            Log::info('Existing user found', ['id' => $user->id, 'role' => $user->role]);

            // Update Google ID if not set
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->id]);
            }

            // Mark as verified
            if (!$user->email_verified_at) {
                $user->update(['email_verified_at' => now()]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user);
        } else {
            Log::info('Unregistered user attempted login', ['email' => $googleUser->email]);
            return redirect()->route('selection.role')->with('error', 'هذا الحساب غير مسجل لدينا. يرجى اختيار نوع الحساب وإكمال بيانات التسجيل أولاً.');
        }
    }

}
