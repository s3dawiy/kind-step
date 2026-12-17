<x-onboarding-layout>
    <div x-data="{ 
        step: 1,
        errors: {},
        validating: { email: false, phone: false },
        validStatus: { email: null, phone: null },
        shaking: false,

        init() {
            // Check for pre-filled values
            const form = this.$refs.onboardingForm;
            const email = form.querySelector('[name=email]').value;
            const phone = form.querySelector('[name=phone]').value;
            if (email) this.triggerValidation('email', email);
            if (phone) this.triggerValidation('phone', phone);
        },

        async triggerValidation(type, value) {
            if (!value) return;
            this.validating[type] = true;
            try {
                const response = await fetch(type === 'email' ? '{{ route("check.email") }}' : '{{ route("check.phone") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ [type]: value })
                });
                const data = await response.json();
                this.validStatus[type] = data.available;
                this.errors[type] = data.available ? null : data.message;
            } catch (e) {
                this.validStatus[type] = false;
            } finally {
                this.validating[type] = false;
            }
        },

        validateStep(stepNum) {
            this.errors = {};
            const formData = new FormData(this.$refs.onboardingForm);
            
            if (stepNum === 1) {
                if (!formData.get('name')) this.errors.name = 'Required';
                if (!formData.get('email')) this.errors.email = 'Required';
                else if (this.validStatus.email === false) this.errors.email = this.errors.email || 'Invalid or Taken';
                else if (this.validStatus.email === null && !this.validating.email) this.errors.email = 'Validating...';

                if (!formData.get('phone')) this.errors.phone = 'Required';
                else if (this.validStatus.phone === false) this.errors.phone = this.errors.phone || 'Invalid or Taken';
                else if (this.validStatus.phone === null && !this.validating.phone) this.errors.phone = 'Validating...';
            }
            if (stepNum === 2) {
                if (!formData.get('specialization')) this.errors.specialization = 'Required';
                if (!formData.get('experience_years')) this.errors.experience_years = 'Required';
                if (!formData.get('price')) this.errors.price = 'Required';
                if (!formData.get('bio')) this.errors.bio = 'Required';
            }
            return Object.keys(this.errors).length === 0;
        },

        goToStep(val) {
            if (val > this.step) {
                if (!this.validateStep(this.step)) {
                    this.shaking = true;
                    setTimeout(() => this.shaking = false, 500);
                    return;
                }
            }
            this.step = val;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        updateUploadStatus(input) {
            const icon = document.getElementById('uploadIcon');
            const label = document.getElementById('uploadLabel');
            const subText = document.getElementById('uploadSub');

            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                icon.className = 'fas fa-check-circle text-2xl text-emerald-500';
                label.textContent = fileName;
                label.className = 'font-black text-emerald-600 text-sm truncate px-6 hover:whitespace-normal transition-all italic';
                subText.textContent = '{{ __("Document Attached Successfully") }}';
                subText.className = 'text-[9px] text-emerald-400 font-black uppercase tracking-widest mt-1';
            }
        }
    }" class="w-full flex justify-center py-4">
        <div class="w-full max-w-lg flex flex-col rounded-[2.5rem] border border-white/10 px-8 py-7 relative overflow-hidden transition-all duration-500 shadow-2xl"
            :class="{ 'animate-shake': shaking }"
            style="background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(40px); -webkit-backdrop-filter: blur(40px);">

            <!-- Background Decorative Elements -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl"></div>

            <!-- ===== Progress Tracker ===== -->
            <div class="mb-4">
                <div class="flex items-center justify-between max-w-sm mx-auto relative px-4 text-slate-400">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center z-10">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold shadow-lg transition-all duration-500"
                            :class="step >= 1 ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white/5 border border-white/10'">
                            <span x-show="step <= 1" class="text-xs">1</span>
                            <i class="fas fa-check text-[10px]" x-cloak x-show="step > 1"></i>
                        </div>
                        <span class="text-[8px] mt-1.5 font-black uppercase tracking-widest"
                            :class="step >= 1 ? 'text-indigo-600' : 'text-slate-300'">{{ __('Identity') }}</span>
                    </div>

                    <!-- Line 1 -->
                    <div class="flex-1 mx-2 h-[1px] bg-slate-200/30 self-start mt-4 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-600 transition-all duration-700 ease-out"
                            :style="'width: ' + (step > 1 ? '100%' : '0%')"></div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center z-10">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold shadow-lg transition-all duration-500"
                            :class="step >= 2 ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white/5 border border-white/10'">
                            <span x-show="step <= 2" class="text-xs">2</span>
                            <i class="fas fa-check text-[10px]" x-cloak x-show="step > 2"></i>
                        </div>
                        <span class="text-[8px] mt-1.5 font-black uppercase tracking-widest"
                            :class="step >= 2 ? 'text-indigo-600' : 'text-slate-300'">{{ __('Expertise') }}</span>
                    </div>

                    <!-- Line 2 -->
                    <div class="flex-1 mx-2 h-[1px] bg-slate-200/30 self-start mt-4 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-600 transition-all duration-700 ease-out"
                            :style="'width: ' + (step > 2 ? '100%' : '0%')"></div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center z-10">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold shadow-lg transition-all duration-500"
                            :class="step >= 3 ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white/5 border border-white/10'">
                            <span class="text-xs">3</span>
                        </div>
                        <span class="text-[8px] mt-1.5 font-black uppercase tracking-widest"
                            :class="step >= 3 ? 'text-indigo-600' : 'text-slate-300'">{{ __('Legal') }}</span>
                    </div>
                </div>
            </div>

            <!-- ===== Content Area ===== -->
            <form method="POST" action="{{ route('doctor.onboarding.post') }}" enctype="multipart/form-data"
                x-ref="onboardingForm" class="grid grid-cols-1 pt-2"
                @submit="if(!validateStep(3)) { $event.preventDefault(); shaking = true; setTimeout(() => shaking = false, 500); }">
                @csrf

                <!-- STEP 1: IDENTITY -->
                <div x-show="step === 1" x-transition.opacity.duration.500ms
                    class="flex flex-col justify-center space-y-4" style="grid-area: 1 / 1">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                            {{ __('Personal') }} <span class="text-indigo-600">{{ __('Profile') }}</span>
                        </h2>
                        <p class="text-slate-400 font-medium text-[10px] tracking-tight italic">
                            {{ __('Identity details for account security.') }}
                        </p>
                    </div>

                    <div class="space-y-3 max-w-md mx-auto w-full px-4">
                        <div class="space-y-1 group">
                            <label
                                class="text-[9px] font-black text-slate-500 uppercase tracking-widest ml-4">{{ __('Full Name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm"
                                :class="errors.name ? 'border-rose-500/50' : ''" @input="errors.name = null"
                                placeholder="{{ __('Dr. Sarah Al-Habbab') }}">
                        </div>

                        <div class="space-y-1 group">
                            <div class="flex items-center justify-between mx-4 h-4">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Email Address') }}</label>
                                <span x-show="errors.email"
                                    class="text-[7px] text-rose-500 font-black uppercase tracking-widest"
                                    x-text="errors.email"></span>
                            </div>
                            <div class="relative">
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm pl-12"
                                    :class="errors.email ? 'border-rose-500/50' : (validStatus.email ? 'border-emerald-500/30' : '')"
                                    @input="errors.email = null; validStatus.email = null; triggerValidation('email', $el.value)"
                                    placeholder="sarah@clinic.com">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                                    <div x-show="validating.email" class="animate-spin text-slate-400">
                                        <i class="fas fa-spinner text-[10px]"></i>
                                    </div>
                                    <div x-show="!validating.email && validStatus.email === true"
                                        class="w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg shadow-emerald-200">
                                        <i class="fas fa-check text-white text-[9px]"></i>
                                    </div>
                                    <div x-show="!validating.email && validStatus.email === false"
                                        class="w-5 h-5 bg-rose-500 rounded-full flex items-center justify-center shadow-lg shadow-rose-200">
                                        <i class="fas fa-times text-white text-[9px]"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1 group">
                            <div class="flex items-center justify-between mx-4 h-4">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Primary Phone') }}</label>
                                <span x-show="errors.phone"
                                    class="text-[7px] text-rose-500 font-black uppercase tracking-widest"
                                    x-text="errors.phone"></span>
                            </div>
                            <div class="relative">
                                <input type="text" name="phone" value="{{ old('phone') }}" required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm pl-12"
                                    :class="errors.phone ? 'border-rose-500/50' : (validStatus.phone ? 'border-emerald-500/30' : '')"
                                    @input="errors.phone = null; validStatus.phone = null; triggerValidation('phone', $el.value)"
                                    placeholder="01234567890" maxlength="11">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                                    <div x-show="validating.phone" class="animate-spin text-slate-400">
                                        <i class="fas fa-spinner text-[10px]"></i>
                                    </div>
                                    <div x-show="!validating.phone && validStatus.phone === true"
                                        class="w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg shadow-emerald-200">
                                        <i class="fas fa-check text-white text-[9px]"></i>
                                    </div>
                                    <div x-show="!validating.phone && validStatus.phone === false"
                                        class="w-5 h-5 bg-rose-500 rounded-full flex items-center justify-center shadow-lg shadow-rose-200">
                                        <i class="fas fa-times text-white text-[9px]"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center pt-2">
                        <button type="button" @click="goToStep(2)"
                            class="group w-full max-w-xs h-12 bg-slate-900 hover:bg-indigo-600 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                            <span>{{ __('Next Step') }}</span>
                            <i class="fas fa-chevron-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: CLINICAL -->
                <div x-show="step === 2" x-cloak x-transition.opacity.duration.500ms
                    class="flex flex-col justify-center space-y-4" style="grid-area: 1 / 1">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                            {{ __('Expertise') }} <span class="text-emerald-600">& {{ __('Rates') }}</span>
                        </h2>
                        <p class="text-slate-400 font-medium text-[10px] tracking-tight italic">
                            {{ __('Clinical details for proper matching.') }}
                        </p>
                    </div>

                    <div class="space-y-3 max-w-md mx-auto w-full px-4">
                        <div class="space-y-1 group">
                            <label
                                class="text-[9px] font-black text-slate-500 uppercase tracking-widest ml-4">{{ __('Specialization') }}</label>
                            <input type="text" name="specialization" value="{{ old('specialization') }}" required
                                class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-emerald-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm"
                                :class="errors.specialization ? 'border-rose-500/50' : ''"
                                @input="errors.specialization = null" placeholder="{{ __('Pediatric Psychiatry') }}">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1 group">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest text-center block">{{ __('Years Exp') }}</label>
                                <input type="number" name="experience_years" value="{{ old('experience_years') }}"
                                    required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-emerald-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm text-center shadow-sm"
                                    :class="errors.experience_years ? 'border-rose-500/50' : ''"
                                    @input="errors.experience_years = null" placeholder="10">
                            </div>
                            <div class="space-y-1 group">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest text-center block">{{ __('Rate ($)') }}</label>
                                <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-emerald-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm text-center shadow-sm"
                                    :class="errors.price ? 'border-rose-500/50' : ''" @input="errors.price = null"
                                    placeholder="150">
                            </div>
                        </div>

                        <div class="space-y-1 group">
                            <label
                                class="text-[9px] font-black text-slate-500 uppercase tracking-widest ml-4">{{ __('Bio / Philosophy') }}</label>
                            <textarea name="bio" required
                                class="w-full px-5 py-2 h-20 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-xs resize-none italic leading-relaxed"
                                :class="errors.bio ? 'border-rose-500/50' : ''" @input="errors.bio = null"
                                placeholder="{{ __('Describe your clinical approach...') }}">{{ old('bio') }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-center gap-4 pt-2">
                        <button type="button" @click="goToStep(1)"
                            class="w-14 h-12 bg-white/5 border border-white/10 text-slate-400 font-black rounded-2xl hover:bg-white/10 transition-colors">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" @click="goToStep(3)"
                            class="group flex-1 max-w-xs h-12 bg-slate-900 hover:bg-indigo-600 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                            <span>{{ __('Final Step') }}</span>
                            <i class="fas fa-chevron-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: LEGAL -->
                <div x-show="step === 3" x-cloak x-transition.opacity.duration.500ms
                    class="flex flex-col justify-center space-y-4" style="grid-area: 1 / 1">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                            {{ __('Legal') }} <span class="text-amber-600">{{ __('Verification') }}</span>
                        </h2>
                        <p class="text-slate-400 font-medium text-[10px] tracking-tight italic">
                            {{ __('Upload professional licenses for audit.') }}
                        </p>
                    </div>

                    <div class="max-w-md mx-auto w-full h-36 px-4">
                        <label
                            class="h-full border-2 border-dashed border-white/10 rounded-[2rem] flex flex-col items-center justify-center text-center cursor-pointer hover:border-amber-400/50 hover:bg-white/5 transition-all group relative overflow-hidden">
                            <input type="file" name="qualification_proof" class="hidden" required
                                @change="updateUploadStatus($el)">
                            <div
                                class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center shadow-md mb-2 group-hover:scale-110 transition-transform duration-500">
                                <i id="uploadIcon" class="fas fa-file-pdf text-xl text-amber-500"></i>
                            </div>
                            <span id="uploadLabel"
                                class="font-black text-slate-700 text-xs tracking-tight">{{ __('Drag or Click to Upload') }}</span>
                            <span id="uploadSub"
                                class="text-[7px] text-slate-400 font-black uppercase tracking-widest mt-1 italic">{{ __('Licenses & Certifications') }}</span>
                        </label>
                    </div>

                    <div class="flex flex-col items-center space-y-3 pt-2">
                        <div class="flex justify-center gap-4 w-full">
                            <button type="button" @click="goToStep(2)"
                                class="w-14 h-12 bg-white/5 border border-white/10 text-slate-400 font-black rounded-2xl hover:bg-white/10 transition-colors">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button type="submit"
                                class="group flex-1 max-w-xs h-12 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex flex-col items-center justify-center leading-none">
                                <span class="text-md">{{ __('Apply for Access') }}</span>
                                <span
                                    class="text-[7px] uppercase tracking-widest text-indigo-100 mt-1.5 opacity-80">{{ __('Official Review Required') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-onboarding-layout>