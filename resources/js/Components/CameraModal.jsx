import React, { useState, useEffect, useRef } from 'react';

export default function CameraModal({ isOpen, onClose, onCapture }) {
    const videoRef = useRef(null);
    const canvasRef = useRef(null);
    const [stream, setStream] = useState(null);
    const [facingMode, setFacingMode] = useState('environment'); // 'environment' (belakang) or 'user' (depan)
    const [cameraError, setCameraError] = useState('');
    const [now, setNow] = useState(() => new Date());

    // Helper format timestamp Indonesia (contoh: 30 Nov 2026 • 11:37:05 WIB)
    const formatTimestamp = (date) => {
        const tgl = date.toLocaleDateString('id-ID', {
            weekday: 'short',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        });
        const jam = date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
        }).replace(/\./g, ':');
        return `${tgl} • ${jam} WIB`;
    };

    const startCamera = async (mode) => {
        setCameraError('');
        // Stop any existing tracks
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
        }

        try {
            const mediaStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: mode,
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                },
                audio: false,
            });
            setStream(mediaStream);
            if (videoRef.current) {
                videoRef.current.srcObject = mediaStream;
            }
        } catch (err) {
            console.error('Camera access error:', err);
            // Fallback try without specific facingMode if failed
            try {
                const fallbackStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: false,
                });
                setStream(fallbackStream);
                if (videoRef.current) {
                    videoRef.current.srcObject = fallbackStream;
                }
            } catch (fallbackErr) {
                setCameraError('Gagal mengakses kamera. Pastikan izin kamera telah diberikan di browser Anda.');
            }
        }
    };

    useEffect(() => {
        if (isOpen) {
            startCamera(facingMode);
        } else {
            stopCamera();
        }

        return () => {
            stopCamera();
        };
    }, [isOpen, facingMode]);

    useEffect(() => {
        if (!isOpen) return;
        setNow(new Date());
        const timer = setInterval(() => setNow(new Date()), 1000);
        return () => clearInterval(timer);
    }, [isOpen]);

    const stopCamera = () => {
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
            setStream(null);
        }
    };

    const toggleCamera = () => {
        const nextMode = facingMode === 'environment' ? 'user' : 'environment';
        setFacingMode(nextMode);
    };

    const takePhoto = () => {
        if (!videoRef.current || !canvasRef.current) return;

        const video = videoRef.current;
        const canvas = canvasRef.current;
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;

        const ctx = canvas.getContext('2d');
        ctx.save();
        if (facingMode === 'user') {
            // Mirror image horizontally for front camera
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        ctx.restore();

        // ── Burn Timestamp Watermark (tidak ikut ter-mirror pada kamera depan) ──
        const captureTime = new Date();
        const tsText = formatTimestamp(captureTime);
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

        // Latar belakang gelap semi-transparan dengan sudut membulat
        ctx.fillStyle = 'rgba(15, 23, 42, 0.72)';
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(boxX, boxY, boxW, boxH, 10);
        } else {
            ctx.rect(boxX, boxY, boxW, boxH);
        }
        ctx.fill();

        // Teks Timestamp utama
        ctx.fillStyle = '#ffffff';
        ctx.font = `700 ${fontMain}px monospace`;
        ctx.textBaseline = 'top';
        ctx.fillText(tsText, boxX + boxPadX, boxY + boxPadY);

        // Sub-label SIBAS Cloud
        ctx.fillStyle = '#38bdf8';
        ctx.font = `600 ${fontSub}px sans-serif`;
        ctx.fillText(subText, boxX + boxPadX, boxY + boxPadY + fontMain + 5);

        canvas.toBlob((blob) => {
            if (blob) {
                const fileName = `foto_kegiatan_${Date.now()}.jpg`;
                const file = new File([blob], fileName, { type: 'image/jpeg' });
                const previewUrl = URL.createObjectURL(blob);
                onCapture(file, previewUrl);
                stopCamera();
                onClose();
            }
        }, 'image/jpeg', 0.9);
    };

    if (!isOpen) return null;

    return (
        <div className="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div className="bg-slate-900 rounded-3xl max-w-lg w-full p-5 space-y-4 shadow-2xl border border-slate-800 text-white animate-in fade-in zoom-in-95 duration-200">
                {/* Header */}
                <div className="flex items-center justify-between pb-2 border-b border-slate-800">
                    <div className="flex items-center gap-2">
                        <div className="w-8 h-8 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center text-sm">
                            <i className="bi bi-camera-video-fill"></i>
                        </div>
                        <div>
                            <h3 className="text-sm font-black text-white">Kamera Langsung</h3>
                            <p className="text-[11px] text-slate-400">
                                Mode: <strong className="text-purple-400">{facingMode === 'environment' ? 'Kamera Belakang' : 'Kamera Depan'}</strong>
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={() => {
                            stopCamera();
                            onClose();
                        }}
                        className="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-400 flex items-center justify-center text-xs transition-colors"
                    >
                        <i className="bi bi-x-lg"></i>
                    </button>
                </div>

                {/* Viewport */}
                <div className="relative bg-black rounded-2xl overflow-hidden aspect-video flex items-center justify-center border border-slate-800">
                    {cameraError ? (
                        <div className="p-6 text-center space-y-2">
                            <i className="bi bi-exclamation-triangle-fill text-amber-400 text-3xl"></i>
                            <p className="text-xs text-slate-300 font-semibold">{cameraError}</p>
                        </div>
                    ) : (
                        <>
                            <video
                                ref={videoRef}
                                autoPlay
                                playsInline
                                muted
                                className={`w-full h-full object-cover ${facingMode === 'user' ? 'scale-x-[-1]' : ''}`}
                            ></video>
                            {/* Live Timestamp Preview */}
                            <div className="absolute bottom-3 left-3 px-3 py-1.5 rounded-xl bg-slate-950/75 backdrop-blur-xs border border-white/15 pointer-events-none">
                                <div className="text-[11px] font-mono font-bold text-white leading-tight">
                                    {formatTimestamp(now)}
                                </div>
                                <div className="text-[9px] font-semibold text-sky-400">
                                    SIBAS Cloud • Dokumentasi Resmi Kegiatan
                                </div>
                            </div>
                        </>
                    )}
                    <canvas ref={canvasRef} className="hidden"></canvas>
                </div>

                {/* Camera Control Actions */}
                <div className="flex items-center justify-between gap-3 pt-2">
                    <button
                        type="button"
                        onClick={toggleCamera}
                        className="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-xl text-xs font-bold transition-all flex items-center gap-2"
                        title="Beralih Kamera Depan / Belakang"
                    >
                        <i className="bi bi-arrow-repeat text-purple-400 text-sm"></i>
                        <span>Ganti Kamera ({facingMode === 'environment' ? 'Belakang' : 'Depan'})</span>
                    </button>

                    <button
                        type="button"
                        onClick={takePhoto}
                        disabled={!!cameraError}
                        className="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 active:scale-95 text-white rounded-xl text-xs font-black shadow-lg shadow-purple-900/40 transition-all flex items-center gap-2 disabled:opacity-50"
                    >
                        <i className="bi bi-camera-fill text-sm"></i>
                        <span>Ambil Foto</span>
                    </button>
                </div>
            </div>
        </div>
    );
}
