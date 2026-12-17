<x-onboarding-layout>
    <div x-data="{ 
        step: parseInt(localStorage.getItem('onboarding_step')) || 1,
        errors: {},
        validating: { email: false, phone: false, username: false },
        validStatus: { email: false, phone: false, username: true },
        shaking: false,
        
        init() {
            // Restore form data from localStorage
            const savedData = JSON.parse(localStorage.getItem('onboarding_form_data') || '{}');
            Object.keys(savedData).forEach(key => {
                const input = this.$el.querySelector(`[name='${key}']`);
                if (input) {
                    if (input.type === 'radio') {
                        if (input.value === savedData[key]) input.checked = true;
                    } else {
                        input.value = savedData[key];
                    }
                }
            });

            // Initialize validation status if fields are pre-filled
            if (savedData.parent_email) this.triggerValidation('email', savedData.parent_email);
            if (savedData.parent_phone) this.triggerValidation('phone', savedData.parent_phone);
            if (savedData.child_username) this.triggerValidation('username', savedData.child_username);

            // Auto-save on input/change
            this.$el.querySelectorAll('input, textarea, select').forEach(el => {
                const eventName = el.type === 'radio' ? 'change' : 'input';
                el.addEventListener(eventName, () => {
                    this.errors[el.name] = null;
                    const currentData = JSON.parse(localStorage.getItem('onboarding_form_data') || '{}');
                    if (el.type === 'radio') {
                        if (el.checked) currentData[el.name] = el.value;
                    } else {
                        currentData[el.name] = el.value;
                    }
                    localStorage.setItem('onboarding_form_data', JSON.stringify(currentData));
                    
                    if (el.id === 'parentEmail') this.triggerValidation('email', el.value);
                    if (el.id === 'parentPhone') this.triggerValidation('phone', el.value);
                    if (el.name === 'child_username') this.triggerValidation('username', el.value);
                });
            });
        },

        async triggerValidation(type, value) {
            if (!value) return;
            this.validating[type] = true;
            const routeMap = {
                email: '{{ route("check.email") }}',
                phone: '{{ route("check.phone") }}',
                username: '{{ route("check.username") }}'
            };
            const route = routeMap[type];
            try {
                const response = await fetch(route, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ [type]: value })
                });
                const data = await response.json();
                this.validStatus[type] = data.available;
            } catch (e) {
                this.validStatus[type] = false;
            } finally {
                this.validating[type] = false;
            }
        },

        validateStep(stepNum) {
            this.errors = {};
            if (stepNum === 1) {
                const data = JSON.parse(localStorage.getItem('onboarding_form_data') || '{}');
                if (!data.parent_name) this.errors.parent_name = 'Required';
                if (!data.parent_email) this.errors.parent_email = 'Required';
                else if (!this.validStatus.email) this.errors.parent_email = 'Unavailable or Invalid';
                
                if (!data.parent_phone) this.errors.parent_phone = 'Required';
                else if (!this.validStatus.phone) this.errors.parent_phone = 'Unavailable or Invalid';
                
                if (!data.address) this.errors.address = 'Required';
                
                return Object.keys(this.errors).length === 0;
            }
            if (stepNum === 2) {
                const data = JSON.parse(localStorage.getItem('onboarding_form_data') || '{}');
                if (!data.child_name) this.errors.child_name = 'Required';
                if (!data.child_age) this.errors.child_age = 'Required';
                if (!data.condition) this.errors.condition = 'Required';
                if (!data.child_username) this.errors.child_username = 'Required';
                else if (!this.validStatus.username) this.errors.child_username = 'Taken';
                
                if (!data.child_password) this.errors.child_password = 'Required';
                else if (data.child_password.length < 6) this.errors.child_password = 'Min 6 chars';
                
                return Object.keys(this.errors).length === 0;
            }
            if (stepNum === 3) {
                const data = JSON.parse(localStorage.getItem('onboarding_form_data') || '{}');
                if (!data.doctor_id) this.errors.doctor_id = 'Selection Required';
                
                return Object.keys(this.errors).length === 0;
            }
            return true;
        },

        goToStep(val) {
            if (val > this.step) {
                if (!this.validateStep(this.step)) {
                    this.shaking = true;
                    setTimeout(() => [this.shaking = false], 500);
                    return;
                }
            }
            this.step = val;
            localStorage.setItem('onboarding_step', val);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        clearStorage() {
            localStorage.removeItem('onboarding_step');
            localStorage.removeItem('onboarding_form_data');
        }
    }" class="w-full flex justify-center py-4">
        <div class="w-full max-w-lg flex flex-col rounded-[2.5rem] border border-white/10 px-8 py-7 relative overflow-hidden transition-all duration-700 shadow-2xl"
            :class="{ 'animate-shake': shaking }"
            style="background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(40px); -webkit-backdrop-filter: blur(40px);">

            <!-- Background Decorative Elements -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-pink-500/5 rounded-full blur-3xl"></div>

            <!-- ===== Progress Tracker ===== -->
            <div class="mb-4">
                <div class="flex items-center justify-between max-w-sm mx-auto relative px-4 text-slate-400">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center z-10">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold shadow-lg transition-all duration-500"
                            :class="step >= 1 ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white/5 border border-white/10'">
                            <span x-show="step <= 1" class="text-xs">1</span>
                            <i class="fas fa-check text-[10px]" x-show="step > 1"></i>
                        </div>
                        <span class="text-[8px] mt-1.5 font-black uppercase tracking-widest text-indigo-600"
                            x-show="step >= 1">{{ __('Parent') }}</span>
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
                            <i class="fas fa-check text-[10px]" x-show="step > 2"></i>
                        </div>
                        <span class="text-[8px] mt-1.5 font-black uppercase tracking-widest"
                            :class="step >= 2 ? 'text-indigo-600' : 'text-slate-300'">{{ __('Hero') }}</span>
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
                            :class="step >= 3 ? 'text-indigo-600' : 'text-slate-300'">{{ __('Specialist') }}</span>
                    </div>
                </div>
            </div>

            <!-- ===== Content Area ===== -->
            <form method="POST" action="{{ route('parent.onboarding.post') }}" class="grid grid-cols-1 pt-2"
                @submit.prevent="if(validateStep(3)) $el.submit()">
                @csrf

                <!-- Server Side Errors Display -->
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-rose-50/50 border border-rose-200/50 rounded-2xl">
                        <div class="flex items-center gap-2 mb-1 px-1">
                            <i class="fas fa-exclamation-triangle text-rose-500 text-[10px]"></i>
                            <span
                                class="text-[8px] font-black text-rose-600 uppercase tracking-widest">{{ __('Submission Error') }}</span>
                        </div>
                        <ul class="list-none px-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-[9px] text-rose-500 font-bold leading-tight mb-0.5">• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- STEP 1: PARENT IDENTITY -->
                <div x-show="step === 1" x-transition.opacity.duration.500ms
                    class="flex flex-col justify-center space-y-4" style="grid-area: 1 / 1">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                            {{ __('Parental') }} <span class="text-indigo-600">{{ __('Profile') }}</span>
                        </h2>
                        <p class="text-slate-400 font-medium text-[10px] tracking-tight italic">
                            {{ __('Establishing secure connection to care network.') }}
                        </p>
                    </div>

                    <div class="space-y-3 max-w-md mx-auto w-full px-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1 group">
                                <div class="flex items-center justify-between mx-4 h-4">
                                    <label
                                        class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Full Name') }}</label>
                                    <span x-show="errors.parent_name"
                                        class="text-[7px] text-rose-500 font-black uppercase tracking-widest">{{ __('Required') }}</span>
                                </div>
                                <input type="text" name="parent_name" value="{{ old('parent_name') }}" required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm"
                                    :class="errors.parent_name ? 'border-rose-500/50' : ''"
                                    placeholder="Ziad Al-Habbab">
                            </div>
                            <div class="space-y-1 group">
                                <div class="flex items-center justify-between mx-4 h-4">
                                    <label
                                        class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Phone') }}</label>
                                    <span x-show="errors.parent_phone"
                                        class="text-[7px] text-rose-500 font-black uppercase tracking-widest"
                                        x-text="errors.parent_phone"></span>
                                </div>
                                <div class="relative">
                                    <input type="text" id="parentPhone" name="parent_phone"
                                        value="{{ old('parent_phone') }}" required
                                        class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm pl-12"
                                        :class="errors.parent_phone ? 'border-rose-500/50' : (validStatus.phone ? 'border-emerald-500/30' : '')"
                                        placeholder="01234567890" maxlength="11">
                                    <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                                        <div x-show="validating.phone" class="animate-spin text-slate-400">
                                            <i class="fas fa-spinner text-sm"></i>
                                        </div>
                                        <div x-show="!validating.phone && validStatus.phone" class="w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg shadow-emerald-200">
                                            <i class="fas fa-check text-white text-[9px]"></i>
                                        </div>
                                        <div x-show="!validating.phone && !validStatus.phone && (errors.parent_phone || $el.closest('.group').querySelector('input').value)" class="w-5 h-5 bg-rose-500 rounded-full flex items-center justify-center shadow-lg shadow-rose-200">
                                            <i class="fas fa-times text-white text-[9px]"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1 group">
                            <div class="flex items-center justify-between mx-4 h-4">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Verified Email') }}</label>
                                <span x-show="errors.parent_email"
                                    class="text-[7px] text-rose-500 font-black uppercase tracking-widest"
                                    x-text="errors.parent_email"></span>
                            </div>
                            <div class="relative">
                                <input type="email" id="parentEmail" name="parent_email" value="{{ old('parent_email') }}"
                                    required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm pl-12"
                                    :class="errors.parent_email ? 'border-rose-500/50' : (validStatus.email ? 'border-emerald-500/30' : '')" 
                                    placeholder="ziad@example.com">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                                    <div x-show="validating.email" class="animate-spin text-slate-400">
                                        <i class="fas fa-spinner text-sm"></i>
                                    </div>
                                    <div x-show="!validating.email && validStatus.email" class="w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg shadow-emerald-200">
                                        <i class="fas fa-check text-white text-[9px]"></i>
                                    </div>
                                    <div x-show="!validating.email && !validStatus.email && (errors.parent_email || $el.closest('.group').querySelector('input').value)" class="w-5 h-5 bg-rose-500 rounded-full flex items-center justify-center shadow-lg shadow-rose-200">
                                        <i class="fas fa-times text-white text-[9px]"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1 group">
                            <div class="flex items-center justify-between mx-4 h-4">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Home Address') }}</label>
                                <span x-show="errors.address"
                                    class="text-[7px] text-rose-500 font-black uppercase tracking-widest">{{ __('Required') }}</span>
                            </div>
                            <textarea name="address" required
                                class="w-full px-5 py-2 h-16 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-indigo-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-[11px] resize-none leading-relaxed"
                                :class="errors.address ? 'border-rose-500/50' : ''"
                                placeholder="Enter street address...">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-center pt-2">
                        <button type="button" @click="goToStep(2)"
                            class="group w-full max-w-xs h-12 bg-slate-900 hover:bg-indigo-600 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                            <span>{{ __('Hero Details') }}</span>
                            <i class="fas fa-chevron-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: HERO DETAILS -->
                <div x-show="step === 2" x-cloak x-transition.opacity.duration.500ms
                    class="flex flex-col justify-center space-y-4" style="grid-area: 1 / 1">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                            {{ __('Hero') }} <span class="text-pink-500">{{ __('Details') }}</span>
                        </h2>
                        <p class="text-slate-400 font-medium text-[10px] tracking-tight italic">
                            {{ __('Personalizing the growth experience.') }}
                        </p>
                    </div>

                    <div class="space-y-3 max-w-md mx-auto w-full px-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1 group">
                                <div class="flex items-center justify-between mx-4 h-4">
                                    <label
                                        class="text-[9px] font-black text-slate-500 uppercase tracking-widest transition-colors group-focus-within:text-pink-500">{{ __('Hero Name') }}</label>
                                    <span x-show="errors.child_name"
                                        class="text-[7px] text-rose-500 font-black uppercase tracking-widest">{{ __('Required') }}</span>
                                </div>
                                <input type="text" name="child_name" value="{{ old('child_name') }}" required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-pink-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm"
                                    :class="errors.child_name ? 'border-rose-500/50' : ''" placeholder="e.g. Adam">
                            </div>
                            <div class="space-y-1 group">
                                <div class="flex items-center justify-between mx-4 h-4">
                                    <label
                                        class="text-[9px] font-black text-slate-500 uppercase tracking-widest transition-colors group-focus-within:text-pink-500">{{ __('Age') }}</label>
                                    <span x-show="errors.child_age"
                                        class="text-[7px] text-rose-500 font-black uppercase tracking-widest">{{ __('Required') }}</span>
                                </div>
                                <input type="number" name="child_age" value="{{ old('child_age') }}" required
                                    class="w-full px-5 h-10 bg-white/5 border border-white/10 rounded-2xl focus:bg-white/10 focus:border-pink-400/30 transition-all outline-none font-bold text-slate-900 placeholder:text-slate-400/40 text-sm shadow-sm"
                                    :class="errors.child_age ? 'border-rose-500/50' : ''" placeholder="8">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center justify-between mx-4 h-4">
                                <label
                                    class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ __('Primary Challenge') }}</label>
                                <span x-show="errors.condition"
                                    class="text-[7px] text-rose-500 font-black uppercase tracking-widest">{{ __('Please Select') }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach(['OCD', 'ADHD', 'Both'] as $condition)
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="condition" value="{{ $condition }}" class="sr-only peer"
                                            required>
                                        <div class="px-2 py-2.5 bg-white/5 border border-white/10 rounded-2xl transition-all peer-checked:bg-white/10 peer-checked:border-pink-400/50 peer-checked:shadow-sm"
                                            :class="errors.condition ? 'border-rose-500/30' : ''">
                                            <div class="flex flex-col items-center gap-1">
                                                <div
                                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-400 bg-white/5 group-hover:bg-white/10 transition-colors peer-checked:text-pink-500">
                                                    <i
                                                        class="fas fa-{{ $condition == 'OCD' ? 'brain' : ($condition == 'ADHD' ? 'bolt' : 'plus-circle') }} text-[10px]"></i>
                                                </div>
                                                <span class="font-black text-slate-900 text-[10px]">{{ $condition }}</span>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-1">
                            <div class="bg-indigo-50/10 rounded-2xl p-3 border border-white/10"
                                :class="errors.child_username || errors.child_password ? 'border-rose-500/30' : ''">
                                <div class="flex items-center justify-between mb-2 px-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-child text-indigo-400 text-[10px]"></i>
                                        <span
                                            class="text-[8px] font-black text-indigo-500 uppercase tracking-widest">{{ __('Kid Zone Access') }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <span x-show="errors.child_password"
                                            class="text-[7px] text-rose-500 font-black uppercase tracking-widest"
                                            x-text="errors.child_password"></span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="relative group">
                                        <input type="text" name="child_username" required
                                            class="w-full px-4 h-9 bg-white/10 border border-white/10 rounded-xl transition-all font-bold text-slate-900 text-xs placeholder:text-slate-400/30 focus:border-indigo-400/30 pl-10"
                                            :class="errors.child_username ? 'border-rose-500/50' : (validStatus.username ? 'border-emerald-500/30' : '')"
                                            placeholder="Username">
                                        <div class="absolute left-3 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                                            <div x-show="validating.username" class="animate-spin text-slate-400">
                                                <i class="fas fa-spinner text-[10px]"></i>
                                            </div>
                                            <div x-show="!validating.username && validStatus.username" class="w-4 h-4 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg shadow-emerald-200">
                                                <i class="fas fa-check text-white text-[8px]"></i>
                                            </div>
                                            <div x-show="!validating.username && !validStatus.username && (errors.child_username || $el.closest('.group').querySelector('input').value)" class="w-4 h-4 bg-rose-500 rounded-full flex items-center justify-center shadow-lg shadow-rose-200">
                                                <i class="fas fa-times text-white text-[8px]"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="password" name="child_password" required
                                        class="w-full px-4 h-9 bg-white/10 border border-white/10 rounded-xl transition-all font-bold text-slate-900 text-xs placeholder:text-slate-400/30 focus:border-indigo-400/30"
                                        :class="errors.child_password ? 'border-rose-500/50' : ''"
                                        placeholder="Password">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center gap-4 pt-2">
                        <button type="button" @click="goToStep(1)"
                            class="w-14 h-12 bg-white/5 border border-white/10 text-slate-400 font-black rounded-2xl hover:bg-white/10 transition-colors">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button type="button" @click="goToStep(3)"
                            class="group flex-1 max-w-xs h-12 bg-slate-900 hover:bg-pink-600 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                            <span>{{ __('Choose Specialist') }}</span>
                            <i class="fas fa-chevron-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: SPECIALIST SELECTION -->
                <div x-show="step === 3" x-cloak x-transition.opacity.duration.500ms
                    class="flex flex-col justify-center space-y-4" style="grid-area: 1 / 1">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                            {{ __('Select') }} <span class="text-indigo-600">{{ __('Clincian') }}</span>
                        </h2>
                        <p class="text-slate-400 font-medium text-[10px] tracking-tight italic">
                            {{ __('Choose child’s professional expert.') }}
                        </p>
                        <span x-show="errors.doctor_id"
                            class="text-[7px] text-rose-500 font-black uppercase tracking-widest block mt-1">{{ __('Clinician Selection Required') }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[300px] overflow-y-auto px-1 py-1 custom-scrollbar">
                        @forelse($doctors as $doctor)
                            <label class="relative block cursor-pointer group">
                                <input type="radio" name="doctor_id" value="{{ $doctor->id }}" class="sr-only peer" required
                                    @change="errors.doctor_id = null; const data = JSON.parse(localStorage.getItem('onboarding_form_data') || '{}'); data.doctor_id = $el.value; localStorage.setItem('onboarding_form_data', JSON.stringify(data));">
                                <div class="p-4 bg-white/5 border border-white/10 rounded-2xl transition-all peer-checked:border-indigo-400 peer-checked:bg-white/10 peer-checked:shadow-lg group-hover:bg-white/10"
                                    :class="errors.doctor_id ? 'border-rose-500/30' : ''">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 bg-indigo-50/10 rounded-xl flex items-center justify-center text-indigo-600 shadow-inner overflow-hidden border border-indigo-100/10">
                                            @if($doctor->profile_photo_url)
                                                <img src="{{ $doctor->profile_photo_url }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fas fa-user-md text-lg"></i>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-xs font-black text-slate-900 truncate mb-1">
                                                {{ $doctor->name }}
                                            </h4>
                                            <div class="flex items-center gap-2">
                                                <span class="text-[8px] font-black bg-indigo-50/30 text-indigo-600 px-2 py-0.5 rounded-full uppercase tracking-widest border border-indigo-100/10">
                                                    {{ $doctor->doctorProfile->specialization }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="block text-xs font-black text-indigo-600">EGP {{ number_format($doctor->doctorProfile->price, 0) }}</span>
                                            <span class="text-[7px] text-slate-400 font-black uppercase tracking-widest opacity-60">/Session</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @empty
                            <div class="col-span-full py-12 text-center bg-white/5 rounded-3xl border border-dashed border-slate-200">
                                <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-user-slash text-slate-300"></i>
                                </div>
                                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ __('No Specialists Available') }}</h3>
                                <p class="text-[9px] text-slate-400 mt-1 italic">{{ __('Our medical board is currently processing new applications.') }}</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="flex flex-col items-center space-y-3 pt-2">
                        <div class="flex justify-center gap-4 w-full px-4">
                            <button type="button" @click="goToStep(2)"
                                class="w-14 h-12 bg-white/5 border border-white/10 text-slate-400 font-black rounded-2xl hover:bg-white/10 transition-colors">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button type="submit"
                                class="group flex-1 max-w-xs h-12 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl transition-all duration-500 hover:-translate-y-1 active:scale-95 flex flex-col items-center justify-center leading-none">
                                <span class="text-md">{{ __('Complete Onboarding') }}</span>
                                <span
                                    class="text-[7px] uppercase tracking-widest text-indigo-100 mt-1.5 opacity-80">{{ __('Clinical Network Activation') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Real-time Validation UI helpers (Simplified as logic moved into Alpine)
        function updateIndicator(id, status, text, isError = false) {
            const indicator = document.getElementById(id + 'Indicator');
            const icon = document.getElementById(id + 'Icon');
            const label = document.getElementById(id + 'StatusText');

            if (!status) {
                indicator.classList.add('hidden');
                return;
            }

            indicator.classList.remove('hidden');
            if (isError) {
                icon.className = "fas fa-times-circle text-rose-500";
                label.textContent = text;
                label.className = "text-[7px] font-black uppercase tracking-widest text-rose-500";
            } else {
                icon.className = "fas fa-check-circle text-emerald-500";
                label.textContent = text;
                label.className = "text-[7px] font-black uppercase tracking-widest text-emerald-500";
            }
        }

        // We use a watcher or explicit calls from Alpine to update these indicators
        document.addEventListener('alpine:init', () => {
            Alpine.effect(() => {
                const data = Alpine.store('onboarding_data'); // If we used a store, but here it's local scope.
                // Instead, we call it from the triggerValidation method in the component.
            });
        });
    </script>
</x-onboarding-layout>