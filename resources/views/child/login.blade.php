<x-kids-login-layout>
    <div class="w-full max-w-md mx-auto py-2">
        <div
            class="bg-white dark:bg-gray-800 rounded-[3rem] border-4 border-yellow-400  overflow-hidden transform transition-all duration-500">
            <!-- Fun Header -->
            <div class="bg-gradient-to-r from-yellow-400 to-orange-500 p-6 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-20 text-6xl">
                    <i class="fas fa-rocket -rotate-45"></i>
                </div>
                <div
                    class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-lg transform -rotate-3 transition-transform hover:rotate-0 p-3">
                    <x-application-logo class="w-full h-full fill-current text-orange-500" />
                </div>
                <h2 class="text-2xl font-black text-white tracking-tighter uppercase">{{ __('Kids Zone') }}</h2>
                <p class="text-yellow-100 font-bold text-[10px] uppercase tracking-[0.3em] mt-0.5">
                    {{ __('Ready for a mission?') }}</p>
            </div>

            <div class="p-6 md:p-8">
                <!-- Session Status / Errors -->
                <x-auth-session-status class="mb-4 text-xs" :status="session('status')" />

                <form method="POST" action="{{ route('child.login.post') }}" class="space-y-4">
                    @csrf

                    <!-- Username -->
                    <div>
                        <x-input-label for="username" :value="__('Hero Name')"
                            class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1.5 ml-1" />
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-yellow-500 transition-colors">
                                <i class="fas fa-user-astronaut text-lg"></i>
                            </span>
                            <x-text-input id="username"
                                class="block w-full pl-11 py-3 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-yellow-400 focus:ring-yellow-400 font-bold text-base"
                                type="text" name="username" :value="old('username')" required autofocus
                                placeholder="Type your name..." />
                        </div>
                        <x-input-error :messages="$errors->get('username')" class="mt-1 text-xs" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Secret Key')"
                            class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1.5 ml-1" />
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-orange-500 transition-colors">
                                <i class="fas fa-key text-lg"></i>
                            </span>
                            <x-text-input id="password"
                                class="block w-full pl-11 py-3 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-orange-400 focus:ring-orange-400 font-bold text-base"
                                type="password" name="password" required autocomplete="current-password"
                                placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                    </div>

                    <div class="pt-2 text-center">
                        <button type="submit"
                            class="w-full bg-gradient-to-br from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 text-white font-black py-4 px-8 rounded-2xl text-lg shadow-[0_6px_0_0_#ea580c] active:shadow-none active:translate-y-1.5 transform transition-all uppercase tracking-tighter">
                            {{ __('Enter Base Now!') }}
                        </button>

                        <a href="{{ url('/') }}"
                            class="inline-block mt-6 text-[10px] font-black text-gray-300 hover:text-gray-500 uppercase tracking-widest transition-colors">
                            <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to Earth') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-kids-login-layout>