import { useEffect, useRef, useState } from 'react';
import { router } from '@inertiajs/react';

/**
 * PageLoadingOverlay
 * Overlay loading animasi (spinner + progress bar + %) yang muncul di depan halaman
 * saat perpindahan antar halaman via Inertia — tanpa meninggalkan halaman saat ini.
 *
 * Desain mengacu pada: spinner lingkaran + "Loading..." + progress bar biru + persen.
 */
export default function PageLoadingOverlay() {
    const [visible, setVisible]   = useState(false);
    const [progress, setProgress] = useState(0);
    const [exiting, setExiting]   = useState(false); // untuk fade-out

    const intervalRef = useRef(null);
    const timeoutRef  = useRef(null);
    const activeRef   = useRef(false);

    // Bersihkan semua timer
    const clearTimers = () => {
        if (intervalRef.current) clearInterval(intervalRef.current);
        if (timeoutRef.current)  clearTimeout(timeoutRef.current);
    };

    // Mulai simulasi progress (naik lambat sampai ~85%, sisa 15% saat finish)
    const startProgress = () => {
        setProgress(0);
        setExiting(false);
        setVisible(true);

        let current = 0;
        intervalRef.current = setInterval(() => {
            // Makin mendekati 85% makin lambat (easing effect)
            const increment = Math.max(0.5, (85 - current) * 0.08);
            current = Math.min(85, current + increment);
            setProgress(current);

            if (current >= 85) clearInterval(intervalRef.current);
        }, 120);
    };

    // Selesaikan progress ke 100% lalu sembunyikan dengan fade-out
    const finishProgress = () => {
        clearTimers();
        setProgress(100);

        // Tahan sebentar di 100% agar user sempat lihat
        timeoutRef.current = setTimeout(() => {
            setExiting(true);                        // mulai fade-out
            timeoutRef.current = setTimeout(() => {  // setelah animasi selesai, sembunyikan
                setVisible(false);
                setProgress(0);
                setExiting(false);
            }, 350);
        }, 180);
    };

    useEffect(() => {
        // Inertia router event listeners — hanya tampilkan loading saat pindah halaman (GET ke pathname berbeda)
        const removeStart = router.on('start', (event) => {
            const visit = event?.detail?.visit;
            const isPageChange =
                visit &&
                visit.method === 'get' &&
                !visit.prefetch &&
                visit.url.pathname !== window.location.pathname;

            if (!isPageChange) return;

            activeRef.current = true;
            clearTimers();
            startProgress();
        });

        const removeFinish = router.on('finish', () => {
            if (!activeRef.current) return;
            activeRef.current = false;
            finishProgress();
        });

        // Jika navigasi dibatalkan / error, juga sembunyikan overlay
        const removeError = router.on('error', () => {
            if (!activeRef.current) return;
            activeRef.current = false;
            finishProgress();
        });

        return () => {
            removeStart();
            removeFinish();
            removeError();
            clearTimers();
        };
    }, []);

    if (!visible) return null;

    return (
        <div
            className="fixed inset-0 z-[9999] flex items-center justify-center transition-opacity duration-350"
            style={{
                backgroundColor: 'rgba(255, 255, 255, 0.45)',
                backdropFilter: 'blur(8px)',
                WebkitBackdropFilter: 'blur(8px)',
                opacity: exiting ? 0 : 1,
            }}
        >
            <div className="flex flex-col items-center gap-5 select-none p-7 sm:p-8 rounded-3xl bg-white/75 backdrop-blur-md shadow-2xl shadow-sky-950/10 border border-white/80">

                {/* ── Spinner lingkaran ── */}
                <div
                    className="page-loading-spinner"
                    style={{
                        width: '62px',
                        height: '62px',
                        borderRadius: '50%',
                        border: '4px solid #e2e8f0',
                        borderTopColor: '#0077b6',
                        animation: 'sibas-spin 0.75s linear infinite',
                    }}
                />

                {/* ── Teks Loading ── */}
                <div className="text-center space-y-1">
                    <p className="font-black text-slate-800 text-sm tracking-wide">
                        Loading...
                    </p>
                    <p className="text-slate-400 text-xs font-medium">
                        Please wait a moment
                    </p>
                </div>

                {/* ── Progress bar + persentase ── */}
                <div className="w-52 space-y-1.5">
                    <div className="h-1.5 bg-slate-200 rounded-full overflow-hidden">
                        <div
                            className="h-full rounded-full"
                            style={{
                                width: `${progress}%`,
                                backgroundColor: '#0077b6',
                                transition: 'width 0.12s ease-out',
                            }}
                        />
                    </div>
                    <p className="text-center text-xs text-slate-400 font-semibold tabular-nums">
                        {Math.round(progress)}%
                    </p>
                </div>
            </div>

            {/* ── Keyframe animasi spin (inline) ── */}
            <style>{`
                @keyframes sibas-spin {
                    to { transform: rotate(360deg); }
                }
            `}</style>
        </div>
    );
}
