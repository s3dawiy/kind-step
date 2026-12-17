<x-guest-layout>
    <div x-data="{ 
        previousDoctorId: {{ $previousDoctorId ?? 'null' }},
        selectedDoctor: null,
        showWarning: false,
        
        selectDoctor(id) {
            this.selectedDoctor = id;
            if (id == this.previousDoctorId) {
                this.showWarning = true;
            } else {
                this.showWarning = false;
            }
        }
    }" class="max-w-4xl mx-auto py-2 px-4 shadow-none">

        <div class="text-center mb-8 space-y-2">
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter">{{ __('Select New Specialist') }}</h1>
            <p class="text-slate-500 font-medium text-sm">
                {{ __('Choose a professional to guide your child\'s journey.') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            @foreach($doctors as $doctor)
                <div @click="selectDoctor({{ $doctor->id }})"
                    class="group relative p-6 rounded-[2.5rem] border-2 transition-all duration-500 cursor-pointer overflow-hidden bg-white/50 border-white hover:border-indigo-200 hover:bg-white"
                    :class="selectedDoctor == {{ $doctor->id }} ? 'bg-white border-indigo-500 shadow-2xl scale-[1.02]' : ''">

                    <div class="flex items-center gap-5">
                        <div class="relative w-16 h-16 shrink-0">
                            <div class="absolute inset-0 bg-indigo-600/10 rounded-2xl"
                                :class="selectedDoctor == {{ $doctor->id }} ? 'animate-pulse' : ''"></div>
                            <div
                                class="relative w-full h-full bg-white rounded-[1.5rem] flex items-center justify-center text-2xl text-indigo-600 shadow-inner border border-indigo-50 overflow-hidden">
                                @if($doctor->profile_photo_url)
                                    <img src="{{ $doctor->profile_photo_url }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-user-md"></i>
                                @endif
                            </div>
                        </div>

                        <div class="flex-1 min-w-0">
                            @if($doctor->id == $previousDoctorId)
                                <div class="flex items-center gap-1.5 mb-1 animate-pulse">
                                    <span class="relative flex h-1.5 w-1.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span>
                                    </span>
                                    <span class="text-[8px] font-black text-rose-500 uppercase tracking-widest">{{ __('Previous Rejection') }}</span>
                                </div>
                            @endif
                            <h3 class="text-lg font-black text-slate-900 truncate leading-tight">{{ $doctor->name }}</h3>
                            <div class="flex flex-wrap gap-2 mt-1.5">
                                <span class="text-[9px] font-black bg-indigo-50 text-indigo-600 px-2.5 py-0.5 rounded-full uppercase tracking-wider border border-indigo-100/50">
                                    {{ $doctor->doctorProfile->specialization ?? __('Specialist') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-50 pt-4">
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ __('Consultation Fee') }}</span>
                            <span class="text-md font-black text-slate-900">EGP {{ number_format($doctor->doctorProfile->price ?? 0, 0) }}</span>
                        </div>
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-all bg-slate-100"
                            :class="selectedDoctor == {{ $doctor->id }} ? 'bg-indigo-600 text-white rotate-0' : 'text-slate-400 rotate-[-45deg] group-hover:rotate-0 group-hover:bg-indigo-50 group-hover:text-indigo-600'">
                            <i class="fas fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </div>
            @endforeach
    </div>

    <!-- Warning Card -->
    <div x-show="showWarning" x-cloak x-transition.scale.origin.bottom
        class="mb-8 p-6 bg-rose-50 rounded-[2rem] border-2 border-rose-100 flex items-start gap-5 shadow-xl shadow-rose-100/20">
        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-rose-500 shadow-sm shrink-0">
            <i class="fas fa-triangle-exclamation text-xl"></i>
        </div>
        <div class="space-y-1">
            <h4 class="text-sm font-black text-rose-900 uppercase tracking-tighter">{{ __('Important Notice') }}
            </h4>
            <p class="text-xs text-rose-700 font-medium leading-relaxed">
                {{ __('This specialist previously declined your request. Re-submitting may result in another delay unless you have updated your child\'s profile information significantly.') }}
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('parent.reassign-doctor') }}" class="flex flex-col items-center gap-4">
        @csrf
        <input type="hidden" name="doctor_id" :value="selectedDoctor">

        <button type="submit" :disabled="!selectedDoctor"
            class="group relative w-full max-w-sm h-14 bg-slate-900 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3 overflow-hidden disabled:opacity-50 disabled:cursor-not-allowed">
            <div
                class="absolute inset-0 bg-gradient-to-r from-indigo-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
            </div>
            <span>{{ __('Confirm Selection') }}</span>
            <i class="fas fa-check-circle group-hover:scale-110 transition-transform"></i>
        </button>

        <a href="{{ route('parent.dashboard') }}"
            class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
            <i class="fas fa-chevron-left mr-2"></i> {{ __('Back to Status') }}
        </a>
    </form>
    </div>
</x-guest-layout>