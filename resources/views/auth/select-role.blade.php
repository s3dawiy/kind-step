<x-guest-layout>
    <div class="max-w-5xl mx-auto py-1 px-4">
        <!-- Progress Indicator -->
        <div class="mb-6">
            <div class="flex items-center justify-between max-w-sm mx-auto relative">
                <div class="flex flex-col items-center z-10">
                    <div
                        class="w-12 h-12 bg-indigo-600 text-white rounded-2xl flex items-center justify-center font-bold shadow-xl shadow-indigo-100 ring-4 ring-white transition-all group-hover:scale-110">
                        1</div>
                    <span
                        class="text-[10px] mt-3 font-black uppercase tracking-[0.2em] text-indigo-600">{{ __('Role Selection') }}</span>
                </div>
                <div class="absolute top-6 left-0 w-full h-1 bg-gray-100 -z-10 rounded-full overflow-hidden">
                    <div class="w-1/2 h-full bg-indigo-600/10"></div>
                </div>
                <div class="flex flex-col items-center z-10">
                    <div
                        class="w-12 h-12 bg-white text-slate-300 border-2 border-slate-100 rounded-2xl flex items-center justify-center font-bold">
                        2</div>
                    <span
                        class="text-[10px] mt-3 font-black uppercase tracking-[0.2em] text-slate-300">{{ __('Onboarding') }}</span>
                </div>
            </div>
        </div>

        <div class="text-center mb-6">
            <h2 class="text-3xl font-black text-slate-900 mb-2 tracking-tighter">
                {{ __('Welcome to') }} <span class="text-indigo-600">{{ config('app.name') }}</span>
            </h2>
            <p class="text-slate-500 font-medium text-base max-w-xl mx-auto leading-relaxed">
                {{ __('Experience specialized care designed for your unique needs. Choose your path to get started.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('selection.role.post') }}" id="roleForm" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Doctor Option -->
                <label class="relative block cursor-pointer group">
                    <input type="radio" name="role" value="doctor" class="sr-only peer" required>
                    <div
                        class="relative h-full p-6 glass-card border-2 border-white rounded-[2rem] transition-all duration-500 peer-checked:border-indigo-600 peer-checked:ring-[8px] peer-checked:ring-indigo-600/5 peer-checked:bg-white/90 group-hover:shadow-[0_10px_30px_rgba(79,70,229,0.1)] group-hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center">
                            <div
                                class="w-16 h-16 mb-4 bg-indigo-50 rounded-2xl flex items-center justify-center text-3xl text-indigo-600 shadow-inner group-hover:rotate-6 transition-transform duration-500">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 mb-1">{{ __('Medical Expert') }}</h3>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">
                                {{ __('Join our medical network.') }}
                            </p>
                        </div>

                        <!-- Status Badge -->
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[8px] font-black uppercase tracking-widest rounded-full border border-indigo-100">
                                {{ __('Professional') }}
                            </span>
                        </div>
                    </div>

                    <!-- Selected Indicator -->
                    <div
                        class="absolute top-4 right-4 w-8 h-8 bg-slate-50 border-2 border-slate-100 rounded-full flex items-center justify-center transition-all duration-500 peer-checked:bg-indigo-600 peer-checked:border-indigo-600 peer-checked:scale-110 peer-checked:[&_i]:scale-100">
                        <i class="fas fa-check text-white scale-0 transition-transform duration-500"></i>
                    </div>
                </label>

                <!-- Parent Option -->
                <label class="relative block cursor-pointer group">
                    <input type="radio" name="role" value="parent" class="sr-only peer" required>
                    <div
                        class="relative h-full p-6 glass-card border-2 border-white rounded-[2rem] transition-all duration-500 peer-checked:border-emerald-600 peer-checked:ring-[8px] peer-checked:ring-emerald-600/5 peer-checked:bg-white/90 group-hover:shadow-[0_10px_30px_rgba(16,185,129,0.1)] group-hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center">
                            <div
                                class="w-16 h-16 mb-4 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl text-emerald-600 shadow-inner group-hover:-rotate-6 transition-transform duration-500">
                                <i class="fas fa-house-user"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-900 mb-1">{{ __('Parent / Caregiver') }}</h3>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">
                                {{ __('Connect with experts.') }}
                            </p>
                        </div>

                        <!-- Status Badge -->
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[8px] font-black uppercase tracking-widest rounded-full border border-emerald-100">
                                {{ __('Personal') }}
                            </span>
                        </div>
                    </div>

                    <!-- Selected Indicator -->
                    <div
                        class="absolute top-4 right-4 w-8 h-8 bg-slate-50 border-2 border-slate-100 rounded-full flex items-center justify-center transition-all duration-500 peer-checked:bg-emerald-600 peer-checked:border-emerald-600 peer-checked:scale-110 peer-checked:[&_i]:scale-100">
                        <i class="fas fa-check text-white scale-0 transition-transform duration-500"></i>
                    </div>
                </label>
            </div>

            <div class="flex flex-col items-center gap-4 pt-2">
                <button type="submit"
                    class="w-full sm:w-64 h-14 bg-slate-900 hover:bg-indigo-600 text-white font-black py-2 px-8 rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3 text-lg">
                    <span>{{ __('Continue Journey') }}</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>

                <p class="text-slate-400 font-bold uppercase tracking-widest text-[10px] flex items-center gap-3">
                    <span class="w-8 h-[1px] bg-slate-200"></span>
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}"
                        class="text-indigo-600 hover:text-indigo-700 underline underline-offset-4 decoration-2">
                        {{ __('Sign In') }}
                    </a>
                    <span class="w-8 h-[1px] bg-slate-200"></span>
                </p>
            </div>
        </form>
    </div>

    <style>
        @@keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        .animate-shake {
            animation: shake 0.5s cubic-bezier(.36, .07, .19, .97) both;
        }
    </style>
</x-guest-layout>