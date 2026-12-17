@php
    $logo = \App\Models\Setting::where('key', 'logo')->first()?->value;
@endphp
<img src="{{ $logo ? asset('storage/' . $logo) : asset('logo.svg') }}" {{ $attributes }}>