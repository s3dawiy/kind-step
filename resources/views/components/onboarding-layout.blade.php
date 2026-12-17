<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Kind Step') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('icon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            margin: 0;
            overflow: hidden;
            background: transparent;
            font-family: 'Inter', sans-serif;
            height: 100vh;
        }

        .medical-gradient {
            background:
                radial-gradient(circle at 100% 0%, rgba(79, 70, 229, 0.15) 0%, transparent 45%),
                radial-gradient(circle at 0% 100%, rgba(16, 185, 129, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 100%),
                #f8fafc;
            height: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0;
            position: relative;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.02);
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.2);
            border-radius: 10px;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        .animate-shake {
            animation: shake 0.5s cubic-bezier(.36, .07, .19, .97) both;
        }
    </style>
</head>

<body class="antialiased">
    <div class="medical-gradient">
        <!-- Dashboard Branding -->
        <header class="w-full py-4 px-6 flex justify-between items-center z-20 shrink-0">
            <a href="/" class="flex items-center gap-2 group">
                <div
                    class="w-8 h-8 bg-white rounded-xl shadow-lg flex items-center justify-center p-1.5 border border-indigo-50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                    <x-application-logo class="w-full h-full fill-current text-indigo-600" />
                </div>
                <span
                    class="text-sm font-black uppercase tracking-widest text-indigo-600 group-hover:text-indigo-700 transition-colors">{{ config('app.name') }}</span>
            </a>
        </header>

        <main class="w-full flex-1 flex flex-col items-center justify-start overflow-y-auto px-4 py-2 custom-scrollbar">
            {{ $slot }}
        </main>

        <footer class="mt-auto mb-2 text-center shrink-0">
            <div class="inline-flex items-center gap-4 px-6 py-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em]">
                    &copy; {{ date('Y') }} {{ config('app.name') }} &bull; {{ __('Secure Clinical Flow') }}
                </span>
            </div>
        </footer>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>