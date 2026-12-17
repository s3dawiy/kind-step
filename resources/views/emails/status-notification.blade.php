@extends('emails.layout')

@section('content')
    @if($status === 'active')
        <div class="badge badge-success">Application Approved</div>
        <h2 style="margin-top: 10px;">Great News!</h2>

        @if($role === 'doctor')
            <p>Your account as a specialist has been activated on KIND STEP. You can now log in and start monitoring cases.</p>
        @else
            <p>The doctor has approved your connection request. You can now begin the follow-up journey.</p>

            @if(!empty($childData))
                <div class="data-box">
                    <h3 style="margin-top: 0; font-size: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Child Login
                        Credentials:</h3>
                    <div class="data-row">
                        <span class="data-label">Username:</span>
                        <span class="data-value">{{ $childData['username'] }}</span>
                    </div>
                    <div class="data-row">
                        <span class="data-label">Password:</span>
                        <span class="data-value">{{ $childData['password'] }}</span>
                    </div>
                    <p style="font-size: 10px; color: #ef4444; margin-top: 10px; font-weight: bold;">Please keep these credentials safe.
                    </p>
                </div>
            @endif
        @endif

        <div style="text-align: center;">
            <a href="{{ config('app.url') }}/login" class="button">Log In Now</a>
        </div>

    @else
        <div class="badge badge-error">Status Update</div>
        <h2 style="margin-top: 10px;">We Regret to Inform You</h2>

        <p>After reviewing your application, we are unable to accept it at this time.</p>

        <div class="data-box" style="border-left: 4px solid #ef4444;">
            <span class="data-label">Rejection Reason:</span><br>
            <p class="data-value" style="font-style: italic; margin-top: 5px;">"{{ $reason }}"</p>
        </div>

        @if($role === 'doctor')
            <p style="color: #ef4444; font-weight: bold;">Please be informed that this account has been blocked from registering
                again due to violation of platform standards.</p>
        @else
            <p>You can try again with another doctor or review your data and send it to the same doctor again.</p>
            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/login" class="button">Change Doctor</a>
            </div>
        @endif
    @endif
@endsection