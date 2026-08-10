<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner AR Kamera — LMS 3D</title>

    <!-- A-Frame v1.3.0 & AR.js v3.4.5 CDN -->
    <script src="https://aframe.io/releases/1.3.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js@3.4.5/aframe/build/aframe-ar.js"></script>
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
            <span class="ar-text">Arahkan kamera ke Marker Fisik {{ !empty($patternUrl) ? '(Custom Pattern / Barcode)' : '(Preset Hiro)' }}</span>
        </div>
        <button onclick="window.close()" class="ar-close-btn" type="button">
            ✕ Tutup Tab
        </button>
    </div>

    <!-- AR Scene supporting Pattern, Matrix Barcode, and Hiro -->
    <a-scene embedded vr-mode-ui="enabled: false" renderer="logarithmicDepthBuffer: true; colorManagement: true;" arjs="sourceType: webcam; debugUIEnabled: false; detectionMode: mono_and_matrix; matrixCodeType: 3x3;">
        <!-- Lights -->
        <a-entity light="type: ambient; color: #ffffff; intensity: 1.5;"></a-entity>
        <a-entity light="type: directional; color: #ffffff; intensity: 1.2;" position="-1 2 1"></a-entity>

        @if(!empty($patternUrl))
            <!-- Custom Pattern Marker -->
            <a-marker type="pattern" url="{{ $patternUrl }}">
                <a-box position="0 0.2 0" scale="0.15 0.15 0.15" material="color: red; opacity: 0.7;"></a-box>
                @if(!empty($modelUrl))
                    <a-entity gltf-model="{{ $modelUrl }}" position="0 0 0" rotation="0 0 0" scale="0.1 0.1 0.1"></a-entity>
                @endif
            </a-marker>

            <!-- Barcode Matrix Fallbacks (0, 1, 2, 3, 4, 5) -->
            @foreach([0, 1, 2, 3, 4, 5] as $val)
                <a-marker type="barcode" value="{{ $val }}">
                    <a-box position="0 0.2 0" scale="0.15 0.15 0.15" material="color: red; opacity: 0.7;"></a-box>
                    @if(!empty($modelUrl))
                        <a-entity gltf-model="{{ $modelUrl }}" position="0 0 0" rotation="0 0 0" scale="0.1 0.1 0.1"></a-entity>
                    @endif
                </a-marker>
            @endforeach
        @endif

        <!-- Fallback Hiro Marker -->
        <a-marker preset="hiro">
            <a-box position="0 0.2 0" scale="0.15 0.15 0.15" material="color: red; opacity: 0.7;"></a-box>
            @if(!empty($modelUrl))
                <a-entity gltf-model="{{ $modelUrl }}" position="0 0 0" rotation="0 0 0" scale="0.1 0.1 0.1"></a-entity>
            @endif
        </a-marker>

        <a-entity camera></a-entity>
    </a-scene>
</body>
</html>
