<x-guest-layout>
    <div class="max-w-xl mx-auto py-2 px-4 shadow-2xl shadow-indigo-100/20">
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <div class="glass-card p-8 md:p-10 rounded-[3rem] border-2 border-white text-center space-y-6">
            <!-- Branding / Icon -->
            <div
                class="w-16 h-16 bg-gradient-to-br from-indigo-50 to-white rounded-2xl flex items-center justify-center text-3xl text-indigo-600 mx-auto shadow-inner ring-4 ring-indigo-50/50">
                <i class="fas fa-shield-heart"></i>
            </div>

            <div class="space-y-2">
                <h1 class="text-4xl font-black text-slate-900 tracking-tighter">{{ __('Secure Portal') }}</h1>
                <p class="text-slate-500 font-medium text-base leading-relaxed">
                    {{ __('Access your specialized medical workspace with a single click.') }}
                </p>
            </div>

            <div class="pt-2">
                <a href="{{ route('auth.google') }}"
                    class="group w-full h-16 inline-flex justify-center items-center bg-white border-2 border-slate-100 rounded-2xl shadow-sm hover:shadow-xl hover:shadow-indigo-100 transition-all duration-500 hover:-translate-y-1 active:scale-95 text-lg font-black text-slate-900 gap-4">
                    <div
                        class="w-8 h-8 bg-white rounded-lg shadow-sm flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                fill="#4285F4" />
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="#34A853" />
                            <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"
                                fill="#FBBC05" />
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.66l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                fill="#EA4335" />
                        </svg>
                    </div>
                    <span>{{ __('Continue with Google') }}</span>
                </a>
            </div>

            <div class="pt-4 border-t border-slate-50">
                <div class="flex flex-col items-center gap-2">
                    <div
                        class="flex items-center gap-2 text-emerald-500 bg-emerald-50 px-4 py-1 rounded-full border border-emerald-100">
                        <i class="fas fa-lock text-[8px]"></i>
                        <span
                            class="text-[8px] font-black uppercase tracking-[0.2em]">{{ __('HIPAA Compliant') }}</span>
                    </div>
                    <p class="text-[8px] text-slate-300 font-bold uppercase tracking-widest text-center">
                        {{ __('Authorized access only. All sessions are encrypted.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>