<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @php
        $favicon = \App\Models\Setting::where('key', 'favicon')->first()?->value;
    @endphp
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $favicon ? asset('storage/' . $favicon) : asset('icon.png') }}">
    <link rel="apple-touch-icon" href="{{ $favicon ? asset('storage/' . $favicon) : asset('icon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        indigo: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-indigo-50 dark:bg-gray-900 border-t-8 border-yellow-400">
        <!-- Child Specific Navigation -->
        <nav class="bg-white dark:bg-gray-800 shadow-sm border-b-4 border-indigo-100 dark:border-gray-700 relative z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <!-- Logo & Title -->
                    <div class="flex items-center gap-4">
                        <x-application-logo class="h-12 w-auto" />
                        <span class="font-extrabold text-2xl text-indigo-900 dark:text-gray-100 hidden sm:block">{{ __('KIDS ZONE') }}</span>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center gap-6">
                        <a href="{{ route('child.dashboard') }}" class="font-bold text-indigo-700 dark:text-indigo-300 hover:text-yellow-500 transition-colors hidden sm:block">
                            {{ __('HQ Dashboard') }}
                        </a>
                        <a href="{{ route('child.rewards') }}" class="font-bold text-indigo-700 dark:text-indigo-300 hover:text-yellow-500 transition-colors hidden sm:block">
                            {{ __('Rewards Shop') }}
                        </a>
                        <form method="POST" action="{{ route('child.logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 font-bold py-2 px-4 rounded-xl border border-red-200 transition-colors shadow-sm text-sm">
                                {{ __('EXIT') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
