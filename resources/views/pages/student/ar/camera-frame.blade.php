<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Scanner AR Kamera — LMS 3D</title>

    <script src="https://aframe.io/releases/1.6.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/c-frame/aframe-extras@7.5.0/dist/aframe-extras.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js/aframe/build/aframe-ar.js"></script>
    <style>
        body {
            margin: 0;
            overflow: hidden;
        }
        .ar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 999999;
            pointer-events: none;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0));
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .ar-overlay-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
        }
        .ar-badge {
            background-color: #9333ea;
            color: white;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .ar-text {
            font-size: 13px;
            font-weight: 600;
            color: #f3e8ff;
            text-shadow: 0 1px 2px rgba(0,0,0,0.8);
        }
        .ar-anim-btn {
            pointer-events: auto;
            background-color: #d97706;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            transition: all 0.2s ease;
        }
        .ar-anim-btn:hover {
            background-color: #b45309;
            transform: scale(1.03);
        }
        .ar-close-btn {
            pointer-events: auto;
            background-color: #e11d48;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            transition: all 0.2s ease;
        }
        .ar-close-btn:hover {
            background-color: #be123c;
            transform: scale(1.03);
        }
    </style>
</head>

<body>
    <!-- Fixed Overlay UI Text & Close Button -->
    <div class="ar-overlay">
        <div class="ar-overlay-info">
            <span class="ar-badge">Kamera AR.js</span>
            <span class="ar-text">Arahkan kamera ke Marker Fisik {{ !empty($patternUrl) ? '(Custom Pattern / Hiro)' : '(Preset Hiro)' }}</span>
        </div>
        <div style="pointer-events: auto; display: flex; align-items: center; gap: 10px;">
            <button id="ar-anim-toggle" onclick="toggleArAnimation()" class="ar-anim-btn" type="button">
                ⏹️ Stop Animasi
            </button>
            <button onclick="window.close()" class="ar-close-btn" type="button">
                ✕ Tutup Tab
            </button>
        </div>
    </div>

    <!-- AR Scene (A-Frame 1.6.0 & AR.js) -->
    <a-scene embedded vr-mode-ui="enabled: false" renderer="logarithmicDepthBuffer: true;" arjs="sourceType: webcam;">

        @if(!empty($patternUrl))
            <!-- Custom Pattern Marker -->
            <a-marker type="pattern" url="{{ $patternUrl }}">
                @if(!empty($modelUrl))
                    <a-entity gltf-model="{{ $modelUrl }}" animation-mixer position="0 0 0" rotation="0 0 0" scale="0.3 0.3 0.3"></a-entity>
                @endif
            </a-marker>
        @endif

        <!-- Preset Hiro Marker -->
        <a-marker preset="hiro">
            @if(!empty($modelUrl))
                <a-entity gltf-model="{{ $modelUrl }}" animation-mixer position="0 0 0" rotation="0 0 0" scale="0.3 0.3 0.3"></a-entity>
            @endif
        </a-marker>

        <a-entity camera></a-entity>

    </a-scene>

    <script>
        let isArPlaying = true;
        function toggleArAnimation() {
            isArPlaying = !isArPlaying;
            const animatedEntities = document.querySelectorAll('[animation-mixer]');
            animatedEntities.forEach(el => {
                el.setAttribute('animation-mixer', 'timeScale', isArPlaying ? 1 : 0);
            });
            const btn = document.getElementById('ar-anim-toggle');
            if (btn) {
                btn.innerHTML = isArPlaying ? '⏹️ Stop Animasi' : '▶️ Start Animasi';
                btn.style.backgroundColor = isArPlaying ? '#d97706' : '#16a34a';
            }
        }
    </script>
</body>

</html>
