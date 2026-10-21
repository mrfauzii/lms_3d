<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Scanner AR Kamera — LMS 3D</title>

    <script src="https://aframe.io/releases/1.6.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/c-frame/aframe-extras@7.5.0/dist/aframe-extras.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/AR-js-org/AR.js/aframe/build/aframe-ar.js"></script>

    <script>
        // Global State Progress
        window.arLoadingState = {
            progress: 0,
            status: 'Mempersiapkan Scanner...',
            markerFound: false,
            modelLoaded: false
        };

        // Auto-Scale A-Frame Component (Normalisasi ukuran model 3D berdasarkan Bounding Box)
        AFRAME.registerComponent('auto-scale', {
            schema: {
                targetSize: { type: 'number', default: 1.0 }
            },
            init: function () {
                const el = this.el;
                const targetSize = this.data.targetSize;

                el.addEventListener('model-loaded', () => {
                    const obj = el.getObject3D('mesh');
                    if (!obj) return;

                    // Reset skala ke 1 1 1 untuk perhitungan bounding box awal
                    el.setAttribute('scale', '1 1 1');
                    obj.updateMatrixWorld(true);

                    // Hitung dimensi bounding box fisik objek 3D
                    const box = new THREE.Box3().setFromObject(obj);
                    const size = new THREE.Vector3();
                    box.getSize(size);

                    const maxDim = Math.max(size.x, size.y, size.z);

                    if (maxDim > 0 && isFinite(maxDim)) {
                        // Skala normalisasi agar objek berukuran ~1 unit (1 meter pada AR)
                        const normalizedScale = targetSize / maxDim;
                        const currentMult = window.currentScaleFactor || 1.0;
                        const finalScale = normalizedScale * currentMult;
                        
                        el.setAttribute('scale', `${finalScale} ${finalScale} ${finalScale}`);
                        
                        // Simpan baseScale untuk fitur gesture zoom
                        el.dataset.baseScale = normalizedScale;

                        // Posisikan alas/bawah objek tepat menempel di permukaan marker (y=0) dan terpusat
                        const center = new THREE.Vector3();
                        box.getCenter(center);
                        const minY = box.min.y;
                        obj.position.set(-center.x, -minY, -center.z);
                    }
                });
            }
        });
    </script>

    <style>
        body {
            margin: 0;
            overflow: hidden;
            background-color: #000;
            user-select: none;
            -webkit-user-select: none;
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
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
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

        /* Zoom & Transform Controls Overlay */
        .ar-zoom-controls {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999999;
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 9999px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.15);
            pointer-events: auto;
            font-family: system-ui, -apple-system, sans-serif;
            max-width: 92vw;
            overflow-x: auto;
        }
        .zoom-btn {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
            white-space: nowrap;
        }
        .zoom-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        .zoom-btn:active {
            transform: scale(0.95);
        }
        .zoom-label {
            min-width: 50px;
            text-align: center;
        }
        .zoom-hint {
            color: #94a3b8;
            font-size: 11px;
            margin-left: 4px;
            display: none;
            white-space: nowrap;
        }
        @media (min-width: 640px) {
            .zoom-hint {
                display: inline;
            }
        }

        /* Target Frame Scanning Reticle */
        .ar-scanner-frame {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 240px;
            height: 240px;
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            z-index: 99990;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.4s ease, visibility 0.4s ease, width 0.3s ease, height 0.3s ease;
        }
        .ar-scanner-corner {
            position: absolute;
            width: 28px;
            height: 28px;
            border-color: #a855f7;
            border-style: solid;
            transition: border-color 0.3s ease;
        }
        .corner-tl { top: -2px; left: -2px; border-width: 4px 0 0 4px; border-top-left-radius: 18px; }
        .corner-tr { top: -2px; right: -2px; border-width: 4px 4px 0 0; border-top-right-radius: 18px; }
        .corner-bl { bottom: -2px; left: -2px; border-width: 0 0 4px 4px; border-bottom-left-radius: 18px; }
        .corner-br { bottom: -2px; right: -2px; border-width: 0 4px 4px 0; border-bottom-right-radius: 18px; }

        .ar-scanner-line {
            position: absolute;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #a855f7, #38bdf8, transparent);
            top: 0;
            animation: scanAnim 2.2s infinite ease-in-out;
        }
        @keyframes scanAnim {
            0% { top: 5%; opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { top: 92%; opacity: 0; }
        }
        .ar-scanner-text {
            background: rgba(15, 23, 42, 0.85);
            color: #f8fafc;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 140px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
        }

        /* Ukuran Bingkai Lebih Besar Untuk Layar Desktop / Tablet */
        @media (min-width: 768px) {
            .ar-scanner-frame {
                width: 350px;
                height: 350px;
                border-radius: 32px;
            }
            .ar-scanner-corner {
                width: 36px;
                height: 36px;
            }
            .corner-tl { border-top-left-radius: 26px; }
            .corner-tr { border-top-right-radius: 26px; }
            .corner-bl { border-bottom-left-radius: 26px; }
            .corner-br { border-bottom-right-radius: 26px; }
            .ar-scanner-text {
                margin-top: 210px;
                font-size: 13px;
                padding: 10px 20px;
            }
        }

        /* Loading Overlay & Percentage Modal */
        .ar-loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 999995;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.4s ease, visibility 0.4s ease;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .ar-loading-card {
            background: rgba(15, 23, 42, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            padding: 28px 32px;
            width: 290px;
            text-align: center;
            color: white;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
        .ar-spinner-ring {
            width: 44px;
            height: 44px;
            border: 4px solid rgba(255, 255, 255, 0.15);
            border-top-color: #a855f7;
            border-right-color: #38bdf8;
            border-radius: 50%;
            animation: spinRing 0.8s linear infinite;
            margin: 0 auto 16px;
        }
        @keyframes spinRing {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .ar-loading-percentage {
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #c084fc, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
        }
        .ar-loading-title {
            font-size: 14px;
            font-weight: 800;
            color: #f1f5f9;
            margin-bottom: 4px;
        }
        .ar-loading-status {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
            margin-bottom: 16px;
        }
        .ar-progress-container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 999px;
            height: 10px;
            width: 100%;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .ar-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #9333ea, #3b82f6, #06b6d4);
            border-radius: 999px;
            transition: width 0.2s ease-out;
        }
    </style>
</head>

<body>
    <!-- Fixed Overlay UI Text & Close Button -->
    <div class="ar-overlay">
        <div class="ar-overlay-info">
            <span class="ar-badge">Kamera AR</span>
            <span class="ar-text">Arahkan kamera ke Marker</span>
        </div>
        <div style="pointer-events: auto; display: flex; align-items: center; gap: 10px;">
            <button id="ar-anim-toggle" onclick="toggleArAnimation()" class="ar-anim-btn" type="button">
                ⏹️ Stop Animasi
            </button>
            <button onclick="window.close()" class="ar-close-btn" type="button">
                ✕ Tutup
            </button>
        </div>
    </div>

    <!-- Scanning Target Frame Reticle -->
    <div class="ar-scanner-frame" id="ar-scanner-reticle">
        <div class="ar-scanner-corner corner-tl"></div>
        <div class="ar-scanner-corner corner-tr"></div>
        <div class="ar-scanner-corner corner-bl"></div>
        <div class="ar-scanner-corner corner-br"></div>
        <div class="ar-scanner-line"></div>
        <div class="ar-scanner-text" id="ar-reticle-text">
            🎯 Arahkan Kamera ke Marker Fisik
        </div>
    </div>

    <!-- Loading Modal Overlay with Percentage -->
    <div class="ar-loading-overlay" id="ar-loading-modal">
        <div class="ar-loading-card">
            <div class="ar-spinner-ring" id="ar-spinner"></div>
            <div class="ar-loading-percentage" id="loading-percentage-text">0%</div>
            <div class="ar-loading-title" id="loading-title-text">Memuat Objek 3D</div>
            <div class="ar-loading-status" id="loading-status-text">Mengunduh aset 3D dari server...</div>
            <div class="ar-progress-container">
                <div class="ar-progress-bar" id="loading-progress-bar"></div>
            </div>
        </div>
    </div>

    <!-- Floating Zoom & Transform Controls -->
    <div class="ar-zoom-controls">
        <button onclick="zoomOut()" class="zoom-btn" title="Perkecil (-)">➖</button>
        <button onclick="resetZoom()" class="zoom-btn zoom-label" id="zoom-level" title="Reset Skala (100%)">100%</button>
        <button onclick="zoomIn()" class="zoom-btn" title="Perbesar (+)">➕</button>
        <button onclick="resetTransform()" class="zoom-btn" title="Reset Rotasi & Posisi">🔄 Reset</button>
        <span class="zoom-hint">💡 1-Jari: Putar | 2-Jari: Zoom & Geser</span>
    </div>

    <!-- AR Scene (A-Frame 1.6.0 & AR.js) -->
    <a-scene embedded vr-mode-ui="enabled: false" renderer="logarithmicDepthBuffer: true;" arjs="sourceType: webcam;">

        <a-assets timeout="30000">
            @if(!empty($modelUrl))
                <a-asset-item id="ar-3d-model" src="{{ $modelUrl }}"></a-asset-item>
            @endif
        </a-assets>

        @if(!empty($patternUrl))
            <!-- Custom Pattern Marker -->
            <a-marker type="pattern" url="{{ $patternUrl }}" id="custom-marker">
                @if(!empty($modelUrl))
                    <a-entity gltf-model="#ar-3d-model" animation-mixer auto-scale="targetSize: 1.0" position="0 0 0" rotation="0 0 0"></a-entity>
                @endif
            </a-marker>
        @endif

        <!-- Preset Hiro Marker -->
        <a-marker preset="hiro" id="hiro-marker">
            @if(!empty($modelUrl))
                <a-entity gltf-model="#ar-3d-model" animation-mixer auto-scale="targetSize: 1.0" position="0 0 0" rotation="0 0 0"></a-entity>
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

        // --- Loading Overlay & Progress Management ---
        const loadingModal = document.getElementById('ar-loading-modal');
        const progressBar = document.getElementById('loading-progress-bar');
        const percentageText = document.getElementById('loading-percentage-text');
        const statusText = document.getElementById('loading-status-text');
        const titleText = document.getElementById('loading-title-text');
        const reticleText = document.getElementById('ar-reticle-text');
        const scannerReticle = document.getElementById('ar-scanner-reticle');
        const corners = document.querySelectorAll('.ar-scanner-corner');

        let reticleHideTimeout = null;

        function hideLoadingModal() {
            if (loadingModal) {
                loadingModal.style.opacity = '0';
                loadingModal.style.visibility = 'hidden';
            }
        }

        function showLoadingModal() {
            if (loadingModal) {
                loadingModal.style.opacity = '1';
                loadingModal.style.visibility = 'visible';
            }
        }

        // --- Real-Time Progress Engine (Byte-level XHR Progress & Smooth Interpolation) ---
        let currentProgress = 5;
        let targetProgress = 5;
        let progressTimer = null;
        let isRealXhrActive = false;

        function updateLoadingProgress(percent, title, status) {
            targetProgress = Math.min(96, Math.max(targetProgress, percent));
            if (title && titleText) titleText.textContent = title;
            if (status && statusText) statusText.textContent = status;
        }

        function startSmoothProgressTimer() {
            if (progressTimer) return;
            progressTimer = setInterval(() => {
                if (currentProgress < targetProgress) {
                    // Smooth lerp towards target
                    const step = Math.max(0.4, (targetProgress - currentProgress) * 0.12);
                    currentProgress = Math.min(targetProgress, currentProgress + step);
                } else if (!isRealXhrActive && currentProgress < 90) {
                    // Crawl progress smoothly if byte size is missing
                    currentProgress += (90 - currentProgress) * 0.015;
                }

                const rounded = Math.round(currentProgress);
                if (progressBar) progressBar.style.width = rounded + '%';
                if (percentageText) percentageText.textContent = rounded + '%';
            }, 50);
        }

        function completeLoadingProgress(title, status) {
            if (progressTimer) {
                clearInterval(progressTimer);
                progressTimer = null;
            }
            currentProgress = 100;
            targetProgress = 100;
            if (progressBar) progressBar.style.width = '100%';
            if (percentageText) percentageText.textContent = '100%';
            if (title && titleText) titleText.textContent = title;
            if (status && statusText) statusText.textContent = status;
            setTimeout(() => {
                hideLoadingModal();
            }, 500);
        }

        // Intercept THREE.FileLoader to capture exact byte-level download progress
        if (typeof THREE !== 'undefined' && THREE.FileLoader) {
            const origFileLoad = THREE.FileLoader.prototype.load;
            THREE.FileLoader.prototype.load = function (url, onLoad, onProgress, onError) {
                showLoadingModal();
                startSmoothProgressTimer();

                const customOnProgress = function (xhr) {
                    if (xhr && xhr.lengthComputable && xhr.total > 0) {
                        isRealXhrActive = true;
                        const loadedMB = (xhr.loaded / (1024 * 1024)).toFixed(1);
                        const totalMB = (xhr.total / (1024 * 1024)).toFixed(1);
                        const percent = Math.round((xhr.loaded / xhr.total) * 92);
                        
                        updateLoadingProgress(
                            percent,
                            'Mengunduh Objek 3D',
                            `Mengunduh aset 3D (${loadedMB} MB / ${totalMB} MB)`
                        );
                    }
                    if (onProgress) onProgress(xhr);
                };
                return origFileLoad.call(this, url, onLoad, customOnProgress, onError);
            };
        }

        THREE.DefaultLoadingManager.onStart = function (url, itemsLoaded, itemsTotal) {
            showLoadingModal();
            startSmoothProgressTimer();
            updateLoadingProgress(10, 'Mengunduh Objek 3D', 'Memulai unduhan file 3D...');
        };

        THREE.DefaultLoadingManager.onProgress = function (url, itemsLoaded, itemsTotal) {
            if (!isRealXhrActive) {
                const percent = Math.round((itemsLoaded / itemsTotal) * 90);
                updateLoadingProgress(percent, 'Mengunduh Objek 3D', `Memuat file (${itemsLoaded}/${itemsTotal})...`);
            }
        };

        THREE.DefaultLoadingManager.onLoad = function () {
            completeLoadingProgress('Objek 3D Siap!', 'Model 3D berhasil dimuat.');
        };

        THREE.DefaultLoadingManager.onError = function (url) {
            completeLoadingProgress('Gagal Memuat File 3D', 'Terjadi kesalahan saat mengunduh file.');
            if (statusText) statusText.style.color = '#f87171';
        };

        // 2. AR Marker Detection Events & Reticle Auto-Hide (Hilang setelah 1 Detik saat Terdeteksi)
        document.addEventListener('DOMContentLoaded', () => {
            const markers = document.querySelectorAll('a-marker');
            markers.forEach(marker => {
                marker.addEventListener('markerFound', () => {
                    if (reticleHideTimeout) clearTimeout(reticleHideTimeout);

                    // Ubah bingkai menjadi hijau & tunjukkan pesan terdeteksi
                    if (reticleText) {
                        reticleText.textContent = '✨ Marker Terdeteksi!';
                        reticleText.style.background = 'rgba(16, 185, 129, 0.95)';
                    }
                    corners.forEach(c => c.style.borderColor = '#10b981');
                    
                    // Pastikan bingkai tampil dulu saat terdeteksi
                    if (scannerReticle) {
                        scannerReticle.style.opacity = '1';
                        scannerReticle.style.visibility = 'visible';
                    }

                    // Hilangkan bingkai secara penuh setelah 1 detik (1000ms) agar fokus ke objek 3D
                    reticleHideTimeout = setTimeout(() => {
                        if (scannerReticle) {
                            scannerReticle.style.opacity = '0';
                            scannerReticle.style.visibility = 'hidden';
                        }
                    }, 1000);
                });

                marker.addEventListener('markerLost', () => {
                    if (reticleHideTimeout) clearTimeout(reticleHideTimeout);

                    // Reset teks reticle & warna sudut
                    if (reticleText) {
                        reticleText.textContent = '🎯 Arahkan Kamera ke Marker Fisik';
                        reticleText.style.background = 'rgba(15, 23, 42, 0.85)';
                    }
                    corners.forEach(c => c.style.borderColor = '#a855f7');

                    // Munculkan kembali bingkai scanner jika marker tidak terdeteksi
                    if (scannerReticle) {
                        scannerReticle.style.opacity = '1';
                        scannerReticle.style.visibility = 'visible';
                    }
                });
            });

            const entities = document.querySelectorAll('[gltf-model]');
            entities.forEach(el => {
                el.addEventListener('model-loaded', () => {
                    completeLoadingProgress('Siap Dilihat!', 'Objek 3D telah dirender di atas marker.');
                });
            });
        });

        // --- Zoom Multiplier & Touch / Mouse Transform Handlers ---
        let currentScaleFactor = 1.0;
        window.currentScaleFactor = 1.0;

        function getTargetEntities() {
            return document.querySelectorAll('[auto-scale]');
        }

        function setScaleMultiplier(multiplier) {
            currentScaleFactor = Math.max(0.1, Math.min(10.0, multiplier));
            window.currentScaleFactor = currentScaleFactor;
            
            const entities = getTargetEntities();
            entities.forEach(el => {
                const baseScale = parseFloat(el.dataset.baseScale) || 0.3;
                const newScale = baseScale * currentScaleFactor;
                el.setAttribute('scale', `${newScale} ${newScale} ${newScale}`);
            });
            
            const zoomLabel = document.getElementById('zoom-level');
            if (zoomLabel) {
                zoomLabel.textContent = `${Math.round(currentScaleFactor * 100)}%`;
            }
        }

        function zoomIn() {
            setScaleMultiplier(currentScaleFactor * 1.25);
        }

        function zoomOut() {
            setScaleMultiplier(currentScaleFactor / 1.25);
        }

        function resetZoom() {
            setScaleMultiplier(1.0);
        }

        function rotateEntities(deltaX, deltaY) {
            const entities = getTargetEntities();
            entities.forEach(el => {
                const rot = el.getAttribute('rotation') || { x: 0, y: 0, z: 0 };
                // Drag Horisontal = Putar Y-axis, Drag Vertikal = Putar X-axis
                const newY = rot.y + deltaX * 0.55;
                const newX = Math.max(-85, Math.min(85, rot.x + deltaY * 0.55));
                el.setAttribute('rotation', `${newX} ${newY} ${rot.z}`);
            });
        }

        function moveEntities(deltaX, deltaY) {
            const entities = getTargetEntities();
            entities.forEach(el => {
                const pos = el.getAttribute('position') || { x: 0, y: 0, z: 0 };
                // Geser posisi X dan Z relatif terhadap arah sentuhan
                const speed = 0.004;
                const newX = pos.x + deltaX * speed;
                const newZ = pos.z + deltaY * speed;
                el.setAttribute('position', `${newX} ${pos.y} ${newZ}`);
            });
        }

        function resetTransform() {
            setScaleMultiplier(1.0);
            const entities = getTargetEntities();
            entities.forEach(el => {
                el.setAttribute('rotation', '0 0 0');
                el.setAttribute('position', '0 0 0');
            });
        }

        // --- Touch Gestures Handler (1-Finger Rotate, 2-Finger Zoom & Pan) ---
        let isDragging = false;
        let touchCount = 0;
        let lastTouchX = 0;
        let lastTouchY = 0;
        let initialPinchDistance = null;
        let initialScaleOnPinch = 1.0;
        let lastPinchCenter = { x: 0, y: 0 };

        window.addEventListener('touchstart', (e) => {
            if (e.target.closest('.ar-overlay') || e.target.closest('.ar-zoom-controls') || e.target.closest('.ar-loading-overlay')) return;

            touchCount = e.touches.length;

            if (touchCount === 1) {
                isDragging = true;
                lastTouchX = e.touches[0].clientX;
                lastTouchY = e.touches[0].clientY;
            } else if (touchCount === 2) {
                isDragging = true;
                const t1 = e.touches[0];
                const t2 = e.touches[1];
                const dx = t1.clientX - t2.clientX;
                const dy = t1.clientY - t2.clientY;
                initialPinchDistance = Math.hypot(dx, dy);
                initialScaleOnPinch = currentScaleFactor;

                lastPinchCenter = {
                    x: (t1.clientX + t2.clientX) / 2,
                    y: (t1.clientY + t2.clientY) / 2
                };
            }
        });

        window.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            if (e.target.closest('.ar-overlay') || e.target.closest('.ar-zoom-controls')) return;

            if (e.touches.length === 1) {
                // 1 Jari: Putar 3D Model
                const currentX = e.touches[0].clientX;
                const currentY = e.touches[0].clientY;
                const deltaX = currentX - lastTouchX;
                const deltaY = currentY - lastTouchY;

                rotateEntities(deltaX, deltaY);

                lastTouchX = currentX;
                lastTouchY = currentY;
            } else if (e.touches.length === 2 && initialPinchDistance) {
                // 2 Jari: Zoom Pinch & Geser Posisi
                const t1 = e.touches[0];
                const t2 = e.touches[1];

                // Pinch Zoom
                const dx = t1.clientX - t2.clientX;
                const dy = t1.clientY - t2.clientY;
                const currentDistance = Math.hypot(dx, dy);
                const factor = currentDistance / initialPinchDistance;
                setScaleMultiplier(initialScaleOnPinch * factor);

                // Geser Posisi (Pan)
                const currentCenter = {
                    x: (t1.clientX + t2.clientX) / 2,
                    y: (t1.clientY + t2.clientY) / 2
                };
                const moveDeltaX = currentCenter.x - lastPinchCenter.x;
                const moveDeltaY = currentCenter.y - lastPinchCenter.y;

                moveEntities(moveDeltaX, moveDeltaY);

                lastPinchCenter = currentCenter;
            }
        });

        window.addEventListener('touchend', (e) => {
            if (e.touches.length === 0) {
                isDragging = false;
                initialPinchDistance = null;
            } else if (e.touches.length === 1) {
                lastTouchX = e.touches[0].clientX;
                lastTouchY = e.touches[0].clientY;
            }
        });

        // --- Mouse Drag Handler (Desktop/Laptop) ---
        let isMouseDown = false;
        let mouseButton = 0; // 0 = Left (Rotate), 2 = Right (Shift)
        let lastMouseX = 0;
        let lastMouseY = 0;

        window.addEventListener('wheel', (e) => {
            if (e.target.closest('.ar-overlay') || e.target.closest('.ar-zoom-controls')) return;
            if (e.deltaY < 0) {
                zoomIn();
            } else {
                zoomOut();
            }
        }, { passive: true });

        window.addEventListener('mousedown', (e) => {
            if (e.target.closest('.ar-overlay') || e.target.closest('.ar-zoom-controls') || e.target.closest('.ar-loading-overlay')) return;
            isMouseDown = true;
            mouseButton = e.button;
            lastMouseX = e.clientX;
            lastMouseY = e.clientY;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isMouseDown) return;
            const deltaX = e.clientX - lastMouseX;
            const deltaY = e.clientY - lastMouseY;

            if (mouseButton === 0 && !e.shiftKey) {
                // Drag Klik Kiri: Putar Objek
                rotateEntities(deltaX, deltaY);
            } else if (mouseButton === 2 || (mouseButton === 0 && e.shiftKey)) {
                // Drag Klik Kanan / Shift + Klik Kiri: Geser Objek
                moveEntities(deltaX, deltaY);
            }

            lastMouseX = e.clientX;
            lastMouseY = e.clientY;
        });

        window.addEventListener('mouseup', () => {
            isMouseDown = false;
        });

        window.addEventListener('contextmenu', (e) => {
            if (!e.target.closest('.ar-overlay') && !e.target.closest('.ar-zoom-controls')) {
                e.preventDefault(); // Mencegah munculnya menu klik kanan agar drag geser mulus
            }
        });
    </script>
</body>

</html>
