<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusNotification;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'parents' => \App\Models\User::where('role', 'parent')->count(),
            'doctors' => \App\Models\User::where('role', 'doctor')->whereHas('doctorProfile', fn($q) => $q->where('is_verified', true))->count(),
            'pending_doctors' => \App\Models\User::where('role', 'doctor')->whereHas('doctorProfile', fn($q) => $q->where('is_verified', false))->count(),
            'children' => \App\Models\Child::count(),
            'activities' => \App\Models\Activity::count(),
            'total_revenue' => \App\Models\Payment::where('status', 'success')->sum('amount'),
            'active_subscriptions' => \App\Models\Subscription::where('status', 'active')->count(),
            'pending_payments' => \App\Models\Payment::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        $doctors = \App\Models\User::where('role', 'doctor')->with(['doctorProfile'])->get();
        $parents = \App\Models\User::where('role', 'parent')->get();
        $children = \App\Models\Child::with(['parent', 'doctor', 'plan'])->get();
        $allDoctors = \App\Models\User::where('role', 'doctor')->whereHas('doctorProfile', fn($q) => $q->where('is_verified', true))->get();

        return view('admin.users.index', compact('doctors', 'parents', 'children', 'allDoctors'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,parent,doctor',
            'address' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'role', 'address'));

        if ($user->role === 'doctor' && $user->doctorProfile) {
            $user->doctorProfile->update($request->only('price'));
        }

        return back()->with('success', 'User updated successfully.');
    }

    public function updateChildDoctor(Request $request, $id)
    {
        $child = \App\Models\Child::findOrFail($id);
        $request->validate(['doctor_id' => 'nullable|exists:users,id']);

        $child->update(['doctor_id' => $request->doctor_id]);

        return back()->with('success', 'Child doctor updated successfully.');
    }

    public function updateChild(Request $request, $id)
    {
        $child = \App\Models\Child::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'condition' => 'required|string|max:255',
            'doctor_id' => 'nullable|exists:users,id',
        ]);

        $child->update($request->only('name', 'birth_date', 'condition', 'doctor_id'));

        return back()->with('success', 'Child details updated successfully.');
    }

    public function pendingDoctors()
    {
        $doctors = \App\Models\User::where('role', 'doctor')
            ->whereHas('doctorProfile', fn($q) => $q->where('is_verified', false))
            ->with('doctorProfile')
            ->get();

        return view('admin.doctors.pending', compact('doctors'));
    }

    public function approveDoctor($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->doctorProfile->update(['is_verified' => true]);
        $user->update(['status' => 'active']);

        if (\App\Models\Setting::get('email_status_updates_enabled', true)) {
            try {
                Mail::to($user->email)->send(new StatusNotification('active', 'doctor'));
            } catch (\Exception $e) {
                Log::error('Approval Email Error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Doctor approved successfully.');
    }

    public function rejectDoctor(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $user = \App\Models\User::findOrFail($id);

        // Block the user account instead of deleting
        $user->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason
        ]);

        if (\App\Models\Setting::get('email_status_updates_enabled', true)) {
            try {
                Mail::to($user->email)->send(new StatusNotification('rejected', 'doctor', $request->reason));
            } catch (\Exception $e) {
                Log::error('Rejection Email Error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Doctor application rejected and account blocked.');
    }

    public function pendingPayments()
    {
        $payments = \App\Models\Payment::where('status', 'pending')
            ->with(['parent', 'child'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.payments.pending', compact('payments'));
    }

    public function approvePayment($id)
    {
        $payment = \App\Models\Payment::findOrFail($id);
        
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Payment is not pending.');
        }

        $payment->update(['status' => 'success']);

        $expiresAt = now()->addMonth();

        $childrenToUpdate = collect();
        if ($payment->target_type === 'all') {
            $childrenToUpdate = \App\Models\Child::where('parent_id', $payment->parent_id)->get();
        } else {
            $childrenToUpdate->push($payment->child);
        }

        foreach ($childrenToUpdate as $child) {
            /** @var \App\Models\Child $child */
            if ($child) {
                \App\Models\Subscription::create([
                    'parent_id' => $payment->parent_id,
                    'child_id' => $child->id,
                    'plan' => 'monthly',
                    'status' => 'active',
                    'started_at' => now(),
                    'expires_at' => $expiresAt,
                ]);

                $child->update([
                    'payment_status' => 'paid',
                    'access_expiry' => $expiresAt,
                    'money_paid' => $child->money_paid + ($payment->amount / count($childrenToUpdate)),
                ]);
            }
        }

        return back()->with('success', 'Payment approved and subscriptions activated.');
    }

    public function rejectPayment($id)
    {
        $payment = \App\Models\Payment::findOrFail($id);
        $payment->update(['status' => 'failed']);
        return back()->with('success', 'Payment rejected.');
    }
}
