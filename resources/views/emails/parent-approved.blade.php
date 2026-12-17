<x-mail::message>
# Connection Approved

Great news! The doctor has approved your connection request.

You can now log in to the platform to communicate with the doctor and track your child's progress.

<x-mail::button :url="config('app.url') . '/login'">
Log in to Platform
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>
