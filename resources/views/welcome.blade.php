<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>kind step</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('icon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('icon.png') }}">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS (CDN for immediate rendering) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            900: '#0c4a6e',
                        }
                    },
                    animation: {
                        'bounce-slow': 'bounce 3s infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .hero-bg {
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e0f2fe' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>

<body class="antialiased bg-white text-gray-800 font-sans h-screen overflow-hidden">

    <div class="flex flex-col h-full hero-bg overflow-hidden relative">
        <!-- Navigation -->
        <nav class="w-full z-20 bg-transparent py-4 shrink-0">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('logo.svg') }}" class="w-8 h-8 object-contain transform rotate-3" alt="Logo">
                    <span class="text-xl font-bold text-gray-900 tracking-tight">kind<span
                            class="text-brand-600">step</span></span>
                </div>
                <div class="space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="font-semibold text-gray-700 hover:text-brand-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="hidden md:inline-block font-semibold text-gray-700 hover:text-brand-600 transition">Log
                                in</a>
                            @if (Route::has('selection.role'))
                                <a href="{{ route('selection.role') }}"
                                    class="px-6 py-2.5 bg-brand-600 text-white font-semibold rounded-full shadow-md hover:bg-brand-500 hover:shadow-lg transition transform hover:-translate-y-0.5">Get
                                    Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="relative flex-1 flex items-center overflow-hidden">
            <!-- Decor blobs -->
            <div
                class="absolute top-20 right-0 -mr-20 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float">
            </div>
            <div class="absolute -bottom-32 -left-20 w-96 h-96 bg-brand-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"
                style="animation-delay: 2s"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-yellow-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"
                style="animation-delay: 4s"></div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full grid lg:grid-cols-2 gap-12 items-center">

                <!-- Left Content -->
                <div class="text-center lg:text-left">
                    <div
                        class="inline-block px-4 py-1.5 bg-brand-50 text-brand-700 font-semibold rounded-full text-xs mb-4 border border-brand-100 shadow-sm">
                        ✨ Empowering Every Child's Journey
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-4">
                        Unlock Your Child's <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-purple-600">Full
                            Potential</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-6 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        A scientifically designed platform supporting children with <span
                            class="font-bold text-gray-800">OCD</span> and <span
                            class="font-bold text-gray-800">ADHD</span>. We combine medical expertise with gamified
                        learning.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('selection.role') }}"
                            class="px-6 py-3 bg-gray-900 text-white font-bold rounded-xl shadow-xl hover:bg-gray-800 transition transform hover:scale-105 flex items-center justify-center gap-2">
                            <span>Parents & Doctors</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="relative hidden lg:block">
                    <div
                        class="relative glass-card p-6 rounded-3xl shadow-2xl transform rotate-1 hover:rotate-0 transition duration-500">
                        <!-- Fake UI Elements -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-yellow-400 flex items-center justify-center text-xl shadow-sm">
                                    👶</div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-sm">Kiddo's Progress</h3>
                                    <p class="text-xs text-gray-500">Daily Streak: 🔥 5 Days</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div
                                class="bg-gray-50 p-3 rounded-xl border border-gray-100 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-xs">
                                        🎮</div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-xs">Focus Master Game</p>
                                    </div>
                                </div>
                                <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- CTA for Child -->
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('child.login') }}"
                                class="block w-full py-3 bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-bold text-center rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                                🧒 Enter Kids Zone
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <footer class="py-4 shrink-0 transition-all duration-700">
            <div
                class="max-w-7xl mx-auto px-6 text-center text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                <p>&copy; {{ date('Y') }} kind step Monitor. Designed with ❤️ for kids.</p>
            </div>
        </footer>
    </div>

</body>

</html>