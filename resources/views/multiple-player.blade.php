<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube Multi-Player</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; padding: 20px; background: #1a1a1a; min-height: 100vh; }
        .input-section { margin-bottom: 30px; text-align: center; }
        input[type="text"] { padding: 12px 16px; width: 400px; max-width: 90%; font-size: 16px; border-radius: 8px; border: none; }
        input[type="number"] { padding: 12px 16px; width: 80px; font-size: 16px; border-radius: 8px; border: none; margin-left: 10px; }
        .btn { padding: 12px 24px; font-size: 16px; margin-left: 10px; cursor: pointer; border-radius: 8px; border: none; background: #f00; color: white; font-weight: bold; }
        .btn:hover { background: #cc0000; }
        .video-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; padding: 20px 0; }
        .video-frame { position: relative; padding-bottom: 56.25%; height: 0; background: #000; border-radius: 12px; overflow: hidden; }
        .video-frame iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; }
        .thumbnail-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; cursor: pointer; display: flex; align-items: center; justify-content: center; background-size: cover; background-position: center; }
        .thumbnail-container::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.3); }
        .play-icon { width: 68px; height: 48px; background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 68 48"><path fill="%23fff" d="M66.52 7.74A5.36 5.36 0 0063 5.32a5.08 5.08 0 00-3.6-1.64C56.4 3.68 52 3.68 52 3.68s-4.4 0-7.4.28a5.08 5.08 0 00-3.6 1.64 5.36 5.36 0 00-3.52 5.42v34.12A5.36 5.36 0 0041 42.68a5.08 5.08 0 003.6-1.64C47.6 41.32 52 41.32 52 41.32s4.4 0 7.4-.28a5.08 5.08 0 003.6 1.64 5.36 5.36 0 003.52-5.42V7.74z"/><path fill="%23000" d="M45 21.58v12.84a1.92 1.92 0 01-1.92 1.92 1.92 1.92 0 01-1.92-1.92V21.58a1.92 1.92 0 011.92-1.92 1.92 1.92 0 011.92 1.92z"/></svg>') no-repeat center; background-size: contain; z-index: 1; }
    </style>
</head>
<body>
    <div class="input-section">
        <form method="GET" action="/">
            <input type="text" name="url" placeholder="Enter YouTube URL" value="{{ request('url') }}">
            <button type="submit" class="btn">Load</button>
            <input type="number" name="frames" value="{{ request('frames', 4) }}">
        </form>
    </div>

    @if($videoId)
    <div class="video-container" id="videoContainer">
        @for($i = 0; $i < $frameCount; $i++)
        <div class="video-frame">
            <div id="player{{ $i }}"></div>
        </div>
        @endfor
    </div>

<script src="https://www.youtube.com/iframe_api"></script>
    <script>
        var videoId = "{{ $videoId }}";
        var playerCount = {{ $frameCount }};
        var players = [];
        var playerReady = false;

        function onYouTubeIframeAPIReady() {
            playerReady = true;
            @for($i = 0; $i < $frameCount; $i++)
            players.push(createPlayer('player{{ $i }}', videoId, {{ $i }}));
            @endfor
        }

        function createPlayer(elementId, videoId, index) {
            var player = new YT.Player(elementId, {
                videoId: videoId,
                playerVars: {
                    'autoplay': 1,
                    'mute': 1,
                    'controls': 1,
                    'rel': 0,
                    'playsinline': 1,
                    'enablejsapi': 1,
                    'origin': window.location.origin
                },
                events: {
                    'onReady': function(event) {
                        event.target.playVideo();
                    }
                }
            });
            return player;
        }

        function resumeAllPlayers() {
            players.forEach(function(player) {
                if (player && player.playVideo) {
                    player.playVideo();
                }
            });
        }

        setInterval(function() {
            if (!document.hidden) {
                players.forEach(function(player) {
                    if (player && player.getPlayerState) {
                        var state = player.getPlayerState();
                        if (state !== YT.PlayerState.PLAYING) {
                            player.playVideo();
                        }
                    }
                });
            }
        }, 1000);

        document.addEventListener('visibilitychange', function() {
            if (document.hidden === false) {
                setTimeout(resumeAllPlayers, 50);
                setTimeout(resumeAllPlayers, 200);
                setTimeout(resumeAllPlayers, 500);
            }
        });

        window.addEventListener('focus', function() {
            setTimeout(resumeAllPlayers, 50);
            setTimeout(resumeAllPlayers, 200);
        });
    </script>
    @endif
</body>
</html>