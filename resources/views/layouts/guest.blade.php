<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Medical App') }}</title>

    @php
        $favicon = \App\Models\Setting::where('key', 'favicon')->first()?->value;
    @endphp
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $favicon ? asset('storage/' . $favicon) : asset('icon.png') }}">
    <link rel="apple-touch-icon" href="{{ $favicon ? asset('storage/' . $favicon) : asset('icon.png') }}">

    <!-- Fonts (Robust Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts: Robust CDNs (Removed build directive to prevent local failures) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        indigo: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        },
                    }
                }
            }
        }
    </script>

    <!-- Vanilla CSS Premium Fallback (The WOW Factor) -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background-color: #F8FAFC;
            color: #0f172a;
            margin: 0;
        }

        .medical-gradient {
            background:
                radial-gradient(circle at 100% 0%, rgba(79, 70, 229, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 0% 100%, rgba(16, 185, 129, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.05) 0%, transparent 100%),
                #F8FAFC;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(255, 255, 255, 0.5);
            border-radius: 3rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }

        /* Premium Accent Gradients */
        .text-indigo-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Interactive Micro-animations */
        .hover-lift:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.12);
        }

        .btn-premium {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            box-shadow: 0 15px 35px -5px rgba(79, 70, 229, 0.3);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-premium:hover {
            box-shadow: 0 25px 50px -10px rgba(79, 70, 229, 0.5);
            transform: translateY(-4px);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(79, 70, 229, 0.1);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(79, 70, 229, 0.2);
        }
    </style>
</head>

<body class="antialiased selection:bg-indigo-100 selection:text-indigo-700">
    <div class="h-screen flex flex-col items-center medical-gradient px-4 overflow-hidden pt-4">
        <!-- Branding -->
        <div class="mb-2 transform transition-all duration-1000 animate-float shrink-0">
            <a href="/" class="flex flex-col items-center gap-2 group">
                <div
                    class="w-12 h-12 bg-white rounded-2xl shadow-xl flex items-center justify-center p-2 border border-indigo-50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                    <x-application-logo class="w-full h-full fill-current text-indigo-600" />
                </div>
                <span
                    class="text-[8px] font-black uppercase tracking-[0.5em] text-indigo-600 opacity-60 group-hover:opacity-100 transition-opacity">{{ config('app.name') }}</span>
            </a>
        </div>

        <main class="w-full max-w-7xl transition-all duration-700 overflow-hidden flex-grow min-h-0 pb-8">
            {{ $slot }}
        </main>

        <footer class="mt-auto mb-4 text-center shrink-0">
            <div class="inline-flex items-center gap-4 px-6 py-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em]">
                    &copy; {{ date('Y') }} {{ config('app.name') }} &bull; {{ __('Secure Clinical Flow') }}
                </span>
            </div>
        </footer>
    </div>
</body>

</html>