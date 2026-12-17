<x-guest-layout>
    <div class="max-w-xl mx-auto py-2 px-4 shadow-none">
        <div
            class="glass-card p-6 md:p-10 rounded-[3rem] border-2 border-white text-center space-y-6 shadow-[0_40px_100px_rgba(79,70,229,0.1)]">
            <!-- Luxury Animated Loader -->
            <div class="relative w-20 h-20 mx-auto">
                <div class="absolute inset-0 bg-indigo-600/10 rounded-[1.8rem] animate-[ping_3s_infinite] opacity-50">
                </div>
                <div
                    class="relative w-full h-full bg-white rounded-[1.8rem] flex items-center justify-center text-3xl text-indigo-600 shadow-xl ring-4 ring-indigo-50/50">
                    <i class="fas fa-stethoscope animate-[pulse_2s_infinite]"></i>
                </div>
            </div>

            <div class="space-y-3">
                <h1 class="text-2xl font-black text-slate-900 tracking-tighter">{{ __('Review in Progress') }}</h1>
                <p class="text-slate-600 font-medium text-[12px] leading-relaxed max-w-xs mx-auto">
                    @if($type === 'doctor')
                        {{ __('Our clinical auditors are currently verifying your professional credentials. You\'ll receive a notification once approved.') }}
                    @else
                        {{ __('Your connection request is awaiting approval from your selected expert. You\'ll be notified as soon as they confirm.') }}
                    @endif
                </p>
            </div>

            <div class="pt-4 border-t border-slate-50 space-y-4">
                <div class="flex items-center justify-center gap-6">
                    <div class="text-center">
                        <div class="text-lg font-black text-slate-900 leading-none">24h</div>
                        <div class="text-[8px] text-slate-400 font-black uppercase tracking-widest mt-1">
                            {{ __('Current ETA') }}
                        </div>
                    </div>
                    <div class="h-6 w-[1px] bg-slate-100"></div>
                    <div class="text-center">
                        <div class="text-lg font-black text-slate-900 leading-none">Security</div>
                        <div class="text-[8px] text-slate-400 font-black uppercase tracking-widest mt-1">
                            {{ __('Tier 1 Check') }}
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-3">
                    <div
                        class="p-3 bg-indigo-50/50 rounded-xl flex items-center justify-center gap-3 text-[9px] text-indigo-600 font-black uppercase tracking-[0.2em] border border-indigo-100 italic">
                        <i class="fas fa-shield-halved animate-bounce"></i>
                        {{ __('Encrypted Verification Active') }}
                    </div>

                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit"
                                class="w-full sm:w-64 h-12 bg-slate-900 text-white font-black rounded-xl shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3 mx-auto text-sm">
                                <i class="fas fa-power-off text-indigo-400"></i> {{ __('Logout and Close') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ url('/') }}"
                            class="inline-flex w-full sm:w-64 h-12 items-center justify-center bg-slate-900 text-white rounded-xl font-black shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-1 text-sm">
                            <i class="fas fa-house-medical mr-3"></i> {{ __('Return Home') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    <script>
        // Clear onboarding progress on successful submission
        localStorage.removeItem('onboarding_step');
        localStorage.removeItem('onboarding_form_data');
    </script>
</x-guest-layout>