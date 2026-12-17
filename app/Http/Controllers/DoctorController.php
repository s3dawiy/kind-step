<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusNotification;

class DoctorController extends Controller
{
    public function index()
    {
        $doctor = auth()->user();

        $patients = \App\Models\Child::with('parent')->where('doctor_id', $doctor->id)
            ->where('is_approved_by_doctor', true)
            ->get();

        $pendingPatients = \App\Models\Child::with('parent')
            ->where('doctor_id', $doctor->id)
            ->where('is_approved_by_doctor', false)
            ->get();

        return view('doctor.dashboard', compact('patients', 'pendingPatients'));
    }

    public function approvePatient($id)
    {
        $child = \App\Models\Child::where('doctor_id', auth()->id())->findOrFail($id);
        
        $updates = [
            'is_approved_by_doctor' => true,
        ];

        if ($child->pending_password) {
            $updates['password'] = $child->pending_password;
            $updates['pending_password'] = null;
        }

        $child->update($updates);

        // Update parent status to active and clear rejection reason when child is approved
        $child->parent->update([
            'status' => 'active',
            'rejection_reason' => null
        ]);

        if (\App\Models\Setting::get('email_status_updates_enabled', true)) {
            try {
                Mail::to($child->parent->email)->send(new StatusNotification('active', 'parent', null, [
                    'username' => $child->username,
                    'password' => 'Please use the password you chose during registration'
                ]));
            } catch (\Exception $e) {
                \Log::error('Parent Approval Email Error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Patient approved successfully. Parent account is now active.');
    }

    public function rejectPatient(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $child = \App\Models\Child::where('doctor_id', auth()->id())->findOrFail($id);

        $child->update([
            'is_approved_by_doctor' => false,
        ]);

        // Update parent status to rejected and store reason on parent
        $child->parent->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);

        if (\App\Models\Setting::get('email_status_updates_enabled', true)) {
            try {
                Mail::to($child->parent->email)->send(new StatusNotification('rejected', 'parent', $request->rejection_reason));
            } catch (\Exception $e) {
                \Log::error('Parent Rejection Email Error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Patient connection request rejected with reason.');
    }

    public function updatePlan(Request $request, $id)
    {
        $request->validate([
            'money_paid' => 'required|numeric|min:0',
            'access_days' => 'required|integer|min:1',
        ]);

        $child = \App\Models\Child::where('doctor_id', auth()->id())->findOrFail($id);

        $child->update([
            'money_paid' => $request->money_paid,
            'payment_status' => $request->money_paid > 0 ? 'paid' : 'unpaid',
            'access_expiry' => now()->addDays((int) $request->access_days),
        ]);

        return back()->with('success', 'Patient plan updated successfully.');
    }

    public function patientHistory($id)
    {
        $child = \App\Models\Child::where('doctor_id', auth()->id())
            ->with(['sessions', 'logs.activity'])
            ->findOrFail($id);

        return view('doctor.patient-history', compact('child'));
    }
}
