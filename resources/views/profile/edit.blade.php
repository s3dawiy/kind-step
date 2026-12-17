<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-lg sm:rounded-xl border border-gray-100">
                <div class="max-w-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">👤</span>
                        <h3 class="text-lg font-bold text-gray-900">Personal Information</h3>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-lg sm:rounded-xl border border-gray-100">
                <div class="max-w-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">🔒</span>
                        <h3 class="text-lg font-bold text-gray-900">Security</h3>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow-lg sm:rounded-xl border border-red-100">
                <div class="max-w-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">⚠️</span>
                        <h3 class="text-lg font-bold text-red-600">Danger Zone</h3>
                    </div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
