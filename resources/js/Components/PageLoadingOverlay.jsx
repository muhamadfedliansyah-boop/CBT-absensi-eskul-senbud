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
            <div className="flex flex-col items-center gap-5 select-none p-7 sm:p-8 rounded-3xl bg-white/80 backdrop-blur-md shadow-2xl shadow-sky-950/10 border border-white/90">

                {/* ── Animasi Kartu Keluar-Masuk / Gesek-Gesek (Card Shuffle Stack) ── */}
                <div className="relative w-28 h-20 flex items-center justify-center">
                    {/* Kartu 3 (Belakang) */}
                    <div
                        className="sibas-card sibas-card-3 absolute w-16 h-20 rounded-2xl border border-sky-200 bg-sky-100 shadow-md flex flex-col justify-between p-2"
                    >
                        <div className="w-4 h-4 rounded-md bg-sky-300/70" />
                        <div className="space-y-1">
                            <div className="h-1.5 w-10 rounded-full bg-sky-300/70" />
                            <div className="h-1.5 w-7 rounded-full bg-sky-200" />
                        </div>
                    </div>

                    {/* Kartu 2 (Tengah) */}
                    <div
                        className="sibas-card sibas-card-2 absolute w-16 h-20 rounded-2xl border border-sky-300 bg-gradient-to-br from-sky-400 to-blue-500 shadow-lg flex flex-col justify-between p-2"
                    >
                        <div className="flex items-center justify-between">
                            <div className="w-4 h-4 rounded-md bg-white/30" />
                            <div className="w-2 h-2 rounded-full bg-white/60" />
                        </div>
                        <div className="space-y-1">
                            <div className="h-1.5 w-10 rounded-full bg-white/50" />
                            <div className="h-1.5 w-6 rounded-full bg-white/30" />
                        </div>
                    </div>

                    {/* Kartu 1 (Depan — aktif digesek keluar-masuk) */}
                    <div
                        className="sibas-card sibas-card-1 absolute w-16 h-20 rounded-2xl border border-sky-400/60 bg-gradient-to-br from-[#0077b6] to-[#023e8a] shadow-xl flex flex-col justify-between p-2 text-white"
                    >
                        <div className="flex items-center justify-between">
                            <div className="w-5 h-5 rounded-lg bg-white/20 flex items-center justify-center text-[10px]">
                                <i className="bi bi-folder-fill"></i>
                            </div>
                            <div className="w-2 h-2 rounded-full bg-emerald-300" />
                        </div>
                        <div className="space-y-1">
                            <div className="h-1.5 w-10 rounded-full bg-white/80" />
                            <div className="h-1.5 w-7 rounded-full bg-sky-200/70" />
                        </div>
                    </div>
                </div>

                {/* ── Teks Loading ── */}
                <div className="text-center space-y-1">
                    <p className="font-black text-slate-800 text-sm tracking-wide">
                        Loading...
                    </p>
                    <p className="text-slate-400 text-xs font-medium">
                        Menyiapkan halaman...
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

            {/* ── Keyframe animasi kartu keluar-masuk / gesek-gesek ── */}
            <style>{`
                .sibas-card {
                    will-change: transform, opacity, z-index;
                }
                .sibas-card-1 {
                    animation: sibas-swipe-cycle 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                }
                .sibas-card-2 {
                    animation: sibas-swipe-cycle 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                    animation-delay: -0.5s;
                }
                .sibas-card-3 {
                    animation: sibas-swipe-cycle 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                    animation-delay: -1.0s;
                }
                @keyframes sibas-swipe-cycle {
                    0% {
                        transform: translateX(0px) translateY(0px) rotate(0deg) scale(1);
                        z-index: 30;
                        opacity: 1;
                    }
                    28% {
                        transform: translateX(38px) translateY(-6px) rotate(14deg) scale(0.96);
                        z-index: 30;
                        opacity: 0.95;
                    }
                    42% {
                        transform: translateX(18px) translateY(3px) rotate(6deg) scale(0.88);
                        z-index: 10;
                        opacity: 0.85;
                    }
                    66% {
                        transform: translateX(-14px) translateY(4px) rotate(-8deg) scale(0.88);
                        z-index: 10;
                        opacity: 0.9;
                    }
                    85% {
                        transform: translateX(-7px) translateY(2px) rotate(-4deg) scale(0.94);
                        z-index: 20;
                        opacity: 0.95;
                    }
                    100% {
                        transform: translateX(0px) translateY(0px) rotate(0deg) scale(1);
                        z-index: 30;
                        opacity: 1;
                    }
                }
            `}</style>
        </div>
    );
}
