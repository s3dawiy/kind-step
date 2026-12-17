<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('System Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    @if(session('success'))
                        <div
                            class="mb-8 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg animate-fade-in-down">
                            <div class="flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                                <span class="font-bold">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-8">
                        @csrf
                        @method('PATCH')

                        <!-- General Settings Section -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 border-b dark:border-gray-700 pb-4">
                                <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 rounded-lg">
                                    <i data-lucide="layout" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Site Identity</h3>
                                    <p class="text-sm text-gray-500 italic">Configure how your site looks to others.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Site
                                        Name</label>
                                    <input type="text" name="site_name"
                                        value="{{ $settings->get('site_name', config('app.name')) }}"
                                        class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Website
                                        Logo</label>
                                    <div class="mt-1 flex items-center gap-4">
                                        @if($settings->has('logo'))
                                            <img src="{{ asset('storage/' . $settings->get('logo')) }}" alt="Logo"
                                                class="h-12 w-12 object-contain rounded border dark:border-gray-700">
                                        @endif
                                        <input type="file" name="logo"
                                            class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all">
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Favicon</label>
                                    <div class="mt-1 flex items-center gap-4">
                                        @if($settings->has('favicon'))
                                            <img src="{{ asset('storage/' . $settings->get('favicon')) }}" alt="Favicon"
                                                class="h-8 w-8 object-contain rounded border dark:border-gray-700">
                                        @endif
                                        <input type="file" name="favicon"
                                            class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Integrations Section -->
                        <div class="space-y-6 pt-4">
                            <div class="flex items-center gap-3 border-b dark:border-gray-700 pb-4">
                                <div class="p-2 bg-red-100 dark:bg-red-900/30 text-red-600 rounded-lg">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Google OAuth Integration
                                    </h3>
                                    <p class="text-sm text-gray-500 italic">Configure Google Login credentials.</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Client
                                        ID</label>
                                    <input type="password" name="google_client_id"
                                        value="{{ $settings->get('google_client_id', config('services.google.client_id')) }}"
                                        class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all font-mono text-xs">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Client
                                        Secret</label>
                                    <input type="password" name="google_client_secret"
                                        value="{{ $settings->get('google_client_secret', config('services.google.client_secret')) }}"
                                        class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all font-mono text-xs">
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Redirect
                                        URL</label>
                                    <input type="text" name="google_redirect_url"
                                        value="{{ $settings->get('google_redirect_url', config('services.google.redirect')) }}"
                                        class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all font-mono text-xs">
                                    <p class="text-[10px] text-gray-400 mt-1 uppercase font-bold tracking-widest">
                                        Recommended: {{ url('/auth/google/callback') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-8 flex justify-end">
                            <button type="submit"
                                class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-xl shadow-indigo-200 dark:shadow-none transition-all transform hover:-translate-y-1 flex items-center gap-2">
                                <i data-lucide="save" class="w-5 h-5"></i>
                                <span>Save All Settings</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>