<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use App\Mail\StatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailSettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'email_registration_enabled' => Setting::get('email_registration_enabled', true),
            'email_admin_alerts_enabled' => Setting::get('email_admin_alerts_enabled', true),
            'email_status_updates_enabled' => Setting::get('email_status_updates_enabled', true),
            'admin_alert_email' => Setting::get('admin_alert_email', config('mail.from.address')),
        ];

        return view('admin.settings.email', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'admin_alert_email' => 'required|email',
        ]);

        Setting::set('email_registration_enabled', $request->has('email_registration_enabled'));
        Setting::set('email_admin_alerts_enabled', $request->has('email_admin_alerts_enabled'));
        Setting::set('email_status_updates_enabled', $request->has('email_status_updates_enabled'));
        Setting::set('admin_alert_email', $request->admin_alert_email);

        return back()->with('success', 'Email settings updated successfully.');
    }

    public function sendTestEmail()
    {
        try {
            Mail::to(auth()->user()->email)->send(new StatusNotification('active', 'doctor'));
            return back()->with('success', 'Test email sent successfully to ' . auth()->user()->email);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }
}
