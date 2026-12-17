<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(Request $request)
    {
        $childId = $request->query('child_id');
        $child = Child::where('parent_id', Auth::id())->findOrFail($childId);
        
        return view('parent.checkout', compact('child'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'child_id' => 'required', // can be "all"
            'plan' => 'required|string',
            'amount' => 'required|numeric',
            'method' => 'required|in:vodafone_cash,instapay',
            'sender_number' => 'required|string|max:50',
            'receipt' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $childId = null;
        $targetType = 'single';
        if ($request->child_id === 'all') {
            $targetType = 'all';
        } else {
            $child = Child::where('parent_id', Auth::id())->findOrFail($request->child_id);
            $childId = $child->id;
        }

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            /** @var \Illuminate\Http\UploadedFile $file */
            $file = $request->file('receipt');
            $receiptPath = $file->store('receipts', 'public');
        }

        // Store pending payment
        Payment::create([
            'parent_id' => Auth::id(),
            'child_id' => $childId,
            'target_type' => $targetType,
            'amount' => $request->amount,
            'method' => $request->method,
            'sender_number' => $request->sender_number,
            'receipt_path' => $receiptPath,
            'status' => 'pending',
            'gateway_reference' => 'MANUAL-' . uniqid(),
        ]);

        return redirect()->route('parent.dashboard')->with('success', 'Your payment receipt has been submitted! Waiting for Admin verification.');
    }
}
