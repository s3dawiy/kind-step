<x-guest-layout>
    <div class="max-w-xl mx-auto py-2 px-4 shadow-none">
        <div
            class="glass-card p-6 md:p-10 rounded-[3rem] border-2 border-white text-center space-y-6 shadow-[0_40px_100px_rgba(244,63,94,0.1)]">

            <!-- Rejection Status Icon -->
            <div class="relative w-20 h-20 mx-auto">
                <div class="absolute inset-0 bg-rose-600/10 rounded-[1.8rem] animate-[ping_3s_infinite] opacity-50">
                </div>
                <div
                    class="relative w-full h-full bg-white rounded-[1.8rem] flex items-center justify-center text-3xl text-rose-500 shadow-xl ring-4 ring-rose-50/50">
                    <i class="fas fa-file-circle-xmark animate-bounce"></i>
                </div>
            </div>

            <div class="space-y-2">
                <h1 class="text-2xl font-black text-slate-900 tracking-tighter">{{ __('Registration Status') }}</h1>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 bg-rose-50 text-rose-600 rounded-full text-[9px] font-black uppercase tracking-widest border border-rose-100 italic">
                    <span class="relative flex h-1.5 w-1.5">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span>
                    </span>
                    {{ __('Update Required') }}
                </div>
            </div>

            <!-- Personalized Feedback Section -->
            <div class="p-5 bg-slate-50/50 rounded-2xl border border-slate-100 text-left space-y-2">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">
                    {{ __('Feedback from Specialist') }}
                </p>
                <div class="text-slate-700 font-medium text-[12px] leading-relaxed italic">
                    "{{ $reason ?? __('Your request was not accepted at this time. Please review your details or choose another specialist.') }}"
                </div>
            </div>

            <div class="pt-4 border-t border-slate-50 space-y-3">
                <div class="flex flex-col items-center gap-3">
                    <a href="{{ route('parent.choose-doctor') }}"
                        class="group relative w-full h-12 bg-slate-900 text-white font-black rounded-xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3 overflow-hidden text-sm">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-indigo-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        </div>
                        <i class="fas fa-user-doctor"></i>
                        <span>{{ __('Choose New Doctor') }}</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit"
                            class="w-full text-slate-400 font-black uppercase tracking-[0.2em] text-[8px] hover:text-rose-500 transition-colors">
                            <i class="fas fa-power-off mr-2"></i>
                            {{ __('Logout and Close') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>