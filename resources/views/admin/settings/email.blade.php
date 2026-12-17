<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Email Management') }}
        </h2>
    </x-slot>

    <div class="py-12 text-left" dir="ltr">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8">
                    @if(session('success'))
                        <div class="mb-8 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg">
                            <div class="flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                                <span class="font-bold">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg">
                            <div class="flex items-center gap-2">
                                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                                <span class="font-bold">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Main Settings Form -->
                        <div class="space-y-8">
                            <form action="{{ route('admin.settings.email.update') }}" method="POST" class="space-y-8">
                                @csrf

                                <div class="space-y-6">
                                    <div class="flex items-center gap-3 border-b dark:border-gray-700 pb-4">
                                        <div class="p-2 bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-lg">
                                            <i data-lucide="navigation" class="w-6 h-6"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Delivery Control
                                            </h3>
                                            <p class="text-sm text-gray-500 italic">Toggle system-wide email
                                                notifications.</p>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        <div
                                            class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                                            <div>
                                                <span
                                                    class="block font-bold text-gray-700 dark:text-gray-300">Registration
                                                    Receipts</span>
                                                <span class="text-xs text-gray-500">Sent to users after they
                                                    register.</span>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" name="email_registration_enabled" value="1"
                                                    class="sr-only peer" {{ $settings['email_registration_enabled'] ? 'checked' : '' }}>
                                                <div
                                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                                </div>
                                            </label>
                                        </div>

                                        <div
                                            class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                                            <div>
                                                <span
                                                    class="block font-bold text-gray-700 dark:text-gray-300">Administrative
                                                    Alerts</span>
                                                <span class="text-xs text-gray-500">Alerts for new doctor/parent
                                                    signups.</span>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" name="email_admin_alerts_enabled" value="1"
                                                    class="sr-only peer" {{ $settings['email_admin_alerts_enabled'] ? 'checked' : '' }}>
                                                <div
                                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                                </div>
                                            </label>
                                        </div>

                                        <div
                                            class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                                            <div>
                                                <span class="block font-bold text-gray-700 dark:text-gray-300">Status
                                                    Updates</span>
                                                <span class="text-xs text-gray-500">Approval/Rejection
                                                    notifications.</span>
                                            </div>
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" name="email_status_updates_enabled" value="1"
                                                    class="sr-only peer" {{ $settings['email_status_updates_enabled'] ? 'checked' : '' }}>
                                                <div
                                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600">
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-6 pt-4">
                                    <div class="flex items-center gap-3 border-b dark:border-gray-700 pb-4">
                                        <div class="p-2 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 rounded-lg">
                                            <i data-lucide="mail-plus" class="w-6 h-6"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Admin Recipient
                                            </h3>
                                            <p class="text-sm text-gray-500 italic">Who receives administrative alerts?
                                            </p>
                                        </div>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Alert
                                            Email Address</label>
                                        <input type="email" name="admin_alert_email"
                                            value="{{ $settings['admin_alert_email'] }}"
                                            class="w-full rounded-xl border-gray-200 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:bg-gray-900 dark:text-white px-4 py-3 transition-all"
                                            placeholder="admin@example.com">
                                        <p
                                            class="text-[10px] text-gray-400 mt-2 uppercase font-bold tracking-widest italic">
                                            Note: This is separate from the SMTP sender email.</p>
                                    </div>
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                                        <i data-lucide="save" class="w-5 h-5"></i>
                                        <span>Save Email Configuration</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Test Connection Section -->
                        <div
                            class="bg-gray-50 dark:bg-gray-900/30 rounded-3xl p-8 border border-gray-100 dark:border-gray-700/50 flex flex-col justify-center text-center">
                            <div class="mb-6 mx-auto p-4 bg-white dark:bg-gray-800 rounded-2xl shadow-sm inline-block">
                                <i data-lucide="flask-conical" class="w-12 h-12 text-indigo-500"></i>
                            </div>
                            <h3 class="text-xl font-black text-gray-900 dark:text-white mb-2">SMTP Sandbox</h3>
                            <p class="text-sm text-gray-500 mb-8">Test your current mail configuration by sending a
                                sample email to your admin address.</p>

                            <form action="{{ route('admin.settings.email.test') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-8 py-3 bg-white dark:bg-gray-800 border-2 border-indigo-500 text-indigo-600 dark:text-indigo-400 rounded-xl font-bold hover:bg-indigo-500 hover:text-white transition-all transform hover:scale-105 inline-flex items-center gap-2">
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                    <span>Send Live Test</span>
                                </button>
                            </form>

                            <div class="mt-8 pt-6 border-t dark:border-gray-700 text-left">
                                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Connection
                                    Details</h4>
                                <div class="space-y-2 text-xs">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Host:</span>
                                        <span
                                            class="font-mono text-gray-700 dark:text-gray-300">{{ config('mail.mailers.smtp.host') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Port:</span>
                                        <span
                                            class="font-mono text-gray-700 dark:text-gray-300">{{ config('mail.mailers.smtp.port') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Encryption:</span>
                                        <span
                                            class="font-mono text-gray-700 dark:text-gray-300 uppercase">{{ config('mail.mailers.smtp.encryption') ?? 'None' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>