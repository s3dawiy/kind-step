@extends('emails.layout')

@section('content')
    <div class="badge badge-success">Request Received</div>
    <h2 style="margin-top: 10px;">Welcome, {{ $user->name }}!</h2>
    <p>Thank you for registering with KIND STEP. We have received your request to join as a
        <strong>{{ $user->role === 'doctor' ? 'Specialist' : 'Parent' }}</strong>.</p>

    <div class="data-box">
        <h3 style="margin-top: 0; font-size: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Submitted
            Details:</h3>
        @foreach($details as $label => $value)
            <div class="data-row">
                <span class="data-label">{{ $label }}:</span>
                <span class="data-value">{{ $value }}</span>
            </div>
        @endforeach
    </div>

    <p>Our team is currently reviewing the information provided to ensure the highest standards of quality and safety. We
        will send you another email as soon as your request status is updated.</p>

    <div style="text-align: center;">
        <a href="{{ config('app.url') }}" class="button">Visit website</a>
    </div>
@endsection