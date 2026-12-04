<div
    id="sibas-page-loading"
    class="fixed inset-0 z-[9999] hidden items-center justify-center transition-opacity duration-300"
    style="background-color: rgba(255, 255, 255, 0.45); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);"
>
    <div class="flex flex-col items-center gap-5 select-none p-7 sm:p-8 rounded-3xl bg-white/80 backdrop-blur-md shadow-2xl shadow-sky-950/10 border border-white/90">
        <!-- Animasi Kartu Keluar-Masuk / Gesek-Gesek -->
        <div class="relative w-28 h-20 flex items-center justify-center">
            <div class="sibas-card sibas-card-3 absolute w-16 h-20 rounded-2xl border border-sky-200 bg-sky-100 shadow-md flex flex-col justify-between p-2">
                <div class="w-4 h-4 rounded-md bg-sky-300/70"></div>
                <div class="space-y-1">
                    <div class="h-1.5 w-10 rounded-full bg-sky-300/70"></div>
                    <div class="h-1.5 w-7 rounded-full bg-sky-200"></div>
                </div>
            </div>
            <div class="sibas-card sibas-card-2 absolute w-16 h-20 rounded-2xl border border-sky-300 bg-gradient-to-br from-sky-400 to-blue-500 shadow-lg flex flex-col justify-between p-2">
                <div class="flex items-center justify-between">
                    <div class="w-4 h-4 rounded-md bg-white/30"></div>
                    <div class="w-2 h-2 rounded-full bg-white/60"></div>
                </div>
                <div class="space-y-1">
                    <div class="h-1.5 w-10 rounded-full bg-white/50"></div>
                    <div class="h-1.5 w-6 rounded-full bg-white/30"></div>
                </div>
            </div>
            <div class="sibas-card sibas-card-1 absolute w-16 h-20 rounded-2xl border border-sky-400/60 bg-gradient-to-br from-[#0077b6] to-[#023e8a] shadow-xl flex flex-col justify-between p-2 text-white">
                <div class="flex items-center justify-between">
                    <div class="w-5 h-5 rounded-lg bg-white/20 flex items-center justify-center text-[10px]">
                        <i class="bi bi-folder-fill"></i>
                    </div>
                    <div class="w-2 h-2 rounded-full bg-emerald-300"></div>
                </div>
                <div class="space-y-1">
                    <div class="h-1.5 w-10 rounded-full bg-white/80"></div>
                    <div class="h-1.5 w-7 rounded-full bg-sky-200/70"></div>
                </div>
            </div>
        </div>

        <div class="text-center space-y-1">
            <p class="font-black text-slate-800 text-sm tracking-wide">Loading...</p>
            <p class="text-slate-400 text-xs font-medium">Menyiapkan halaman...</p>
        </div>

        <div class="w-52 space-y-1.5">
            <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden">
                <div id="sibas-loading-bar" class="h-full rounded-full" style="width: 0%; background-color: #0077b6; transition: width 0.12s ease-out;"></div>
            </div>
            <p id="sibas-loading-pct" class="text-center text-xs text-slate-400 font-semibold tabular-nums">0%</p>
        </div>
    </div>
</div>

<style>
    .sibas-card { will-change: transform, opacity, z-index; }
    .sibas-card-1 { animation: sibas-swipe-cycle 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite; }
    .sibas-card-2 { animation: sibas-swipe-cycle 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite; animation-delay: -0.5s; }
    .sibas-card-3 { animation: sibas-swipe-cycle 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite; animation-delay: -1.0s; }
    @keyframes sibas-swipe-cycle {
        0% { transform: translateX(0px) translateY(0px) rotate(0deg) scale(1); z-index: 30; opacity: 1; }
        28% { transform: translateX(38px) translateY(-6px) rotate(14deg) scale(0.96); z-index: 30; opacity: 0.95; }
        42% { transform: translateX(18px) translateY(3px) rotate(6deg) scale(0.88); z-index: 10; opacity: 0.85; }
        66% { transform: translateX(-14px) translateY(4px) rotate(-8deg) scale(0.88); z-index: 10; opacity: 0.9; }
        85% { transform: translateX(-7px) translateY(2px) rotate(-4deg) scale(0.94); z-index: 20; opacity: 0.95; }
        100% { transform: translateX(0px) translateY(0px) rotate(0deg) scale(1); z-index: 30; opacity: 1; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('sibas-page-loading');
    const bar = document.getElementById('sibas-loading-bar');
    const pct = document.getElementById('sibas-loading-pct');
    let timer = null;
    let delayTimer = null;

    function showPageLoading() {
        if (!overlay) return;
        clearTimeout(delayTimer);
        delayTimer = setTimeout(() => {
            let current = 18;
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            if (bar) bar.style.width = current + '%';
            if (pct) pct.textContent = Math.round(current) + '%';
            clearInterval(timer);
            timer = setInterval(() => {
                current = Math.min(88, current + Math.max(1, (88 - current) * 0.14));
                if (bar) bar.style.width = current + '%';
                if (pct) pct.textContent = Math.round(current) + '%';
            }, 90);
        }, 180);
    }

    // Hanya tampilkan loading saat klik link berpindah halaman ke pathname berbeda
    document.addEventListener('click', function (e) {
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download') || e.ctrlKey || e.metaKey || e.shiftKey) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
        try {
            const targetUrl = new URL(href, window.location.origin);
            if (targetUrl.origin === window.location.origin && targetUrl.pathname !== window.location.pathname) {
                showPageLoading();
            }
        } catch (_) {}
    });

    window.addEventListener('pageshow', function () {
        clearTimeout(delayTimer);
        clearInterval(timer);
        if (overlay) {
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
        }
    });
});
</script>
