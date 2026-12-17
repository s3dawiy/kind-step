<x-child-layout>
    <x-slot name="header">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:.75rem;">
            <h1 style="font-size:clamp(1.1rem,4vw,1.4rem);font-weight:900;color:#1e1b4b;display:flex;align-items:center;gap:.4rem;margin:0;">
                📺 Watching: {{ $activity->title }}
            </h1>
            <div style="display:flex;align-items:center;gap:.4rem;background:#f3e8ff;border:2px solid #d8b4fe;padding:.4rem 1rem;border-radius:999px;font-weight:800;color:#6b21a8;font-size:.95rem;">
                ⭐ Reward: {{ $activity->points_reward }} pts
            </div>
        </div>
    </x-slot>

    <div class="page-wrap" style="max-width:800px;">
        <div class="kids-card" style="padding:1.5rem;text-align:center;">
            
            @php
                $url = $activity->content_url ?? '';
                $embedUrl = null;

                if (preg_match('/youtu\.be\/([a-zA-Z0-9_\-]+)/i', $url, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                } elseif (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_\-]+)/i', $url, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                }

                $isDirectVideo = $url && !$embedUrl;
            @endphp

            <div style="background:#000;border-radius:1rem;overflow:hidden;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:center;min-height:300px;box-shadow:inset 0 0 20px rgba(0,0,0,.5);">
                @if($embedUrl)
                    <div id="youtube-player" style="width:100%;aspect-ratio:16/9;"></div>
                @elseif($isDirectVideo)
                    <video id="native-video" src="{{ $url }}" controls autoplay style="width:100%;max-height:60vh;"></video>
                @else
                    <div style="color:#fff;padding:2rem;">
                        <span style="font-size:4rem;display:block;margin-bottom:1rem;color:#d8b4fe;">😢</span>
                        <h3 style="font-size:1.5rem;font-weight:800;margin:0 0 .5rem;">No Video Available</h3>
                        <p style="color:#a8a29e;margin:0;">This activity has no video content yet.</p>
                    </div>
                @endif
            </div>

            <form action="{{ route('child.video.finish', $activity->id) }}" method="POST" id="video-form" style="display:none;margin-top:1.5rem;text-align:center;">
                @csrf
                <input type="hidden" name="completion_time" id="completion_time" value="0">
                
                <p style="color:#6b7280;font-weight:700;margin-bottom:1rem;">You finished the video! Click below to claim points.</p>
                
                <button type="submit" class="btn-primary btn-purple" style="width:100%;max-width:300px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    Done Watching
                </button>
            </form>
        </div>
    </div>

    <script>
        let startTime = Date.now();
        function videoFinished() {
            let endTime = Date.now();
            document.getElementById('completion_time').value = Math.floor((endTime - startTime) / 1000);
            document.getElementById('video-form').style.display = 'block';
            document.getElementById('video-form').scrollIntoView({ behavior: 'smooth' });
        }

        // Handle native video
        const nativeVid = document.getElementById('native-video');
        if(nativeVid) {
            nativeVid.addEventListener('ended', videoFinished);
        }

        // Handle YouTube video via Iframe API
        @if($embedUrl)
        var ytScript = document.createElement('script');
        ytScript.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(ytScript, firstScriptTag);

        var player;
        function onYouTubeIframeAPIReady() {
            // Extract Video ID from Embed URL
            let embedUrl = "{{ $embedUrl }}";
            let videoId = embedUrl.split('/').pop().split('?')[0];
            
            player = new YT.Player('youtube-player', {
                height: '100%',
                width: '100%',
                videoId: videoId,
                events: {
                    'onStateChange': onPlayerStateChange
                }
            });
        }

        function onPlayerStateChange(event) {
            if (event.data === YT.PlayerState.ENDED) {
                videoFinished();
            }
        }
        @endif
    </script>
</x-child-layout>
