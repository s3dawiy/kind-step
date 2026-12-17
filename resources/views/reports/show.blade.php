<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                <span class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg text-blue-600">📊</span>
                {{ __('Performance Report') }}: {{ $child->name }}
            </h2>
            <a href="{{ $viewerRole === 'doctor' ? route('doctor.patients.history', $child->id) : route('parent.child.progress', $child->id) }}"
                class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 transition text-sm font-bold">
                Back to {{ $viewerRole === 'doctor' ? 'Patient History' : 'Progress' }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- High-Level Overview Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-2 uppercase tracking-wide">Total Score Avg</p>
                    <p class="text-4xl font-extrabold text-blue-600">{{ number_format($overallSuccessRate, 1) }}%</p>
                </div>
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-2 uppercase tracking-wide">Total Points</p>
                    <p class="text-4xl font-extrabold text-indigo-600">{{ $child->points }}</p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-2 uppercase tracking-wide">Time in Platform</p>
                    <p class="text-3xl font-extrabold text-green-600">
                        {{ floor($totalTimeSpent / 3600) }}h {{ floor(($totalTimeSpent % 3600) / 60) }}m
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-2 uppercase tracking-wide">Total Sessions</p>
                    <p class="text-4xl font-extrabold text-purple-600">{{ $totalSessions }}</p>
                </div>
            </div>

            {{-- Breakdown by Activity Type --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 md:p-8">
                    <h3 class="text-xl font-bold mb-6 text-gray-900 dark:text-white border-b pb-4 border-gray-100 dark:border-gray-700">Activity Type Breakdown</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($byType as $typeStat)
                            <div class="p-6 rounded-xl bg-gray-50 dark:bg-gray-700/30 border border-gray-100 dark:border-gray-600">
                                <h4 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center gap-2">
                                    @if($typeStat->type === 'Game') 🎮 @elseif($typeStat->type === 'Video') 📺 @else 📝 @endif
                                    {{ $typeStat->type }}s
                                </h4>
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 dark:text-gray-400">Activities Completed</span>
                                        <span class="font-bold text-gray-900 dark:text-white text-lg">{{ $typeStat->count }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500 dark:text-gray-400">Average Score</span>
                                        <span class="font-bold text-blue-600 text-lg">{{ number_format($typeStat->avg_score, 1) }}%</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($byType->isEmpty())
                            <div class="col-span-3 text-center py-8 text-gray-500 italic">
                                No activity data available yet.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Performance Trend (Last 30 Days) --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 md:p-8">
                    <h3 class="text-xl font-bold mb-6 text-gray-900 dark:text-white border-b pb-4 border-gray-100 dark:border-gray-700">
                        📈 Performance Trend (Last 30 Days)
                    </h3>
                    
                    <div class="h-64 flex items-end gap-2 px-4 pb-8 border-b border-gray-100 dark:border-gray-700">
                        @forelse($trendData as $data)
                            <div class="flex-1 flex flex-col items-center group relative">
                                <div class="w-full bg-blue-500 rounded-t-lg transition-all hover:bg-blue-600 cursor-help" 
                                     style="height: {{ $data->avg_score }}%; min-height: 4px;"
                                     title="{{ $data->date }}: {{ round($data->avg_score) }}%">
                                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-10 font-bold">
                                        {{ round($data->avg_score) }}% | +{{ $data->points }} pts
                                    </div>
                                </div>
                                <span class="text-[9px] text-gray-400 mt-2 transform -rotate-45 origin-top-left">{{ date('m/d', strtotime($data->date)) }}</span>
                            </div>
                        @empty
                            <div class="w-full h-full flex items-center justify-center text-gray-400 italic">
                                Not enough data to show trends yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Detailed Activity Performance --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 md:p-8">
                    <h3 class="text-xl font-bold mb-6 text-gray-900 dark:text-white border-b pb-4 border-gray-100 dark:border-gray-700">Detailed Activity Performance</h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b-2 border-gray-200 dark:border-gray-600 text-gray-500 text-sm uppercase tracking-wider">
                                    <th class="py-3 px-4 font-bold">Activity Name</th>
                                    <th class="py-3 px-4 font-bold">Type</th>
                                    <th class="py-3 px-4 font-bold text-center">Attempts</th>
                                    <th class="py-3 px-4 font-bold text-center">Avg Score</th>
                                    <th class="py-3 px-4 font-bold text-center">Best Score</th>
                                    <th class="py-3 px-4 font-bold text-right">Points Earned</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activityStats as $stat)
                                    <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                        <td class="py-4 px-4 font-bold text-gray-800 dark:text-gray-200">
                                            {{ $stat->activity->title }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded text-xs font-bold">
                                                {{ $stat->activity->type }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-center text-gray-600 dark:text-gray-400 font-medium">
                                            {{ $stat->attempts }}
                                        </td>
                                        <td class="py-4 px-4 text-center">
                                            <span class="font-bold {{ $stat->avg_score >= 80 ? 'text-green-600' : ($stat->avg_score >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                                {{ number_format($stat->avg_score, 1) }}%
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-center font-bold text-gray-700 dark:text-gray-300">
                                            {{ $stat->best_score }}%
                                        </td>
                                        <td class="py-4 px-4 text-right font-bold text-indigo-600">
                                            +{{ $stat->total_points }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-gray-500 italic">
                                            The child has not completed any activities yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 md:p-8">
                    <h3 class="text-xl font-bold mb-6 text-gray-900 dark:text-white border-b pb-4 border-gray-100 dark:border-gray-700">Activity Logs (Time & Moves)</h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b-2 border-gray-200 dark:border-gray-600 text-gray-500 text-sm uppercase tracking-wider">
                                    <th class="py-3 px-4 font-bold">Date</th>
                                    <th class="py-3 px-4 font-bold">Activity Name</th>
                                    <th class="py-3 px-4 font-bold">Type</th>
                                    <th class="py-3 px-4 font-bold text-center">Score</th>
                                    <th class="py-3 px-4 font-bold text-center">Time Spent</th>
                                    <th class="py-3 px-4 font-bold text-center">Moves</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLogs as $log)
                                    <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                        <td class="py-4 px-4 text-sm font-bold text-gray-600">
                                            {{ $log->completed_at ? $log->completed_at->format('M d, H:i') : 'N/A' }}
                                        </td>
                                        <td class="py-4 px-4 font-bold text-gray-800 dark:text-gray-200">
                                            {{ $log->activity->title }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 rounded text-xs font-bold">
                                                {{ ucfirst($log->activity->type) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-center font-bold">
                                            {{ $log->score }}%
                                        </td>
                                        <td class="py-4 px-4 text-center font-bold text-gray-700 dark:text-gray-300">
                                            @if($log->completion_time)
                                                {{ gmdate('i:s', $log->completion_time) }} min
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-center font-bold text-purple-600">
                                            @if(is_array($log->details) && isset($log->details['moves']))
                                                {{ $log->details['moves'] }} moves
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-gray-500 italic">
                                            No detailed logs available yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button onclick="window.print()" class="px-6 py-3 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-900 font-bold rounded-xl shadow-md transition-transform hover:scale-105 active:scale-95 flex items-center gap-2">
                    🖨️ Print / Export PDF
                </button>
            </div>

        </div>
    </div>
</x-app-layout>
