<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — Kids Zone 🎉</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { font-family: 'Nunito', sans-serif; box-sizing: border-box; }

        body {
            background: linear-gradient(135deg, #fef9c3 0%, #fde68a 30%, #fca5a5 70%, #ddd6fe 100%);
            min-height: 100vh;
        }

        /* ── Navbar ────────────────────────────── */
        .kids-nav {
            background: linear-gradient(90deg, #f59e0b, #f97316);
            box-shadow: 0 4px 0 #d97706;
            position: sticky; top: 0; z-index: 50;
        }

        .nav-logo {
            font-size: clamp(1rem, 4vw, 1.4rem);
            font-weight: 900;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,.2);
            display: flex; align-items: center; gap: .5rem;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-badge {
            display: flex; align-items: center; gap: .3rem;
            font-weight: 800; font-size: .85rem;
            padding: .3rem .75rem;
            border-radius: 999px;
        }

        .badge-pts  { background:#16a34a; color:#fff; border:2px solid #15803d; }
        .badge-name { background:rgba(255,255,255,.25); color:#7c2d12; }

        .nav-link {
            display: flex; align-items: center; gap: .35rem;
            font-weight: 800; font-size: .85rem; color: #fff;
            padding: .35rem .75rem; border-radius: 999px;
            transition: background .2s;
            text-decoration: none;
        }
        .nav-link:hover { background: rgba(255,255,255,.25); }

        .btn-logout {
            display: flex; align-items: center; gap: .35rem;
            background: #ef4444; color: #fff;
            font-weight: 800; font-size: .85rem;
            padding: .35rem .9rem; border-radius: 999px;
            border: none; cursor: pointer;
            box-shadow: 0 3px 0 #b91c1c;
            transition: transform .1s, box-shadow .1s;
        }
        .btn-logout:active { transform: translateY(2px); box-shadow: none; }

        /* Mobile menu */
        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }

        /* ── Cards ─────────────────────────────── */
        .kids-card {
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 6px 0 rgba(0,0,0,.08);
            transition: transform .2s, box-shadow .2s;
            overflow: hidden;
        }
        .kids-card:hover { transform: translateY(-4px); box-shadow: 0 12px 0 rgba(0,0,0,.08); }

        /* ── Big Touch Button ───────────────────── */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            font-weight: 900; font-size: clamp(.9rem, 3vw, 1.1rem);
            padding: .9rem 2rem; border-radius: 1rem;
            border: none; cursor: pointer;
            box-shadow: 0 5px 0 rgba(0,0,0,.2);
            transition: transform .1s, box-shadow .1s;
            text-decoration: none;
        }
        .btn-primary:active { transform: translateY(3px); box-shadow: 0 2px 0 rgba(0,0,0,.2); }

        .btn-blue   { background: linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; }
        .btn-green  { background: linear-gradient(135deg,#22c55e,#16a34a); color:#fff; }
        .btn-purple { background: linear-gradient(135deg,#a855f7,#7c3aed); color:#fff; }
        .btn-orange { background: linear-gradient(135deg,#f97316,#ef4444); color:#fff; }

        /* ── Stat Box ───────────────────────────── */
        .stat-box {
            border-radius: 1.25rem;
            padding: 1.25rem;
            display: flex; align-items: center; justify-content: space-between;
        }

        /* ── Activity Card Banner ───────────────── */
        .activity-banner {
            height: 7rem;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        .activity-banner::after {
            content: '';
            position: absolute; inset: 0;
            background: repeating-linear-gradient(45deg,rgba(255,255,255,.05) 0,rgba(255,255,255,.05) 5px,transparent 5px,transparent 15px);
        }

        /* ── Quiz option ────────────────────────── */
        .quiz-option {
            display: flex; align-items: center; gap: .75rem;
            padding: .9rem 1rem; border-radius: .875rem;
            border: 2.5px solid #e5e7eb;
            cursor: pointer; transition: all .15s;
            font-weight: 700;
        }
        .quiz-option:hover { border-color: #a855f7; background: #faf5ff; }
        .quiz-option input:checked ~ * { color: #7c3aed; }

        /* ── Page wrapper ───────────────────────── */
        .page-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 1.5rem 1rem 2.5rem;
        }
        @media (min-width: 640px) {
            .page-wrap { padding: 2rem 1.5rem 3rem; }
        }
        @media (min-width: 1024px) {
            .page-wrap { padding: 2.5rem 2rem 4rem; }
        }

        /* ── Section title ──────────────────────── */
        .section-title {
            font-size: clamp(1.2rem, 4vw, 1.6rem);
            font-weight: 900;
            margin-bottom: 1rem;
            display: flex; align-items: center; gap: .5rem;
        }

        /* ── Header stripe ──────────────────────── */
        .page-header {
            background: #fff;
            border-bottom: 3px solid #fde68a;
            padding: .85rem 1rem;
        }
        @media (min-width: 640px) {
            .page-header { padding: 1rem 1.5rem; }
        }

        /* ── Bounce animation ───────────────────── */
        @keyframes kidsBounce {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }
        .bounce-icon { animation: kidsBounce 2s ease-in-out infinite; }

        /* ── Footer ─────────────────────────────── */
        .kids-footer {
            background: linear-gradient(90deg,#f59e0b,#f97316);
            border-top: 3px solid #d97706;
            padding: .6rem 1rem;
            text-align: center;
            font-weight: 800; font-size: .8rem;
            color: #7c2d12;
        }
    </style>
</head>
<body>
<div style="display:flex;flex-direction:column;min-height:100vh;">

    {{-- ══ NAVBAR ══ --}}
    <nav class="kids-nav">
        <div style="max-width:1100px;margin:0 auto;padding:0 1rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;height:56px;">

                {{-- Logo --}}
                <a href="{{ route('child.dashboard') }}" class="nav-logo">
                    <span style="font-size:1.5rem;">🎮</span> Kids Zone
                </a>

                {{-- Desktop links --}}
                <div class="hidden sm:flex" style="align-items:center;gap:.5rem;flex-wrap:wrap;">
                    <a href="{{ route('child.dashboard') }}" class="nav-link">🏠 Home</a>
                    <a href="{{ route('child.rewards') }}"   class="nav-link">🎁 Rewards</a>
                    <span class="nav-badge badge-name">👤 {{ $child->name ?? 'Kiddo' }}</span>
                    <span class="nav-badge badge-pts">🏆 {{ $child->points ?? 0 }} pts</span>
                    <form method="POST" action="{{ route('child.logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Logout
                        </button>
                    </form>
                </div>

                {{-- Mobile: pts + burger --}}
                <div class="sm:hidden" style="display:flex;align-items:center;gap:.5rem;">
                    <span class="nav-badge badge-pts">🏆 {{ $child->points ?? 0 }}</span>
                    <button onclick="var m = document.getElementById('mob-menu'); m.style.display = (m.style.display === 'none' || m.style.display === '') ? 'block' : 'none';"
                        style="background:rgba(255,255,255,.2);border:none;border-radius:.5rem;padding:.4rem;cursor:pointer;color:#fff;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile dropdown --}}
        <div id="mob-menu" class="sm:hidden"
            style="background:rgba(0,0,0,.12);border-top:2px solid rgba(255,255,255,.2);padding:.75rem 1rem;display:none;">
            <div style="display:flex;flex-direction:column;gap:.5rem;">
                <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.25rem;font-weight:800;color:#fff;font-size:.85rem;">
                    👤 {{ $child->name ?? 'Kiddo' }}
                </div>
                <a href="{{ route('child.dashboard') }}" class="nav-link" style="background:rgba(255,255,255,.15);">🏠 Home</a>
                <a href="{{ route('child.rewards') }}"   class="nav-link" style="background:rgba(255,255,255,.15);">🎁 Rewards</a>
                <form method="POST" action="{{ route('child.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout" style="width:100%;justify-content:center;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- ══ HEADER SLOT ══ --}}
    @if(isset($header))
        <div class="page-header">
            <div style="max-width:1100px;margin:0 auto;">
                {{ $header }}
            </div>
        </div>
    @endif

    {{-- ══ MAIN CONTENT ══ --}}
    <main style="flex:1;">
        {{ $slot }}
    </main>

    {{-- ══ FOOTER ══ --}}
    <footer class="kids-footer">
        Kind Step &copy; {{ date('Y') }} — Keep Learning, Keep Growing! 🌟
    </footer>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>
