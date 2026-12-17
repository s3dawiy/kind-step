<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manage Quiz:') }} {{ $quiz->title }}
            </h2>
            <a href="{{ route('doctor.quizzes.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-indigo-600">
                &larr; Back to Quizzes
            </a>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ questionType: 'mcq' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Quiz Details -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6 flex justify-between items-start border-l-4 border-indigo-500">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $quiz->title }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">{{ $quiz->activity->description ?? 'No description provided.' }}</p>
                    <div class="flex gap-4 text-sm">
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-bold">🎯 Condition: {{ $quiz->activity->condition_focus ?? 'All' }}</span>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-bold">⭐ Points: {{ $quiz->activity->points_reward ?? 10 }}</span>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full font-bold">🔥 Difficulty: {{ $quiz->activity->difficulty_level ?? 1 }}/5</span>
                    </div>
                </div>
                <!-- Action Buttons if needed -->
            </div>

            <!-- Existing Questions List -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg form-section">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Existing Questions ({{ $quiz->questions->count() }})</h3>
                </div>
                
                @if($quiz->questions->count() > 0)
                    <div class="p-6 space-y-4">
                        @foreach($quiz->questions as $index => $q)
                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600 relative">
                                <div class="flex justify-between items-start gap-4">
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-900 dark:text-white mb-2">
                                            <span class="text-indigo-500 mr-2">Q{{ $index + 1 }}.</span> {{ $q->question }}
                                        </p>
                                        <div class="text-sm text-gray-600 dark:text-gray-300 grid grid-cols-2 gap-2 mt-2">
                                            <p><span class="font-bold">Type:</span> {{ strtoupper(str_replace('_', ' ', $q->type)) }}</p>
                                            <p><span class="font-bold">Points:</span> {{ $q->points }}</p>
                                            
                                            @if($q->type === 'mcq' && $q->options)
                                                <div class="col-span-2 mt-2 bg-white dark:bg-gray-800 p-3 rounded border dark:border-gray-600">
                                                    <p class="font-bold text-xs uppercase mb-1 text-gray-500">Options:</p>
                                                    <ul class="list-disc list-inside">
                                                        @foreach(json_decode($q->options, true) as $key => $val)
                                                            <li class="{{ json_decode($q->correct) === $key ? 'text-green-600 font-bold' : '' }}">
                                                                {{ $key }}: {{ $val }}
                                                                @if(json_decode($q->correct) === $key) ✅ @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @elseif($q->type === 'true_false')
                                                <p class="col-span-2 text-green-600 font-bold mt-2">Correct Answer: {{ ucfirst(json_decode($q->correct)) }}</p>
                                            @elseif($q->type === 'text')
                                                <p class="col-span-2 text-green-600 font-bold mt-2">Acceptable Answer contains: "{{ json_decode($q->correct) }}"</p>
                                            @endif
                                        </div>
                                    </div>
                                    <form action="{{ route('doctor.questions.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Remove question?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 hover:text-red-700 p-2"><i data-lucide="trash-2" class="w-5 h-5"></i></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-12 text-center text-gray-500">
                        <i data-lucide="help-circle" class="w-12 h-12 mx-auto text-gray-400 mb-3 hover:text-indigo-500 transition-colors"></i>
                        <p>No questions added to this quiz yet.</p>
                    </div>
                @endif
            </div>

            <!-- Add New Question Form -->
            <div class="bg-indigo-50 dark:bg-gray-800/80 shadow sm:rounded-lg border border-indigo-100 dark:border-gray-700">
                <div class="p-6 border-b border-indigo-100 dark:border-gray-700 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-6 h-6 text-indigo-600"></i>
                    <h3 class="text-lg font-bold text-indigo-900 dark:text-indigo-300">Add New Question</h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('doctor.quizzes.questions.store', $quiz->id) }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <div class="md:col-span-3">
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Question Text</label>
                                <input type="text" name="question" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="What is...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1 dark:text-gray-300">Points</label>
                                <input type="number" name="points" required min="1" value="5" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-300">Question Type</label>
                            <select name="type" x-model="questionType" required class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="mcq">Multiple Choice</option>
                                <option value="true_false">True / False</option>
                                <option value="text">Short Text / Fill in blank</option>
                            </select>
                        </div>

                        <!-- MCQ Fields -->
                        <div x-show="questionType === 'mcq'" class="bg-white dark:bg-gray-900 p-4 rounded-lg border border-gray-200 dark:border-gray-700 mb-6 space-y-4">
                            <h4 class="font-bold text-sm text-gray-700 dark:text-gray-300 mb-2">Choices & Answer</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <input type="text" name="options[a]" placeholder="Option A" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600" :required="questionType === 'mcq'">
                                <input type="text" name="options[b]" placeholder="Option B" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600" :required="questionType === 'mcq'">
                                <input type="text" name="options[c]" placeholder="Option C" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600">
                                <input type="text" name="options[d]" placeholder="Option D" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1 mt-2 text-indigo-600 dark:text-indigo-400">Correct Option</label>
                                <select name="correct_option" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600" :required="questionType === 'mcq'">
                                    <option value="a">Option A</option>
                                    <option value="b">Option B</option>
                                    <option value="c">Option C</option>
                                    <option value="d">Option D</option>
                                </select>
                            </div>
                        </div>

                        <!-- True/False Fields -->
                        <div x-show="questionType === 'true_false'" class="bg-white dark:bg-gray-900 p-4 rounded-lg border border-gray-200 dark:border-gray-700 mb-6">
                            <label class="block text-sm font-medium mb-1 text-indigo-600 dark:text-indigo-400">Correct Answer</label>
                            <select name="correct_boolean" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600" :required="questionType === 'true_false'">
                                <option value="true">True</option>
                                <option value="false">False</option>
                            </select>
                        </div>

                        <!-- Text Fields -->
                        <div x-show="questionType === 'text'" class="bg-white dark:bg-gray-900 p-4 rounded-lg border border-gray-200 dark:border-gray-700 mb-6">
                            <label class="block text-sm font-medium mb-1 text-indigo-600 dark:text-indigo-400">Required Keyword / Answer</label>
                            <input type="text" name="correct_text" placeholder="e.g. Brain, Focus" class="w-full rounded border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-600" :required="questionType === 'text'">
                            <p class="text-xs text-gray-500 mt-1">Child must type a word containing this to pass.</p>
                        </div>

                        <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold rounded-lg shadow hover:bg-indigo-700 transition-colors">
                            Save Question
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <script>
        // Add Lucide icons to form
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-app-layout>
