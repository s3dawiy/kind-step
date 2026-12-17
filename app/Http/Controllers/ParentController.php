<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->status === 'pending') {
            return view('auth.waiting-approval', ['type' => 'parent']);
        }

        if ($user->status === 'rejected') {
            $reason = $user->rejection_reason;
            return view('auth.rejected', compact('reason'));
        }

        // Eager load child data to avoid N+1 and ensure we have what the view expects
        $children = $user->children()->with(['plan', 'doctor'])->get();
        return view('parent.dashboard', compact('children'));
    }

    public function showDoctorSelection()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->status !== 'rejected') {
            return redirect()->route('parent.dashboard');
        }

        $doctors = \App\Models\User::where('role', 'doctor')
            ->where('status', 'active')
            ->with('doctorProfile')
            ->get();

        // Previous doctor is the one currently linked to the child
        $previousDoctorId = $user->children()->first()?->doctor_id;

        return view('parent.choose-doctor', compact('doctors', 'previousDoctorId'));
    }

    public function reassignDoctor(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();
        $child = $user->children()->first();

        if ($child) {
            $child->update([
                'doctor_id' => $request->doctor_id,
                'is_approved_by_doctor' => false,
            ]);
        }

        $user->update([
            'status' => 'pending',
            'rejection_reason' => null
        ]);

        return redirect()->route('parent.dashboard')->with('success', 'Request sent to specialist for review.');
    }

    public function childProgress($id)
    {
        $child = \Illuminate\Support\Facades\Auth::user()->children()->with(['sessions', 'logs.activity', 'plan'])->findOrFail($id);
        return view('parent.child-progress', compact('child'));
    }

    public function checkout()
    {
        // Simple checkout view
        return view('parent.checkout');
    }

    public function checkoutAll()
    {
        $isAll = true;
        // Mock child object just for UI compatibility, or handle in blade
        $child = \Illuminate\Support\Facades\Auth::user()->children()->first(); 
        if (!$child) {
            return redirect()->route('parent.dashboard')->with('error', 'You need to add a child first.');
        }

        return view('parent.checkout', compact('isAll', 'child'));
    }

    public function processPayment(Request $request)
    {
        // Simulate payment processing
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Update all children to paid for 1 month
        foreach ($user->children as $child) {
            $child->update([
                'payment_status' => 'paid',
                'money_paid' => $child->money_paid + 29.99,
                'access_expiry' => now()->addMonth(),
            ]);
        }

        return redirect()->route('parent.dashboard')->with('success', 'Payment successful! Premium access unlocked.');
    }

    public function billing()
    {
        $payments = \App\Models\Payment::where('parent_id', \Illuminate\Support\Facades\Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('parent.billing', compact('payments'));
    }

    public function createChild()
    {
        $doctors = \App\Models\User::where('role', 'doctor')->where('status', 'active')->get();
        return view('parent.child-create', compact('doctors'));
    }

    public function storeChild(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:children,username|max:255',
            'password' => 'required|string|min:6',
            'birth_date' => 'required|date',
            'condition' => 'required|in:ADHD,OCD,Both',
            'doctor_id' => 'required|exists:users,id',
        ]);

        $child = \Illuminate\Support\Facades\Auth::user()->children()->create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => bcrypt($request->password), // Password cast to hashed handles this, but bcrypt is safe
            'birth_date' => $request->birth_date,
            'condition' => $request->condition,
            'doctor_id' => $request->doctor_id,
            'is_approved_by_doctor' => false,
            'points' => 0,
        ]);

        return redirect()->route('parent.dashboard')->with('success', 'Child added successfully! Awaiting doctor approval.');
    }

    public function editChild($id)
    {
        $child = \Illuminate\Support\Facades\Auth::user()->children()->findOrFail($id);
        $doctors = \App\Models\User::where('role', 'doctor')->where('status', 'active')->get();
        return view('parent.child-edit', compact('child', 'doctors'));
    }

    public function updateChild(Request $request, $id)
    {
        $child = \Illuminate\Support\Facades\Auth::user()->children()->findOrFail($id);

        $request->validate([
            'password' => 'nullable|string|min:6',
            'doctor_id' => 'required|exists:users,id',
        ]);

        $needsApproval = false;
        $message = 'Child updated successfully.';

        if ($child->doctor_id != $request->doctor_id) {
            $child->doctor_id = $request->doctor_id;
            $child->is_approved_by_doctor = false;
            $needsApproval = true;
            $message .= ' Doctor changed, waiting for new doctor approval.';
        }

        if ($request->filled('password')) {
            // Always create a pending request when the parent submits a password
            $child->pending_password = bcrypt($request->password);
            $child->is_approved_by_doctor = false;
            $needsApproval = true;
            $message .= ' Password change requested, waiting for doctor approval.';
        }

        $child->save();

        return redirect()->route('parent.dashboard')->with('success', $message);
    }
}
