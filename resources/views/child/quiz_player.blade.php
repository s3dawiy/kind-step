<x-child-layout>
    <x-slot name="header">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.75rem;">
            <h1 style="font-size:clamp(1.1rem,4vw,1.4rem);font-weight:900;color:#1e1b4b;display:flex;align-items:center;gap:.4rem;margin:0;">
                🧠 Quiz: {{ $quiz->title }}
            </h1>
            <div style="display:flex;align-items:center;gap:.4rem;background:#dcfce7;border:2px solid #bbf7d0;padding:.4rem 1rem;border-radius:999px;font-weight:800;color:#166534;font-size:.95rem;">
                ⭐ Reward: {{ $activity->points_reward }} pts
            </div>
        </div>
    </x-slot>

    <div class="page-wrap" style="max-width:800px;">
        <div class="kids-card" style="padding:1.5rem;">
            
            <p style="font-size:1.1rem;font-weight:700;color:#4b5563;margin-bottom:2rem;text-align:center;">
                {{ $activity->description }}
            </p>

            <form action="{{ route('child.quiz.submit', $activity->id) }}" method="POST" id="quiz-form">
                @csrf
                <input type="hidden" name="completion_time" id="completion_time" value="0">
                
                <div style="display:flex;flex-direction:column;gap:1.5rem;margin-bottom:2rem;">
                    @foreach($quiz->questions as $index => $question)
                        <div style="background:#f9fafb;border:2.5px solid #e5e7eb;border-radius:1.25rem;padding:1.5rem;">
                            <h3 style="font-size:1.1rem;font-weight:900;color:#111827;margin:0 0 1rem;">
                                <span style="background:#22c55e;color:#fff;border-radius:50%;width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;font-size:.9rem;margin-right:.5rem;">
                                    {{ $index + 1 }}
                                </span>
                                {{ $question->question }}
                            </h3>
                            
                            <div style="display:flex;flex-direction:column;gap:.75rem;">
                                @if($question->type === 'mcq' || $question->type === 'true_false')
                                    @php $options = is_string($question->options) ? json_decode($question->options, true) : $question->options; @endphp
                                    @foreach($options as $val => $label)
                                        <label class="quiz-option">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $val }}" required style="width:1.2rem;height:1.2rem;accent-color:#22c55e;">
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                @elseif($question->type === 'text')
                                    <input type="text" name="answers[{{ $question->id }}]" required 
                                        style="width:100%;border:2.5px solid #e5e7eb;border-radius:.875rem;padding:.9rem 1rem;font-size:1rem;font-weight:700;outline:none;" 
                                        placeholder="Type your answer here..."
                                        onfocus="this.style.borderColor='#22c55e'" onblur="this.style.borderColor='#e5e7eb'">
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div style="text-align:center;">
                    <button type="submit" class="btn-primary btn-green" style="width:100%;max-width:300px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Submit Answers
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let startTime = Date.now();
        document.getElementById('quiz-form').addEventListener('submit', function() {
            let endTime = Date.now();
            document.getElementById('completion_time').value = Math.floor((endTime - startTime) / 1000);
        });
    </script>
</x-child-layout>
