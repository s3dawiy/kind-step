@extends('emails.layout')

@section('content')
    <div class="badge" style="background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">System Alert</div>
    <h2 style="margin-top: 10px;">New Registration on Platform</h2>
    <p>A new user has registered on the KIND STEP platform.</p>

    <div class="data-box">
        <div class="data-row">
            <span class="data-label">Name:</span>
            <span class="data-value">{{ $user->name }}</span>
        </div>
        <div class="data-row">
            <span class="data-label">Email:</span>
            <span class="data-value">{{ $user->email }}</span>
        </div>
        <div class="data-row">
            <span class="data-label">Account Type:</span>
            <span class="data-value" style="text-transform: capitalize;">{{ $role }}</span>
        </div>
    </div>

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}/admin/dashboard" class="button">Go to Admin Dashboard</a>
    </div>
@endsection