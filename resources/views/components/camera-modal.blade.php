<div id="sibas-camera-modal" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-slate-900 rounded-3xl max-w-lg w-full p-5 space-y-4 shadow-2xl border border-slate-800 text-white">
        <!-- Header -->
        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-sm">
                    <i class="bi bi-camera-video-fill"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white">Kamera Langsung</h3>
                    <p class="text-[11px] text-slate-400">
                        Mode: <strong id="sibas-camera-mode-label" class="text-purple-400">Kamera Belakang</strong>
                    </p>
                </div>
            </div>
            <button type="button" id="sibas-camera-close" class="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-400 flex items-center justify-center text-xs transition-colors">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Viewport -->
        <div class="relative bg-black rounded-2xl overflow-hidden aspect-video flex items-center justify-center border border-slate-800">
            <div id="sibas-camera-error" class="hidden p-6 text-center space-y-2">
                <i class="bi bi-exclamation-triangle-fill text-amber-400 text-3xl"></i>
                <p id="sibas-camera-error-msg" class="text-xs text-slate-300 font-semibold"></p>
            </div>
            <video id="sibas-camera-video" autoplay playsinline muted class="w-full h-full object-cover"></video>
            <!-- Live Timestamp Preview -->
            <div id="sibas-camera-ts-preview" class="absolute bottom-3 left-3 px-3 py-1.5 rounded-xl bg-slate-950/75 backdrop-blur-xs border border-white/15 pointer-events-none">
                <div id="sibas-camera-ts-text" class="text-[11px] font-mono font-bold text-white leading-tight"></div>
                <div class="text-[9px] font-semibold text-sky-400">SIBAS Cloud • Dokumentasi Resmi Kegiatan</div>
            </div>
            <canvas id="sibas-camera-canvas" class="hidden"></canvas>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between gap-3 pt-2">
            <button type="button" id="sibas-camera-toggle" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
                <i class="bi bi-arrow-repeat text-purple-400 text-sm"></i>
                <span id="sibas-camera-toggle-text">Ganti Kamera (Belakang)</span>
            </button>
            <button type="button" id="sibas-camera-capture" class="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 active:scale-95 text-white rounded-xl text-xs font-black shadow-lg shadow-purple-900/40 transition-all flex items-center gap-2">
                <i class="bi bi-camera-fill text-sm"></i>
                <span>Ambil Foto</span>
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    let stream = null;
    let facingMode = 'environment';
    let tsTimer = null;
    let onCaptureCb = null;

    const modal = document.getElementById('sibas-camera-modal');
    const video = document.getElementById('sibas-camera-video');
    const canvas = document.getElementById('sibas-camera-canvas');
    const errBox = document.getElementById('sibas-camera-error');
    const errMsg = document.getElementById('sibas-camera-error-msg');
    const tsPreview = document.getElementById('sibas-camera-ts-preview');
    const tsTextEl = document.getElementById('sibas-camera-ts-text');
    const modeLabel = document.getElementById('sibas-camera-mode-label');
    const toggleBtn = document.getElementById('sibas-camera-toggle');
    const toggleText = document.getElementById('sibas-camera-toggle-text');
    const captureBtn = document.getElementById('sibas-camera-capture');
    const closeBtn = document.getElementById('sibas-camera-close');

    function formatTimestamp(date) {
        const tgl = date.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
        const jam = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).replace(/\./g, ':');
        return `${tgl} • ${jam} WIB`;
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(t => t.stop());
            stream = null;
        }
        clearInterval(tsTimer);
    }

    async function startCamera(mode) {
        stopCamera();
        errBox.classList.add('hidden');
        video.classList.remove('hidden');
        tsPreview.classList.remove('hidden');
        captureBtn.disabled = false;

        modeLabel.textContent = mode === 'environment' ? 'Kamera Belakang' : 'Kamera Depan';
        toggleText.textContent = 'Ganti Kamera (' + (mode === 'environment' ? 'Belakang' : 'Depan') + ')';
        video.classList.toggle('scale-x-[-1]', mode === 'user');

        tsTextEl.textContent = formatTimestamp(new Date());
        tsTimer = setInterval(() => { tsTextEl.textContent = formatTimestamp(new Date()); }, 1000);

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: mode, width: { ideal: 1280 }, height: { ideal: 720 } },
                audio: false
            });
            video.srcObject = stream;
        } catch (err) {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                video.srcObject = stream;
            } catch (e2) {
                video.classList.add('hidden');
                tsPreview.classList.add('hidden');
                errBox.classList.remove('hidden');
                errMsg.textContent = 'Gagal mengakses kamera. Pastikan izin kamera telah diberikan di browser Anda.';
                captureBtn.disabled = true;
            }
        }
    }

    window.openCameraModal = function (callback) {
        onCaptureCb = callback;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        startCamera(facingMode);
    };

    function closeCameraModal() {
        stopCamera();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    closeBtn.addEventListener('click', closeCameraModal);
    toggleBtn.addEventListener('click', function () {
        facingMode = facingMode === 'environment' ? 'user' : 'environment';
        startCamera(facingMode);
    });

    captureBtn.addEventListener('click', function () {
        if (!video.videoWidth) return;
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        const ctx = canvas.getContext('2d');
        ctx.save();
        if (facingMode === 'user') {
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        ctx.restore();

        // Burn Timestamp Watermark
        const tsText = formatTimestamp(new Date());
        const subText = 'SIBAS Cloud • Dokumentasi Resmi Kegiatan';
        const pad = Math.max(14, Math.round(canvas.width * 0.02));
        const fontMain = Math.max(15, Math.round(canvas.width * 0.024));
        const fontSub = Math.max(11, Math.round(canvas.width * 0.016));
        const boxPadX = Math.round(fontMain * 0.8);
        const boxPadY = Math.round(fontMain * 0.55);

        ctx.font = `700 ${fontMain}px monospace`;
        const w1 = ctx.measureText(tsText).width;
        ctx.font = `600 ${fontSub}px sans-serif`;
        const w2 = ctx.measureText(subText).width;

        const boxW = Math.max(w1, w2) + boxPadX * 2;
        const boxH = fontMain + fontSub + boxPadY * 2 + 6;
        const boxX = pad;
        const boxY = canvas.height - boxH - pad;

        ctx.fillStyle = 'rgba(15, 23, 42, 0.72)';
        ctx.beginPath();
        if (ctx.roundRect) ctx.roundRect(boxX, boxY, boxW, boxH, 10);
        else ctx.rect(boxX, boxY, boxW, boxH);
        ctx.fill();

        ctx.fillStyle = '#ffffff';
        ctx.font = `700 ${fontMain}px monospace`;
        ctx.textBaseline = 'top';
        ctx.fillText(tsText, boxX + boxPadX, boxY + boxPadY);

        ctx.fillStyle = '#38bdf8';
        ctx.font = `600 ${fontSub}px sans-serif`;
        ctx.fillText(subText, boxX + boxPadX, boxY + boxPadY + fontMain + 5);

        canvas.toBlob(function (blob) {
            if (blob && typeof onCaptureCb === 'function') {
                const file = new File([blob], `foto_kegiatan_${Date.now()}.jpg`, { type: 'image/jpeg' });
                const previewUrl = URL.createObjectURL(blob);
                onCaptureCb(file, previewUrl);
            }
            closeCameraModal();
        }, 'image/jpeg', 0.9);
    });
})();
</script>
