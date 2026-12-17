<x-child-layout>
    <x-slot name="header">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.75rem;">
            <h1 style="font-size:clamp(1.1rem,4vw,1.5rem);font-weight:900;color:#1e1b4b;display:flex;align-items:center;gap:.4rem;margin:0;">
                ✨ Welcome, {{ $child->name }}!
            </h1>
            <div style="display:flex;align-items:center;gap:.4rem;background:#fef3c7;border:2px solid #fde68a;padding:.4rem 1rem;border-radius:999px;font-weight:800;color:#92400e;font-size:.95rem;">
                ⭐ {{ $child->points }} Points
            </div>
        </div>
    </x-slot>

    <div class="page-wrap">

        {{-- ── Flash Messages ── --}}
        @if(session('success'))
            <div style="background:#dcfce7;border:2.5px solid #86efac;color:#166534;border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.25rem;font-weight:700;display:flex;align-items:center;gap:.5rem;">
                🎉 {{ session('success') }}
            </div>
        @endif
        @if($errors->has('access'))
            <div style="background:#fee2e2;border:2.5px solid #fca5a5;color:#991b1b;border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.25rem;font-weight:700;">
                🔒 {{ $errors->first('access') }}
            </div>
        @endif

        {{-- ── Progress Stats ── --}}
        <div style="margin-bottom:1.75rem;">
            <p class="section-title">📊 Your Progress</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:1rem;">
                <div class="stat-box" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);">
                    <div>
                        <p style="font-size:.7rem;font-weight:800;color:#1d4ed8;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .25rem;">Games</p>
                        <p style="font-size:2rem;font-weight:900;color:#1e3a8a;margin:0;">{{ $completedGames }}</p>
                    </div>
                    <span style="font-size:2rem;" class="bounce-icon">🎮</span>
                </div>
                <div class="stat-box" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe);">
                    <div>
                        <p style="font-size:.7rem;font-weight:800;color:#7c3aed;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .25rem;">Videos</p>
                        <p style="font-size:2rem;font-weight:900;color:#4c1d95;margin:0;">{{ $completedVideos }}</p>
                    </div>
                    <span style="font-size:2rem;" class="bounce-icon" style="animation-delay:.3s;">📺</span>
                </div>
                <div class="stat-box" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0);">
                    <div>
                        <p style="font-size:.7rem;font-weight:800;color:#15803d;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .25rem;">Quizzes</p>
                        <p style="font-size:2rem;font-weight:900;color:#14532d;margin:0;">{{ $completedQuizzes }}</p>
                    </div>
                    <span style="font-size:2rem;" class="bounce-icon" style="animation-delay:.6s;">🧠</span>
                </div>
            </div>
        </div>

        {{-- ── Doctor's Note ── --}}
        @if($child->plan && $child->plan->plan_details)
            <div style="background:#eff6ff;border:2.5px solid #bfdbfe;border-radius:1.25rem;padding:1.1rem 1.25rem;margin-bottom:1.75rem;display:flex;align-items:flex-start;gap:.75rem;">
                <span style="font-size:1.5rem;">🩺</span>
                <div>
                    <p style="font-weight:800;color:#1e40af;margin:0 0 .25rem;font-size:.9rem;">Doctor's Note</p>
                    <p style="color:#1e3a8a;margin:0;font-size:.9rem;font-weight:600;">{{ $child->plan->plan_details }}</p>
                </div>
            </div>
        @endif

        {{-- ── Activities ── --}}
        <p class="section-title">🎯 Fun Activities</p>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem;">
            @forelse($activities as $activity)
                @php
                    $route = match(strtolower($activity->type)) {
                        'game'  => route('child.game.show',  $activity->id),
                        'video' => route('child.video.show', $activity->id),
                        'quiz'  => route('child.quiz.show',  $activity->id),
                        default => '#'
                    };
                    $info = match(strtolower($activity->type)) {
                        'game'  => ['grad'=>'linear-gradient(135deg,#3b82f6,#6366f1)', 'shadow'=>'#4338ca', 'emoji'=>'🎮', 'btn'=>'btn-blue',   'label'=>'Play Game'],
                        'video' => ['grad'=>'linear-gradient(135deg,#a855f7,#7c3aed)', 'shadow'=>'#6d28d9', 'emoji'=>'📺', 'btn'=>'btn-purple', 'label'=>'Watch Now'],
                        'quiz'  => ['grad'=>'linear-gradient(135deg,#22c55e,#16a34a)', 'shadow'=>'#15803d', 'emoji'=>'🧠', 'btn'=>'btn-green',  'label'=>'Take Quiz'],
                        default => ['grad'=>'linear-gradient(135deg,#6b7280,#374151)', 'shadow'=>'#1f2937', 'emoji'=>'⭐', 'btn'=>'btn-blue',   'label'=>'Start'],
                    };
                    $locked = strtolower($activity->type) === 'video' && $activity->difficulty_level > 1 && $child->payment_status === 'unpaid';
                @endphp

                <div class="kids-card" style="display:flex;flex-direction:column;position:relative;">

                    {{-- Locked overlay --}}
                    @if($locked)
                        <div style="position:absolute;inset:0;background:rgba(15,23,42,.65);z-index:10;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:1.5rem;backdrop-filter:blur(3px);">
                            <span style="font-size:2.5rem;margin-bottom:.5rem;">🔒</span>
                            <p style="color:#fff;font-weight:800;">Premium Content</p>
                            <p style="color:#cbd5e1;font-size:.8rem;font-weight:600;">Ask your parents to unlock</p>
                        </div>
                    @elseif(isset($activity->is_completed) && $activity->is_completed)
                        <div style="position:absolute;inset:0;background:rgba(255,255,255,.7);z-index:10;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:1.5rem;backdrop-filter:blur(2px);">
                            <span style="font-size:3rem;margin-bottom:.5rem;">✅</span>
                            <p style="color:#166534;font-weight:900;font-size:1.2rem;background:#dcfce7;padding:.4rem 1rem;border-radius:1rem;border:2px solid #86efac;box-shadow:0 4px 0 rgba(134,239,172,.5);">Completed</p>
                        </div>
                    @endif

                    {{-- Banner --}}
                    <div class="activity-banner" style="background:{{ $info['grad'] }};">
                        <span style="font-size:3.5rem;position:relative;z-index:1;">{{ $info['emoji'] }}</span>
                        <span style="position:absolute;top:.6rem;right:.75rem;background:rgba(255,255,255,.25);color:#fff;font-size:.7rem;font-weight:800;padding:.2rem .6rem;border-radius:999px;backdrop-filter:blur(4px);text-transform:uppercase;">
                            {{ ucfirst($activity->type) }}
                        </span>
                    </div>

                    {{-- Content --}}
                    <div style="padding:1.1rem;flex:1;display:flex;flex-direction:column;">
                        <h3 style="font-size:1.05rem;font-weight:800;color:#111827;margin:0 0 .4rem;line-height:1.3;">{{ $activity->title }}</h3>
                        <p style="font-size:.83rem;color:#6b7280;margin:0 0 1rem;flex:1;font-weight:600;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            {{ $activity->description }}
                        </p>
                        <div style="display:flex;align-items:center;justify-content:space-between;border-top:2px dashed #f3f4f6;padding-top:.75rem;">
                            <span style="background:#fef3c7;color:#92400e;font-weight:800;font-size:.8rem;padding:.25rem .6rem;border-radius:.5rem;">
                                ⭐ +{{ $activity->points_reward }} pts
                            </span>
                            <a href="{{ $route }}" class="btn-primary {{ $info['btn'] }}" style="font-size:.85rem;padding:.6rem 1.2rem;">
                                {{ $info['label'] }}
                            </a>
                        </div>
                    </div>
                </div>

            @empty
                <div style="grid-column:1/-1;text-align:center;padding:3rem 1rem;">
                    <span style="font-size:4rem;display:block;margin-bottom:1rem;">📭</span>
                    <p style="font-size:1.1rem;font-weight:800;color:#374151;">No activities yet</p>
                    <p style="color:#9ca3af;font-weight:600;">Your doctor hasn't assigned any activities yet.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-child-layout>
