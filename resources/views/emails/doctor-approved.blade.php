<x-mail::message>
# Account Approved

Congratulations! Your doctor account has been verified and approved by our administrators.

You can now log in using your Google account and access your dashboard to start managing patients.

<x-mail::button :url="config('app.url') . '/login'">
Go to Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>
