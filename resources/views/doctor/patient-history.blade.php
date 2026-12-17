<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Patient Activity History') }}: {{ $child->name }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('doctor.patients.report', $child->id) }}"
                    class="px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white rounded-lg hover:bg-blue-700 transition text-sm font-bold flex items-center gap-2">
                    📊 View Full Report
                </a>
                <a href="{{ route('doctor.dashboard') }}"
                    class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 transition text-sm font-bold">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div
                    class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Points</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $child->points }}</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Sessions</p>
                    <p class="text-2xl font-bold text-green-600">{{ $child->sessions->count() }}</p>
                </div>
                <div
                    class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Last Active</p>
                    <p class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $child->sessions->last() ? $child->sessions->last()->login_at->diffForHumans() : 'Never' }}
                    </p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-6 text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg text-blue-600">🕒</span>
                        Login Sessions
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-gray-700 text-gray-500 text-sm">
                                    <th class="py-3 px-4 font-medium">Login Time</th>
                                    <th class="py-3 px-4 font-medium">Logout Time</th>
                                    <th class="py-3 px-4 font-medium">Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($child->sessions->sortByDesc('login_at') as $session)
                                    <tr
                                        class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                        <td class="py-4 px-4 text-sm text-gray-700 dark:text-gray-300 font-medium">
                                            {{ $session->login_at->format('M d, Y - h:i A') }}
                                        </td>
                                        <td class="py-4 px-4 text-sm text-gray-500 dark:text-gray-400">
                                            {{ $session->logout_at ? $session->logout_at->format('h:i A') : 'Ongoing' }}
                                        </td>
                                        <td class="py-4 px-4 text-sm text-gray-600 dark:text-gray-400">
                                            @if($session->duration)
                                                {{ floor($session->duration / 60) }}m {{ $session->duration % 60 }}s
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-8 text-center text-gray-500 italic">No recorded sessions.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <h3 class="text-lg font-bold mt-12 mb-6 text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="p-2 bg-purple-100 dark:bg-purple-900 rounded-lg text-purple-600">🎮</span>
                        Activity Completion
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-gray-700 text-gray-500 text-sm">
                                    <th class="py-3 px-4 font-medium">Date</th>
                                    <th class="py-3 px-4 font-medium">Activity</th>
                                    <th class="py-3 px-4 font-medium">Score</th>
                                    <th class="py-3 px-4 font-medium">Time Taken</th>
                                    <th class="py-3 px-4 font-medium">Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($child->logs->sortByDesc('completed_at') as $log)
                                    <tr
                                        class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                        <td class="py-4 px-4 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $log->completed_at->format('M d, Y') }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <span
                                                class="px-2 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded text-xs font-bold">
                                                {{ $log->activity->title }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-sm font-bold text-gray-700 dark:text-gray-300">
                                            {{ $log->score ?? '-' }}%
                                        </td>
                                        <td class="py-4 px-4 text-sm text-gray-500">
                                            {{ floor($log->completion_time / 60) }}m {{ $log->completion_time % 60 }}s
                                        </td>
                                        <td class="py-4 px-4 text-sm font-bold text-green-600">
                                            +{{ $log->points_earned }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-gray-500 italic">No activity logs
                                            found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Doctor Notes / Treatment Plan Section --}}
                    <h3 class="text-lg font-bold mt-12 mb-6 text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="p-2 bg-indigo-100 dark:bg-indigo-900 rounded-lg text-indigo-600">🩺</span>
                        Current Treatment Plan & Notes
                    </h3>

                    <div class="bg-indigo-50 dark:bg-gray-700/50 p-6 rounded-xl border border-indigo-100 dark:border-gray-600">
                        <form action="{{ route('doctor.patients.treatment-plan.store', $child->id) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="plan_details" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Doctor's Notes / Plan Details (Visible to Child & Parent)</label>
                                <textarea name="plan_details" id="plan_details" rows="4" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500">{{ old('plan_details', $child->plan->plan_details ?? '') }}</textarea>
                                @error('plan_details') <span class="text-sm text-red-500 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-6">
                                <label for="difficulty_progression" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Recommended Difficulty</label>
                                <select name="difficulty_progression" id="difficulty_progression" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Easy" {{ ($child->plan->difficulty_progression ?? '') == 'Easy' ? 'selected' : '' }}>Easy - Starting Point</option>
                                    <option value="Medium" {{ ($child->plan->difficulty_progression ?? '') == 'Medium' ? 'selected' : '' }}>Medium - Progression</option>
                                    <option value="Hard" {{ ($child->plan->difficulty_progression ?? '') == 'Hard' ? 'selected' : '' }}>Hard - Advanced</option>
                                </select>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow-sm transition">
                                    {{ $child->plan ? 'Update Plan' : 'Save Treatment Plan' }}
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>