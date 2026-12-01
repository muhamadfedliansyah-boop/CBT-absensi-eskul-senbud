@extends('layouts.guest')

@section('title', '403 - Akses Ditolak | SIBAS')

@section('content')
@php
    $roleIcons = [
        'Administrator Kesiswaan' => 'bi-shield-lock-fill',
        'Koordinator Kesiswaan' => 'bi-diagram-3-fill',
        'Instruktur Eskul & Senbud' => 'bi-award-fill',
        'Pembina Ekstrakurikuler' => 'bi-patch-check-fill',
        'Pembimbing Siswa (PS)' => 'bi-person-badge-fill',
        'Pembimbing Siswa' => 'bi-person-badge-fill',
        'Guru / Wali Kelas' => 'bi-mortarboard-fill',
        'Laboran' => 'bi-eyedropper',
    ];
    $userRole = $userRole ?? 'Tidak Diketahui';
    $requiredRoles = $requiredRoles ?? [];
    $attemptedUrl = $attemptedUrl ?? '';
    $dashboardUrl = $dashboardUrl ?? '/dashboard';
    $message = $message ?? null;
@endphp
<div class="min-h-screen bg-[#0e1726] flex flex-col items-center justify-center p-4 relative overflow-hidden font-sans">
    <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-rose-900/20 rounded-full blur-[120px] pointer-events-none -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-sky-900/20 rounded-full blur-[100px] pointer-events-none translate-x-1/3 translate-y-1/3"></div>

    <div class="absolute top-6 left-6 flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-[#0077b6] flex items-center justify-center shadow-lg shadow-sky-900/40">
            <i class="bi bi-shield-check text-white text-base"></i>
        </div>
        <span class="text-white font-extrabold text-sm tracking-wide">SIBAS</span>
        <span class="text-slate-500 text-xs font-medium hidden sm:block">Sistem Absensi Eskul</span>
    </div>

    <div class="relative w-full max-w-lg bg-white/5 border border-white/10 backdrop-blur-xl rounded-3xl p-8 sm:p-10 shadow-2xl">
        <div class="flex justify-center mb-6">
            <div class="relative">
                <div class="w-24 h-24 rounded-3xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center">
                    <i class="bi bi-shield-x text-5xl text-rose-400"></i>
                </div>
                <span class="absolute inset-0 rounded-3xl border-2 border-rose-500/30 animate-ping opacity-30"></span>
            </div>
        </div>

        <div class="text-center mb-2">
            <span class="inline-flex items-center gap-2 px-3 py-1 bg-rose-500/15 border border-rose-500/30 rounded-full text-rose-400 text-[11px] font-black uppercase tracking-widest">
                <span class="w-1.5 h-1.5 bg-rose-400 rounded-full animate-pulse"></span>
                Error 403 — Akses Ditolak
            </span>
        </div>

        <h1 class="text-2xl sm:text-3xl font-black text-white text-center mt-4 leading-tight">
            Anda Tidak Memiliki<br />
            <span class="text-rose-400">Izin Akses</span> ke Halaman Ini
        </h1>

        <p class="text-slate-400 text-center text-xs font-medium mt-3 leading-relaxed">
            Halaman yang Anda coba akses hanya diperuntukkan bagi peran tertentu dalam sistem SIBAS.
            Silakan kembali ke dashboard atau hubungi Administrator.
        </p>

        @if($message)
            <div class="mt-4 mx-auto max-w-sm px-4 py-3 bg-rose-500/10 border border-rose-500/25 rounded-2xl flex items-start gap-2.5">
                <i class="bi bi-info-circle-fill text-rose-400 text-sm shrink-0 mt-0.5"></i>
                <p class="text-xs text-rose-300 font-medium leading-relaxed">{{ $message }}</p>
            </div>
        @endif

        <div class="border-t border-white/10 my-6"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-2">
                <div class="text-[10px] font-black uppercase tracking-widest text-slate-500">Role Anda Saat Ini</div>
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-slate-700 flex items-center justify-center shrink-0">
                        <i class="bi bi-person-circle text-slate-300 text-sm"></i>
                    </div>
                    <div>
                        <div class="font-bold text-white">{{ $userRole }}</div>
                        <div class="text-[10px] text-slate-500">Akun Aktif Anda</div>
                    </div>
                </div>
            </div>

            <div class="bg-white/5 border border-rose-500/20 rounded-2xl p-4 space-y-2">
                <div class="text-[10px] font-black uppercase tracking-widest text-rose-400/70">Akses Dibutuhkan</div>
                <div class="space-y-1.5">
                    @if(count($requiredRoles) > 0)
                        @foreach($requiredRoles as $r)
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-rose-500/15 flex items-center justify-center shrink-0">
                                    <i class="bi {{ $roleIcons[$r] ?? 'bi-lock-fill' }} text-rose-400 text-[11px]"></i>
                                </div>
                                <span class="font-semibold text-slate-300 text-[11px]">{{ $r }}</span>
                            </div>
                        @endforeach
                    @else
                        <div class="text-slate-500 text-[11px]">Tidak ada role yang memenuhi syarat</div>
                    @endif
                </div>
            </div>
        </div>

        @if($attemptedUrl)
            <div class="mt-4 px-4 py-2.5 bg-white/5 border border-white/10 rounded-xl flex items-center gap-2.5">
                <i class="bi bi-link-45deg text-slate-500 text-base shrink-0"></i>
                <div class="overflow-hidden">
                    <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Halaman yang Dicoba</div>
                    <div class="text-xs text-slate-400 font-mono truncate">/{{ $attemptedUrl }}</div>
                </div>
            </div>
        @endif

        <div class="border-t border-white/10 my-6"></div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ $dashboardUrl }}" class="flex-1 flex items-center justify-center gap-2 py-3 px-5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-2xl text-xs font-black transition-all shadow-lg shadow-sky-900/40 hover:-translate-y-0.5 active:scale-95">
                <i class="bi bi-grid-fill"></i>
                Kembali ke Dashboard
            </a>
            <button type="button" onclick="window.history.back()" class="flex-1 flex items-center justify-center gap-2 py-3 px-5 bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 rounded-2xl text-xs font-bold transition-all">
                <i class="bi bi-arrow-left"></i>
                Halaman Sebelumnya
            </button>
        </div>

        <div class="mt-5 flex items-center justify-center gap-2 text-[11px] text-slate-500">
            <div class="relative w-5 h-5 shrink-0">
                <svg class="w-5 h-5 -rotate-90" viewBox="0 0 20 20">
                    <circle cx="10" cy="10" r="8" fill="none" stroke="#334155" stroke-width="2" />
                    <circle id="sibas-403-ring" cx="10" cy="10" r="8" fill="none" stroke="#0077b6" stroke-width="2" stroke-dasharray="50.27 50.27" class="transition-all duration-1000" />
                </svg>
                <span id="sibas-403-num" class="absolute inset-0 flex items-center justify-center text-[8px] font-black text-sky-400">10</span>
            </div>
            <span>Dialihkan otomatis ke dashboard dalam <strong id="sibas-403-sec" class="text-sky-400">10 detik</strong>...</span>
        </div>
    </div>

    <p class="mt-8 text-[11px] text-slate-600 text-center">
        Butuh bantuan? Hubungi <span class="text-sky-500 font-bold cursor-pointer hover:underline">Administrator SIBAS</span>
    </p>
</div>
@endsection

@push('scripts')
<script>
(function () {
    let count = 10;
    const dashUrl = @json($dashboardUrl);
    const numEl = document.getElementById('sibas-403-num');
    const secEl = document.getElementById('sibas-403-sec');
    const ringEl = document.getElementById('sibas-403-ring');
    const iv = setInterval(() => {
        count--;
        if (count <= 0) {
            clearInterval(iv);
            window.location.href = dashUrl;
            return;
        }
        if (numEl) numEl.textContent = count;
        if (secEl) secEl.textContent = count + ' detik';
        if (ringEl) ringEl.setAttribute('stroke-dasharray', ((count / 10) * 50.27) + ' 50.27');
    }, 1000);
})();
</script>
@endpush
