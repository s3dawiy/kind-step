<x-child-layout>
    <x-slot name="header">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.75rem;">
            <h1 style="font-size:clamp(1.1rem,4vw,1.4rem);font-weight:900;color:#1e1b4b;display:flex;align-items:center;gap:.4rem;margin:0;">
                🎮 Playing: {{ $activity->title }}
            </h1>
            <div style="display:flex;align-items:center;gap:.4rem;background:#dbeafe;border:2px solid #bfdbfe;padding:.4rem 1rem;border-radius:999px;font-weight:800;color:#1e40af;font-size:.95rem;">
                ⭐ Reward: {{ $activity->points_reward }} pts
            </div>
        </div>
    </x-slot>

    <div class="page-wrap" style="max-width:900px;">
        <div class="kids-card" style="padding:1.5rem;text-align:center;">

            <div id="game-score-toast" style="display:none;background:#dcfce7;border:2px solid #86efac;color:#166534;font-weight:800;padding:1rem;border-radius:1rem;margin-bottom:1.5rem;animation:kidsBounce 2s infinite;">
                🎉 Score recorded! Click "Finish & Claim Points" to save your progress.
            </div>

            <div style="background:#111827;border-radius:1rem;overflow:hidden;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:center;min-height:440px;box-shadow:inset 0 0 20px rgba(0,0,0,.5);">
                @if($activity->content_url)
                    <iframe
                        id="game-iframe"
                        src="{{ $activity->content_url }}"
                        style="width:100%;min-height:450px;border:none;"
                        allow="fullscreen"
                        sandbox="allow-scripts allow-same-origin allow-forms allow-popups">
                    </iframe>
                @else
                    <div style="color:#fff;padding:2rem;">
                        <span style="font-size:4rem;display:block;margin-bottom:1rem;color:#60a5fa;" class="bounce-icon">🕹️</span>
                        <h3 style="font-size:1.5rem;font-weight:800;margin:0 0 .5rem;">No Game Available</h3>
                        <p style="color:#9ca3af;margin:0;">This activity has no game content yet.</p>
                    </div>
                @endif
            </div>

            <form action="{{ route('child.game.finish', $activity->id) }}" method="POST" id="game-form" style="display:none;">
                @csrf
                <input type="hidden" name="score" id="game_score" value="0">
                <input type="hidden" name="completion_time" id="game_time" value="0">
                <input type="hidden" name="moves" id="game_moves" value="0">
            </form>
        </div>
    </div>

    <script>
        window.addEventListener('message', function (event) {
            if (event.data && event.data.type === 'GAME_FINISHED') {
                document.getElementById('game_score').value = event.data.score || 50;
                document.getElementById('game_time').value  = event.data.completion_time || 120;
                if(event.data.moves) {
                    document.getElementById('game_moves').value = event.data.moves;
                }
                
                document.getElementById('game-score-toast').style.display = 'block';
                document.getElementById('game-score-toast').textContent = "🎉 Game Finished! Saving your points...";
                
                // Automatically submit the form to claim points
                setTimeout(() => {
                    document.getElementById('game-form').submit();
                }, 1000); // 1 second delay to show the toast
            }
        });
    </script>
</x-child-layout>
