@extends('layouts.guest')

@section('title', 'SIBAS - Portal Presensi Seni Budaya & Ekstrakurikuler')

@section('content')
@php
    $jurnalkuStudents = [
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510778_1787797087.png',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12410134_1759194952.jpg',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510779_1758253087.jpg',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510780_1758507255.jpg',
        'https://jurnalku.smkwikrama.sch.id/storage/jurnalku/photo_profile/student/12410137_1733709362.jpg',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510783_1778118177.jpeg',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12410141_1758073597.jpg',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12510793_1759127357.jpg',
        'https://is3.cloudhost.id/disk4pps-wk/jurnalku/photo_profile/student/12611442_1793927426.jpeg',
    ];
    $primaryAvatars = [
        ['cls' => 'stream-avatar-1', 'float' => 'stream-float-a', 'size' => 'w-14 h-14', 'icon' => 'text-2xl', 'borderL' => 'border shadow-md', 'ringR' => 'p-0.5 bg-gradient-to-tr from-sky-400 to-[#1a73e8] shadow-xl'],
        ['cls' => 'stream-avatar-2', 'float' => 'stream-float-b', 'size' => 'w-11 h-11', 'icon' => 'text-lg',  'borderL' => 'border shadow-md', 'ringR' => 'p-0.5 bg-gradient-to-tr from-blue-400 to-sky-600 shadow-lg'],
        ['cls' => 'stream-avatar-3', 'float' => 'stream-float-a', 'size' => 'w-16 h-16', 'icon' => 'text-3xl', 'borderL' => 'border-2 shadow-lg', 'ringR' => 'p-1 bg-gradient-to-tr from-sky-300 via-[#1a73e8] to-blue-700 shadow-2xl'],
        ['cls' => 'stream-avatar-4', 'float' => 'stream-float-b', 'size' => 'w-12 h-12', 'icon' => 'text-xl',  'borderL' => 'border shadow-md', 'ringR' => 'p-0.5 bg-gradient-to-tr from-sky-400 to-blue-600 shadow-xl'],
        ['cls' => 'stream-avatar-5', 'float' => 'stream-float-a', 'size' => 'w-15 h-15', 'icon' => 'text-2xl', 'borderL' => 'border shadow-md', 'ringR' => 'p-0.5 bg-gradient-to-tr from-blue-500 to-sky-400 shadow-xl'],
        ['cls' => 'stream-avatar-6', 'float' => 'stream-float-b', 'size' => 'w-10 h-10', 'icon' => 'text-base','borderL' => 'border shadow-sm', 'ringR' => 'p-0.5 bg-gradient-to-tr from-sky-400 to-blue-700 shadow-md'],
        ['cls' => 'stream-avatar-7', 'float' => 'stream-float-a', 'size' => 'w-11 h-11', 'icon' => 'text-lg',  'borderL' => 'border shadow-sm', 'ringR' => 'p-0.5 bg-gradient-to-tr from-blue-600 to-sky-400 shadow-md'],
        ['cls' => 'stream-avatar-8', 'float' => 'stream-float-b', 'size' => 'w-13 h-13', 'icon' => 'text-xl',  'borderL' => 'border shadow-md', 'ringR' => 'p-0.5 bg-gradient-to-tr from-sky-300 via-blue-500 to-blue-700 shadow-xl'],
        ['cls' => 'stream-avatar-9', 'float' => 'stream-float-a', 'size' => 'w-12 h-12', 'icon' => 'text-xl',  'borderL' => 'border shadow-md', 'ringR' => 'p-0.5 bg-gradient-to-tr from-sky-400 to-blue-600 shadow-xl'],
    ];
    $secondaryBubbles = [
        ['cls' => 'stream-bubble-1', 'float' => 'stream-float-c', 'size' => 'w-9 h-9', 'icon' => 'text-sm', 'shadowL' => 'shadow-sm', 'ringR' => 'bg-gradient-to-tr from-sky-400 to-[#1a73e8] shadow-md'],
        ['cls' => 'stream-bubble-2', 'float' => 'stream-float-a', 'size' => 'w-8 h-8', 'icon' => 'text-xs', 'shadowL' => 'shadow-xs', 'ringR' => 'bg-gradient-to-tr from-blue-400 to-sky-500 shadow-xs'],
        ['cls' => 'stream-bubble-3', 'float' => 'stream-float-b', 'size' => 'w-9 h-9', 'icon' => 'text-sm', 'shadowL' => 'shadow-sm', 'ringR' => 'bg-gradient-to-tr from-sky-500 to-blue-700 shadow-md'],
        ['cls' => 'stream-bubble-4', 'float' => 'stream-float-c', 'size' => 'w-8 h-8', 'icon' => 'text-xs', 'shadowL' => 'shadow-xs', 'ringR' => 'bg-gradient-to-tr from-blue-500 to-sky-400 shadow-xs'],
        ['cls' => 'stream-bubble-5', 'float' => 'stream-float-a', 'size' => 'w-9 h-9', 'icon' => 'text-sm', 'shadowL' => 'shadow-sm', 'ringR' => 'bg-gradient-to-tr from-sky-400 to-blue-600 shadow-md'],
        ['cls' => 'stream-bubble-6', 'float' => 'stream-float-b', 'size' => 'w-8 h-8', 'icon' => 'text-xs', 'shadowL' => 'shadow-xs', 'ringR' => 'bg-gradient-to-tr from-blue-600 to-sky-500 shadow-xs'],
        ['cls' => 'stream-bubble-7', 'float' => 'stream-float-c', 'size' => 'w-9 h-9', 'icon' => 'text-sm', 'shadowL' => 'shadow-sm', 'ringR' => 'bg-gradient-to-tr from-sky-300 to-blue-600 shadow-md'],
        ['cls' => 'stream-bubble-8', 'float' => 'stream-float-a', 'size' => 'w-8 h-8', 'icon' => 'text-xs', 'shadowL' => 'shadow-xs', 'ringR' => 'bg-gradient-to-tr from-sky-500 to-blue-500 shadow-xs'],
        ['cls' => 'stream-bubble-9', 'float' => 'stream-float-b', 'size' => 'w-8 h-8', 'icon' => 'text-xs', 'shadowL' => 'shadow-xs', 'ringR' => 'bg-gradient-to-tr from-sky-400 to-blue-600 shadow-xs'],
    ];
    $floatingDots = [
        ['cls' => 'stream-dot-1', 'float' => 'stream-float-b', 'size' => 'w-4 h-4',   'left' => 'bg-white/90 border border-slate-200', 'right' => 'bg-sky-400 shadow-[0_0_12px_#38bdf8] ring-2 ring-sky-300/60'],
        ['cls' => 'stream-dot-2', 'float' => 'stream-float-c', 'size' => 'w-3.5 h-3.5','left' => 'bg-slate-200/90',                 'right' => 'bg-cyan-400 shadow-[0_0_10px_#22d3ee] ring-2 ring-cyan-200/50'],
        ['cls' => 'stream-dot-3', 'float' => 'stream-float-a', 'size' => 'w-5 h-5',   'left' => 'bg-white/90 border border-slate-200', 'right' => 'bg-blue-500 shadow-[0_0_14px_#3b82f6] ring-2 ring-blue-300/60'],
        ['cls' => 'stream-dot-4', 'float' => 'stream-float-b', 'size' => 'w-3.5 h-3.5','left' => 'bg-slate-200/90',                 'right' => 'bg-sky-400 shadow-[0_0_10px_#38bdf8] ring-2 ring-sky-200/50'],
        ['cls' => 'stream-dot-5', 'float' => 'stream-float-c', 'size' => 'w-4.5 h-4.5','left' => 'bg-white/90 border border-slate-200', 'right' => 'bg-[#1a73e8] shadow-[0_0_12px_#60a5fa] ring-2 ring-sky-300/60'],
        ['cls' => 'stream-dot-6', 'float' => 'stream-float-a', 'size' => 'w-5 h-5',   'left' => 'bg-white/90 border border-slate-200', 'right' => 'bg-cyan-400 shadow-[0_0_14px_#22d3ee] ring-2 ring-cyan-300/60'],
        ['cls' => 'stream-dot-7', 'float' => 'stream-float-b', 'size' => 'w-3.5 h-3.5','left' => 'bg-slate-200/90',                 'right' => 'bg-sky-400 shadow-[0_0_10px_#38bdf8] ring-2 ring-sky-200/50'],
        ['cls' => 'stream-dot-8', 'float' => 'stream-float-c', 'size' => 'w-4 h-4',   'left' => 'bg-white/90 border border-slate-200', 'right' => 'bg-blue-500 shadow-[0_0_12px_#3b82f6] ring-2 ring-blue-300/60'],
    ];
    $ambientParticles = [
        ['cls' => 'stream-particle-1', 'float' => 'stream-float-a', 'size' => 'w-2.5 h-2.5', 'left' => 'bg-slate-300/80', 'right' => 'bg-sky-400 shadow-[0_0_8px_#38bdf8]'],
        ['cls' => 'stream-particle-2', 'float' => 'stream-float-b', 'size' => 'w-2 h-2',     'left' => 'bg-slate-300/70', 'right' => 'bg-cyan-300 shadow-[0_0_6px_#67e8f9]'],
        ['cls' => 'stream-particle-3', 'float' => 'stream-float-c', 'size' => 'w-2.5 h-2.5', 'left' => 'bg-slate-300/80', 'right' => 'bg-sky-400 shadow-[0_0_8px_#38bdf8]'],
        ['cls' => 'stream-particle-4', 'float' => 'stream-float-a', 'size' => 'w-2 h-2',     'left' => 'bg-slate-300/70', 'right' => 'bg-cyan-300 shadow-[0_0_6px_#67e8f9]'],
        ['cls' => 'stream-particle-5', 'float' => 'stream-float-b', 'size' => 'w-2.5 h-2.5', 'left' => 'bg-slate-300/80', 'right' => 'bg-sky-400 shadow-[0_0_8px_#38bdf8]'],
        ['cls' => 'stream-particle-6', 'float' => 'stream-float-c', 'size' => 'w-2 h-2',     'left' => 'bg-slate-300/70', 'right' => 'bg-cyan-300 shadow-[0_0_6px_#67e8f9]'],
        ['cls' => 'stream-particle-7', 'float' => 'stream-float-a', 'size' => 'w-2.5 h-2.5', 'left' => 'bg-slate-300/80', 'right' => 'bg-sky-400 shadow-[0_0_8px_#38bdf8]'],
        ['cls' => 'stream-particle-8', 'float' => 'stream-float-b', 'size' => 'w-2 h-2',     'left' => 'bg-slate-300/70', 'right' => 'bg-cyan-300 shadow-[0_0_6px_#67e8f9]'],
    ];
    $faqs = [
        ['q' => 'Bagaimana cara siswa mengecek riwayat kehadiran ekstrakurikuler?', 'a' => 'Siswa cukup menekan tombol "Cek Presensi" di navbar atau hero halaman ini, lalu memasukkan NIS atau nama lengkap. Data jumlah hadir, sakit, izin, dan alpa akan langsung ditampilkan tanpa perlu login.'],
        ['q' => 'Apa yang harus dilakukan jika siswa berhalangan hadir atau mendapat tugas sekolah?', 'a' => 'Hubungi Pembimbing Siswa (PS) rayon masing-masing sebelum atau saat kegiatan berlangsung. PS dapat menginputkan status Izin, Sakit, atau Dispensasi resmi secara langsung ke sistem agar tidak tercatat Alpa.'],
        ['q' => 'Bagaimana jika siswa mengikuti lebih dari satu eskul di hari dan jam yang sama?', 'a' => 'Sistem SIBAS memiliki deteksi bentrok jadwal otomatis berdasarkan tanggal dan irisan jam latihan. Admin kesiswaan dan instruktur akan memantau jadwal ganda tersebut agar kehadiran siswa tetap terkoordinasi.'],
        ['q' => 'Siapa yang dapat melakukan login ke dashboard SIBAS?', 'a' => 'Halaman login diperuntukkan bagi Administrator Kesiswaan, Instruktur/Pembina Ekstrakurikuler, dan Pembimbing Siswa (PS). Pembuatan akun dikelola terpusat oleh Admin Kesiswaan untuk menjaga keamanan data.'],
    ];
@endphp

<div class="min-h-screen bg-[#fafbfc] text-slate-800 font-sans antialiased selection:bg-[#0077b6] selection:text-white flex flex-col">

    <!-- 1. SMART NAVBAR -->
    <header id="welcome-header" style="position: fixed; top: 0; left: 50%; transform: translateX(-50%); z-index: 50; width: 100%; max-width: 100%; padding: 0; transition: max-width 0.5s cubic-bezier(0.4,0,0.2,1), padding 0.5s cubic-bezier(0.4,0,0.2,1); pointer-events: none;">
        <div id="welcome-header-inner" style="display: flex; align-items: center; justify-content: space-between; pointer-events: auto; border-radius: 0px; background-color: rgba(255,255,255,1); border: 0px solid transparent; border-bottom: 1px solid rgba(226,232,240,0.6); box-shadow: 0 1px 3px rgba(15,23,42,0.05); padding: 0.875rem 2.5rem; transition: border-radius 0.5s cubic-bezier(0.4,0,0.2,1), background-color 0.5s cubic-bezier(0.4,0,0.2,1), backdrop-filter 0.5s cubic-bezier(0.4,0,0.2,1), box-shadow 0.5s cubic-bezier(0.4,0,0.2,1), border 0.5s cubic-bezier(0.4,0,0.2,1), padding 0.5s cubic-bezier(0.4,0,0.2,1);">
            <a href="/" class="flex items-center gap-2.5 group flex-shrink-0">
                <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-black text-xs shadow-sm">
                    <i class="bi bi-shield-check"></i>
                </div>
                <span class="font-extrabold text-base tracking-tight text-slate-900">sibas<span class="text-sky-500">.</span></span>
            </a>

            <nav id="welcome-nav" class="hidden md:flex items-center gap-0.5 relative">
                <span id="welcome-nav-pill" aria-hidden="true" style="position: absolute; top: 0; bottom: 0; border-radius: 9999px; background-color: #1a73e8; opacity: 0; left: 0; width: 0; transition: left 0.22s cubic-bezier(0.4,0,0.2,1), width 0.22s cubic-bezier(0.4,0,0.2,1), opacity 0.2s ease; pointer-events: none; z-index: 0;"></span>
                <a href="#fitur" data-nav="fitur" class="welcome-nav-item" style="position: relative; z-index: 1; padding: 0.4rem 0.875rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #475569; transition: color 0.2s ease; display: inline-flex; align-items: center; white-space: nowrap;">Fitur</a>
                <a href="#ekstrakurikuler" data-nav="ekstrakurikuler" class="welcome-nav-item" style="position: relative; z-index: 1; padding: 0.4rem 0.875rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #475569; transition: color 0.2s ease; display: inline-flex; align-items: center; white-space: nowrap;">Ekstrakurikuler</a>
                <a href="/kehadiran" data-nav="kehadiran-publik" class="welcome-nav-item" style="position: relative; z-index: 1; padding: 0.4rem 0.875rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #475569; transition: color 0.2s ease; display: inline-flex; align-items: center; white-space: nowrap;">Kehadiran Siswa</a>
                <button type="button" data-nav="cek-presensi" onclick="openNisModal()" class="welcome-nav-item" style="position: relative; z-index: 1; padding: 0.4rem 0.875rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #475569; transition: color 0.2s ease; display: inline-flex; align-items: center; white-space: nowrap; background: transparent; border: none; cursor: pointer;">Cek Presensi</button>
                <a href="#perbandingan" data-nav="perbandingan" class="welcome-nav-item" style="position: relative; z-index: 1; padding: 0.4rem 0.875rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #475569; transition: color 0.2s ease; display: inline-flex; align-items: center; white-space: nowrap;">Keunggulan</a>
                <a href="#faq" data-nav="faq" class="welcome-nav-item" style="position: relative; z-index: 1; padding: 0.4rem 0.875rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; color: #475569; transition: color 0.2s ease; display: inline-flex; align-items: center; white-space: nowrap;">Bantuan</a>
            </nav>

            <div class="flex items-center gap-2.5 flex-shrink-0">
                @auth
                    <a href="/dashboard" class="px-5 py-2 rounded-full bg-[#1a73e8] hover:bg-[#1557b0] text-white font-bold text-xs tracking-wide shadow-md shadow-blue-500/20 transition-all flex items-center gap-1.5">
                        <span>Buka Dashboard</span><i class="bi bi-arrow-right text-[11px]"></i>
                    </a>
                @else
                    <a href="/login" class="px-5 py-2 rounded-full bg-[#1a73e8] hover:bg-[#1557b0] text-white font-bold text-xs tracking-wide shadow-md shadow-blue-500/20 transition-all flex items-center gap-1.5">
                        <span>Login</span><i class="bi bi-arrow-right text-[11px]"></i>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section class="pt-28 pb-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full text-center relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[680px] h-[450px] bg-gradient-to-tr from-sky-200/40 via-blue-100/30 to-indigo-100/20 blur-3xl rounded-full pointer-events-none -z-10"></div>

        <div class="gsap-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-slate-700 text-xs font-bold shadow-xs mb-6">
            <span class="w-2 h-2 rounded-full bg-sky-500 animate-ping"></span>
            <span>Sistem Presensi Siswa &amp; Jurnal Ekstrakurikuler</span>
        </div>

        <h1 class="gsap-headline text-4xl sm:text-6xl lg:text-7xl font-black text-slate-900 tracking-tight leading-[1.08] max-w-4xl mx-auto">
            Wujudkan Siswa Berprestasi Melalui Presensi Terpadu
        </h1>

        <p class="gsap-subtitle mt-5 text-sm sm:text-base text-slate-500 font-medium max-w-xl mx-auto leading-relaxed">
            Platform presensi digital real-time untuk {{ $totalEskuls > 0 ? $totalEskuls : count($eskulsList) }} cabang ekstrakurikuler &amp; seni budaya. Pantau kehadiran, dispensasi rayon, dan rekapitulasi nilai secara transparan.
        </p>

        <div class="gsap-cta mt-8 flex flex-wrap items-center justify-center gap-3">
            <button type="button" onclick="openNisModal()" class="px-7 py-3.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs sm:text-sm tracking-wide shadow-xl shadow-slate-900/15 hover:shadow-2xl transition-all flex items-center gap-2 transform active:scale-98">
                <span>Cek Kehadiran Siswa</span><i class="bi bi-arrow-up-right text-xs"></i>
            </button>
            <a href="/kehadiran" class="px-7 py-3.5 rounded-full bg-[#1a73e8] hover:bg-[#1557b0] text-white font-bold text-xs sm:text-sm tracking-wide shadow-lg shadow-blue-500/20 transition-all flex items-center gap-2">
                <i class="bi bi-table text-xs"></i><span>Tabel Kehadiran Eskul &amp; Senbud</span>
            </a>
            <a href="#ekstrakurikuler" class="px-7 py-3.5 rounded-full bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold text-xs sm:text-sm tracking-wide shadow-xs transition-all">
                Lihat Daftar Eskul
            </a>
        </div>

        <!-- HERO INTERACTIVE GRAPHIC RIBBON -->
        <div class="gsap-hero-ribbon mt-16 relative w-full h-56 sm:h-72 flex items-center justify-center">
            <div class="relative w-full h-full max-w-4xl mx-auto flex items-center justify-center overflow-hidden rounded-[2.5rem] bg-gradient-to-r from-slate-50 via-white to-sky-50/70 border border-slate-200/70 shadow-2xl shadow-sky-900/5">
                <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-64 h-48 bg-sky-200/30 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-1/2 right-1/4 -translate-y-1/2 w-64 h-48 bg-blue-300/30 rounded-full blur-3xl pointer-events-none"></div>

                <div class="gsap-laser-beam absolute left-1/2 top-3 bottom-3 -translate-x-1/2 w-[1.5px] bg-gradient-to-b from-transparent via-white/80 to-transparent backdrop-blur-md z-30 shadow-[0_0_8px_rgba(255,255,255,0.8),0_0_14px_rgba(56,189,248,0.25)]">
                    <div class="absolute top-1/2 -translate-y-1/2 -left-[5px] w-3 h-3 rounded-full bg-white/60 backdrop-blur-md border border-white/80 shadow-[0_0_8px_rgba(255,255,255,0.8),0_0_10px_rgba(56,189,248,0.3)] flex items-center justify-center">
                        <div class="w-1.5 h-1.5 rounded-full bg-sky-400/80 animate-ping"></div>
                    </div>
                </div>

                <!-- LAYER 1: KIRI (Profil Kosong & Titik) -->
                <div class="absolute inset-0 overflow-hidden pointer-events-none z-10" style="clip-path: inset(0 50% 0 0);">
                    @foreach($primaryAvatars as $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} {{ $item['size'] }} rounded-full bg-white/90 {{ $item['borderL'] }} border-slate-200/90 flex items-center justify-center text-slate-300">
                                <i class="bi bi-person-fill {{ $item['icon'] }}"></i>
                            </div>
                        </div>
                    @endforeach
                    @foreach($secondaryBubbles as $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} {{ $item['size'] }} rounded-full bg-white/90 border border-slate-200 {{ $item['shadowL'] }} flex items-center justify-center text-slate-300">
                                <i class="bi bi-person-fill {{ $item['icon'] }}"></i>
                            </div>
                        </div>
                    @endforeach
                    @foreach($floatingDots as $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} {{ $item['size'] }} rounded-full {{ $item['left'] }} shadow-xs"></div>
                        </div>
                    @endforeach
                    @foreach($ambientParticles as $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} {{ $item['size'] }} rounded-full {{ $item['left'] }}"></div>
                        </div>
                    @endforeach
                </div>

                <!-- LAYER 2: KANAN (Foto Profil Siswa Live & Titik Bercahaya) -->
                <div class="absolute inset-0 overflow-hidden pointer-events-none z-20" style="clip-path: inset(0 0 0 50%);">
                    @foreach($primaryAvatars as $idx => $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} relative {{ $item['size'] }} rounded-full {{ $item['ringR'] }}">
                                <img src="{{ $jurnalkuStudents[$idx % count($jurnalkuStudents)] }}" alt="Siswa {{ $idx + 1 }}" class="w-full h-full object-cover rounded-full" />
                            </div>
                        </div>
                    @endforeach
                    @foreach($secondaryBubbles as $idx => $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} relative {{ $item['size'] }} rounded-full p-0.5 {{ $item['ringR'] }}">
                                <img src="{{ $jurnalkuStudents[$idx % count($jurnalkuStudents)] }}" alt="Siswa {{ $idx + 1 }}" class="w-full h-full object-cover rounded-full" />
                            </div>
                        </div>
                    @endforeach
                    @foreach($floatingDots as $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} {{ $item['size'] }} rounded-full {{ $item['right'] }}"></div>
                        </div>
                    @endforeach
                    @foreach($ambientParticles as $item)
                        <div class="{{ $item['cls'] }} absolute -translate-x-1/2 -translate-y-1/2">
                            <div class="{{ $item['float'] }} {{ $item['size'] }} rounded-full {{ $item['right'] }}"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 3. THREE COLUMN BENTO -->
    <section id="fitur" class="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
        <div class="text-center space-y-3 mb-14">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-[#0077b6] text-xs font-bold border border-sky-200"><span>FITUR UTAMA</span></div>
            <h2 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">
                Transformasikan Sekolah Menjadi <br class="hidden sm:inline" /><span class="text-sky-600">Pusat Presensi Digital Modern</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 font-medium max-w-md mx-auto">Segala kebutuhan untuk mencatat, merekap, dan mengaudit kehadiran siswa dalam satu pintu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-6">
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-slate-900">Aktivitas Presensi Real-Time</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Rekam presensi per pertemuan langsung di lokasi tanpa kertas formulir yang rentan hilang.</p>
                </div>
                <div class="space-y-2.5 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                    @foreach([['Ahmad Rizky Pratama','Pramuka • Hadir','10 mnt lalu','bi-check2','text-slate-400'],['Siti Nurhaliza','Tari Nusantara • Hadir','12 mnt lalu','bi-check2','text-slate-400'],['Budi Santoso','Dispensasi Rayon','15 mnt lalu','bi-file-earmark-medical','text-sky-600']] as $feed)
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-white border border-slate-200/60 shadow-2xs">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-sky-100 text-[#1a73e8] flex items-center justify-center text-xs font-black"><i class="bi {{ $feed[3] }}"></i></div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800">{{ $feed[0] }}</div>
                                    <div class="text-[10px] {{ $feed[4] }}">{{ $feed[1] }}</div>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400">{{ $feed[2] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-6">
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-slate-900">Lembar Presensi Siswa Cepat</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Cek kehadiran mandiri tanpa login hanya dengan memasukkan NIS siswa sekolah.</p>
                </div>
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-5 rounded-2xl shadow-md space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-md bg-white/20 flex items-center justify-center text-xs font-bold">SB</div>
                            <span class="text-xs font-bold tracking-tight">KARTU SISWA DIGITAL</span>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-bold">AKTIF</span>
                    </div>
                    <div class="space-y-1">
                        <div class="text-sm font-black tracking-wide">Muhammad Fathir</div>
                        <div class="text-[11px] text-slate-300 font-medium">NIS: 12108765 • Rayon: Cicurug 1</div>
                    </div>
                    <button type="button" onclick="openNisModal()" class="w-full py-2 bg-white text-slate-900 hover:bg-sky-50 rounded-xl text-xs font-black tracking-wide transition-all shadow-xs">
                        Cari NIS Sekarang →
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between space-y-6">
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-slate-900">Tren Kehadiran 9 Minggu</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Kurva analitik otomatis per pertemuan M1 hingga evaluasi akhir pekan M9.</p>
                </div>
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-3">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-800">
                        <span>Rata-rata: {{ $globalAvg }}%</span>
                        <span class="text-emerald-600 text-[10px] font-extrabold">+4.2% meningkat</span>
                    </div>
                    <div class="h-24 flex items-end justify-between gap-1 pt-2">
                        @foreach($weeklyTrend as $item)
                            <div class="flex-1 flex flex-col items-center gap-1">
                                <div style="height: {{ !empty($item['pending']) ? '10%' : ($item['pct'] ?? 0).'%' }}" class="w-full rounded-t-sm transition-all {{ !empty($item['pending']) ? 'bg-slate-200' : 'bg-gradient-to-t from-sky-600 to-sky-400' }}"></div>
                                <span class="text-[9px] font-bold text-slate-400">{{ $item['week'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. BENTO GRID 6 CARDS -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
        <div class="text-center space-y-3 mb-14">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200"><span>MANFAAT</span></div>
            <h2 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight">Dirancang untuk Mendukung <span class="text-sky-600">Kemajuan Sekolah</span></h2>
            <p class="text-xs sm:text-sm text-slate-500 font-medium max-w-md mx-auto">Dibangun dengan arsitektur modern untuk memastikan setiap siswa terdata dan tidak ada kegiatan bentrok.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                <div class="space-y-1.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Rekam Jejak Terverifikasi</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Kehadiran siswa diverifikasi langsung oleh instruktur cabang dan pembimbing siswa rayon.</p>
                </div>
                <div class="p-4 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-between">
                    <div class="text-2xl font-black text-slate-900">{{ $totalStudents }}</div>
                    <span class="text-xs font-bold text-sky-700 bg-white px-2.5 py-1 rounded-full shadow-2xs">Siswa Aktif</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                <div class="space-y-1.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Frekuensi Kegiatan Mingguan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Pantau sebaran jadwal eskul Senin hingga Sabtu secara merata.</p>
                </div>
                <div class="flex items-center justify-center gap-1.5 h-14 bg-slate-50 rounded-2xl p-3 border border-slate-100">
                    @foreach([30, 60, 45, 90, 75, 40, 85, 95, 60, 80, 45, 70, 90, 50] as $h)
                        <div style="height: {{ $h }}%" class="w-1.5 bg-[#1a73e8] rounded-full transition-all"></div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                <div class="space-y-1.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Dispensasi &amp; Izin Resmi</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Pembimbing siswa dapat mengajukan surat izin dan dispensasi lomba dengan cepat.</p>
                </div>
                <div class="p-3.5 bg-sky-50 border border-sky-100 rounded-2xl flex items-center justify-between">
                    <span class="text-xs font-bold text-sky-900">Status Dispensasi</span>
                    <span class="text-xs font-black text-sky-700 bg-white px-2.5 py-1 rounded-full shadow-2xs">Terhubung PS</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                <div class="space-y-1.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Anti-Bentrok Jadwal</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Sistem secara otomatis mendeteksi siswa yang terdaftar di 2 eskul dengan jadwal bersamaan.</p>
                </div>
                <div class="p-3 bg-sky-50 border border-sky-100 rounded-2xl flex items-center gap-2.5">
                    <i class="bi bi-shield-check text-[#1a73e8] text-lg"></i>
                    <span class="text-xs font-bold text-sky-900">Deteksi Otomatis Aktif</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-6">
                <div class="space-y-1.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Galeri &amp; Dokumentasi Foto</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Setiap sesi pertemuan dilengkapi foto kegiatan langsung dari lapangan.</p>
                </div>
                <div class="p-3 bg-sky-50 border border-sky-100 rounded-2xl flex items-center gap-2.5">
                    <i class="bi bi-camera-fill text-sky-600 text-lg"></i>
                    <span class="text-xs font-bold text-sky-900">Foto Terverifikasi Lapangan</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-sky-500 to-[#0077b6] text-white rounded-3xl p-6 shadow-lg shadow-sky-900/15 flex flex-col justify-between space-y-6">
                <div class="space-y-1.5">
                    <h3 class="text-sm font-black text-white">Cek Kehadiran Personal Anda</h3>
                    <p class="text-xs text-sky-100 leading-relaxed">Masukkan NIS Anda untuk melihat riwayat kehadiran mingguan secara mandiri.</p>
                </div>
                <button type="button" onclick="openNisModal()" class="w-full py-2.5 bg-white text-slate-900 hover:bg-sky-50 rounded-full text-xs font-black tracking-wide shadow-md transition-all">
                    Buka Lembar Siswa →
                </button>
            </div>
        </div>
    </section>

    <!-- 5. COMPARISON TABLE -->
    <section id="perbandingan" class="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row items-start justify-between gap-10">
            <div class="lg:w-[40%] space-y-4">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold"><span>PERBANDINGAN</span></div>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">Mengapa SIBAS Jauh Lebih Unggul Dibanding Manual?</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">Tinggalkan lembaran absensi kertas yang mudah rusak dan spreadsheet yang lambat. Beralih ke platform terpadu sekolah modern.</p>
                <div class="pt-2">
                    <button type="button" onclick="openNisModal()" class="px-6 py-3 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs tracking-wide shadow-md transition-all">
                        Cek Presensi Siswa Sekarang
                    </button>
                </div>
            </div>
            <div class="lg:w-[55%] w-full overflow-hidden rounded-2xl border border-slate-200">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/80 text-slate-500 font-bold">
                            <th class="py-3 px-4">Fitur &amp; Kemampuan</th>
                            <th class="py-3 px-4 text-center">Kertas / Manual</th>
                            <th class="py-3 px-4 text-center bg-sky-50 text-[#0077b6] font-black">SIBAS Cloud</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach(['Perekaman Absensi Real-Time','Cek Presensi Mandiri Siswa (NIS)','Peringatan Bentrok Jadwal Siswa','Dispensasi Terhubung Pembimbing (PS)','Export Rekap Excel & PDF Otomatis'] as $feat)
                            <tr>
                                <td class="py-3 px-4 font-bold">{{ $feat }}</td>
                                <td class="py-3 px-4 text-center text-slate-400"><i class="bi bi-x-circle text-slate-300 text-sm"></i></td>
                                <td class="py-3 px-4 text-center bg-sky-50/50 text-[#1a73e8] font-bold inline-flex items-center justify-center gap-1.5 w-full">
                                    <i class="bi bi-check-circle-fill text-[#1a73e8]"></i><span>Tersedia</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 6. INTERACTIVE DATATABLE & SCHEDULE MATRIX -->
    <section id="ekstrakurikuler" class="py-16 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Eksplorasi Cabang Ekstrakurikuler</h2>
                <p class="text-xs text-slate-500 mt-1">Pilih cabang kegiatan untuk melihat jadwal sesi, ruangan, dan instruktur pembina.</p>
            </div>
            <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-full border border-slate-200/80 self-start sm:self-auto">
                <button type="button" id="tab-btn-jadwal" class="px-4 py-1.5 rounded-full text-xs font-bold transition-all bg-slate-900 text-white shadow-xs">Tabel Jadwal</button>
                <button type="button" id="tab-btn-rekap" class="px-4 py-1.5 rounded-full text-xs font-bold transition-all text-slate-600 hover:text-slate-900">Tren Kehadiran</button>
            </div>
        </div>

        <!-- TAB 1: JADWAL DATATABLE -->
        <div id="tab-panel-jadwal" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap gap-1.5 w-full md:w-auto" id="eskul-cat-filters">
                    @foreach(['Semua', 'Pramuka', 'Seni Budaya', 'Olahraga', 'Sains & IT', 'Bahasa'] as $cat)
                        <button type="button" data-cat="{{ $cat }}" class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ $cat === 'Semua' ? 'bg-[#0077b6] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
                <div class="relative w-full md:w-72">
                    <span class="absolute left-3.5 top-2.5 text-slate-400 text-xs"><i class="bi bi-search"></i></span>
                    <input type="text" id="eskul-search-input" placeholder="Cari eskul, instruktur, hari..." class="w-full bg-slate-50 border border-slate-200 rounded-full py-2 pl-9 pr-4 text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#0077b6]" />
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-black uppercase tracking-wider text-slate-400">
                            <th data-sort="name" class="sort-th pb-3 px-3 cursor-pointer hover:text-slate-700">Cabang Eskul</th>
                            <th data-sort="category" class="sort-th pb-3 px-3 cursor-pointer hover:text-slate-700">Kategori</th>
                            <th data-sort="instruktur" class="sort-th pb-3 px-3 cursor-pointer hover:text-slate-700">Instruktur</th>
                            <th class="pb-3 px-3">Hari &amp; Waktu</th>
                            <th class="pb-3 px-3">Lokasi</th>
                            <th class="pb-3 px-3 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody id="eskul-table-body" class="divide-y divide-slate-100 font-medium text-slate-700"></tbody>
                </table>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs text-slate-500">
                <div id="eskul-pagination-info"></div>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="eskul-prev-btn" class="px-3 py-1 rounded-lg border border-slate-200 disabled:opacity-40">Sebelumnya</button>
                    <span id="eskul-page-indicator" class="px-2 font-bold">1 / 1</span>
                    <button type="button" id="eskul-next-btn" class="px-3 py-1 rounded-lg border border-slate-200 disabled:opacity-40">Selanjutnya</button>
                </div>
            </div>
        </div>

        <!-- TAB 2: TREN KEHADIRAN -->
        <div id="tab-panel-rekap" class="hidden bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-black text-slate-900">Tren Kehadiran Global (9 Minggu)</h3>
                    <p class="text-xs text-slate-500 mt-1">Persentase rata-rata kehadiran siswa per pertemuan minggu 1 hingga minggu 9.</p>
                </div>
                <div class="text-right">
                    <span class="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-bold">
                        {{ $globalAvg > 0 ? "Rata-rata: {$globalAvg}%" : 'Belum ada data' }}
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-3 sm:grid-cols-9 gap-3">
                @foreach($weeklyTrend as $item)
                    <div class="rounded-2xl p-3 border flex flex-col items-center justify-between h-44 transition-colors {{ !empty($item['pending']) ? 'bg-slate-100 border-slate-200/60 opacity-60' : 'bg-slate-50 border-slate-200/80 hover:bg-sky-50/50' }}">
                        <div class="text-xs font-black {{ !empty($item['pending']) ? 'text-slate-400' : 'text-sky-700' }}">
                            {{ !empty($item['pending']) ? '—' : ($item['pct'] ?? 0).'%' }}
                        </div>
                        <div class="w-full flex-1 flex items-end justify-center py-2">
                            <div style="height: {{ !empty($item['pending']) ? '8%' : ($item['pct'] ?? 0).'%' }}" class="w-5 rounded-t-lg transition-all duration-500 shadow-xs {{ !empty($item['pending']) ? 'bg-slate-300' : 'bg-gradient-to-t from-sky-600 to-sky-400' }}"></div>
                        </div>
                        <div class="text-center">
                            <div class="text-xs font-extrabold text-slate-800">{{ $item['week'] ?? '' }}</div>
                            <div class="text-[10px] text-slate-400 truncate max-w-[60px]">{{ !empty($item['pending']) ? 'Belum ada' : ($item['title'] ?? '') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. MODAL: CEK PRESENSI SISWA (NIS) -->
    <div id="nis-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-[#0077b6] flex items-center justify-center font-bold text-lg"><i class="bi bi-person-check-fill"></i></div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Cek Presensi Siswa</h3>
                        <p class="text-xs text-slate-500">Transparansi Kehadiran Ekstrakurikuler SIBAS</p>
                    </div>
                </div>
                <button type="button" onclick="closeNisModal()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"><i class="bi bi-x-lg"></i></button>
            </div>
            <form id="nis-search-form" class="flex gap-2">
                <input type="text" id="nis-input" placeholder="Ketik NIS atau Nama Siswa..." class="flex-1 px-4 py-2.5 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#0077b6]" />
                <button type="submit" id="nis-submit-btn" class="px-5 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-xs disabled:opacity-50">Cari</button>
            </form>
            <div id="nis-error" class="hidden p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs font-semibold text-rose-700 flex items-center gap-2"></div>
            <div id="nis-result" class="hidden bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-4"></div>
        </div>
    </div>

    <!-- 8. MODAL: DETAIL ESKUL -->
    <div id="eskul-detail-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-[#0077b6] flex items-center justify-center font-bold text-lg"><i class="bi bi-info-circle-fill"></i></div>
                    <div>
                        <h3 id="detail-eskul-name" class="text-lg font-black text-slate-900"></h3>
                        <p id="detail-eskul-cat" class="text-xs text-slate-500"></p>
                    </div>
                </div>
                <button type="button" onclick="closeEskulDetail()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="space-y-3 text-xs text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                <div class="flex justify-between"><span class="font-semibold text-slate-500">Instruktur:</span><span id="detail-eskul-inst" class="font-bold text-slate-800"></span></div>
                <div class="flex justify-between"><span class="font-semibold text-slate-500">Hari &amp; Waktu:</span><span id="detail-eskul-time" class="font-bold text-slate-800"></span></div>
                <div class="flex justify-between"><span class="font-semibold text-slate-500">Lokasi / Ruangan:</span><span id="detail-eskul-loc" class="font-bold text-slate-800"></span></div>
                <div class="flex justify-between"><span class="font-semibold text-slate-500">Total Anggota:</span><span id="detail-eskul-members" class="font-bold text-slate-800"></span></div>
            </div>
            <button type="button" onclick="closeEskulDetail()" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all">Tutup</button>
        </div>
    </div>

    <!-- 8.5 FAQ SECTION -->
    <section id="faq" class="py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto w-full">
        <div class="text-center space-y-3 mb-12">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-[#0077b6] text-xs font-bold border border-sky-200">
                <i class="bi bi-question-circle-fill"></i><span>BANTUAN &amp; FAQ</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-xs sm:text-sm text-slate-500 font-medium max-w-md mx-auto">Panduan singkat seputar cek presensi mandiri, dispensasi rayon, dan akses sistem SIBAS.</p>
        </div>

        <div class="space-y-3" id="faq-accordion">
            @foreach($faqs as $idx => $faq)
                <div class="faq-item rounded-2xl border transition-all duration-200 {{ $idx === 0 ? 'bg-white border-sky-200 shadow-sm' : 'bg-white/70 border-slate-200/80 hover:border-sky-200' }}" data-open="{{ $idx === 0 ? '1' : '0' }}">
                    <button type="button" class="faq-toggle w-full px-6 py-4 flex items-center justify-between gap-4 text-left">
                        <span class="faq-q text-xs sm:text-sm font-bold {{ $idx === 0 ? 'text-[#1a73e8]' : 'text-slate-800' }}">{{ $faq['q'] }}</span>
                        <span class="faq-chev w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all {{ $idx === 0 ? 'bg-[#1a73e8]/10 text-[#1a73e8] rotate-180' : 'bg-slate-100 text-slate-500' }}">
                            <i class="bi bi-chevron-down text-xs"></i>
                        </span>
                    </button>
                    <div class="faq-body px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3 {{ $idx === 0 ? '' : 'hidden' }}">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 9. FOOTER -->
    <footer class="mt-auto border-t border-slate-200 bg-white py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs font-medium text-slate-500">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-slate-900 text-white font-black text-xs flex items-center justify-center">SB</div>
                <span class="font-black text-slate-900">SIBAS Cloud</span>
                <span>• Sistem Informasi &amp; Presensi Seni Budaya / Eskul</span>
            </div>
            <div>© {{ date('Y') }} SIBAS • Dioptimalkan dengan GSAP Motion &amp; Laravel Blade</div>
        </div>
    </footer>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Smart Morph Navbar
    const header = document.getElementById('welcome-header');
    const inner = document.getElementById('welcome-header-inner');
    function updateScrollNav() {
        const sc = window.scrollY > 60;
        header.style.maxWidth = sc ? '72rem' : '100%';
        header.style.paddingTop = sc ? '0.75rem' : '0';
        header.style.paddingLeft = sc ? '1rem' : '0';
        header.style.paddingRight = sc ? '1rem' : '0';
        inner.style.borderRadius = sc ? '9999px' : '0px';
        inner.style.backgroundColor = sc ? 'rgba(255,255,255,0.88)' : 'rgba(255,255,255,1)';
        inner.style.backdropFilter = sc ? 'blur(14px)' : 'none';
        inner.style.border = sc ? '1px solid rgba(203,213,225,0.7)' : '0px solid transparent';
        inner.style.borderBottom = sc ? '1px solid rgba(203,213,225,0.7)' : '1px solid rgba(226,232,240,0.6)';
        inner.style.boxShadow = sc ? '0 4px 24px rgba(15,23,42,0.08), 0 1px 4px rgba(15,23,42,0.04)' : '0 1px 3px rgba(15,23,42,0.05)';
        inner.style.padding = sc ? '0.5rem 1.25rem' : '0.875rem 2.5rem';
    }
    window.addEventListener('scroll', updateScrollNav, { passive: true });

    // Sliding pill nav
    const navEl = document.getElementById('welcome-nav');
    const pillEl = document.getElementById('welcome-nav-pill');
    const navItems = document.querySelectorAll('.welcome-nav-item');
    let activeSec = '';
    function movePillTo(el) {
        if (!el || !navEl || !pillEl) { if (pillEl) pillEl.style.opacity = '0'; return; }
        const nr = navEl.getBoundingClientRect();
        const ir = el.getBoundingClientRect();
        pillEl.style.left = (ir.left - nr.left) + 'px';
        pillEl.style.width = ir.width + 'px';
        pillEl.style.opacity = '0.1';
        navItems.forEach(i => i.style.color = i === el ? '#1a73e8' : '#475569');
    }
    navItems.forEach(item => item.addEventListener('mouseenter', () => movePillTo(item)));
    navEl?.addEventListener('mouseleave', () => {
        const activeEl = activeSec ? navEl.querySelector(`[data-nav="${activeSec}"]`) : null;
        if (activeEl) movePillTo(activeEl);
        else { pillEl.style.opacity = '0'; navItems.forEach(i => i.style.color = '#475569'); }
    });
    ['fitur','ekstrakurikuler','perbandingan','faq'].forEach(id => {
        const sec = document.getElementById(id);
        if (!sec) return;
        new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                activeSec = id;
                const el = navEl?.querySelector(`[data-nav="${id}"]`);
                if (el) movePillTo(el);
            }
        }, { threshold: 0.25 }).observe(sec);
    });

    // 2. GSAP Hero Animations
    if (window.gsap) {
        const gsap = window.gsap;
        gsap.from('.gsap-badge', { y: -15, opacity: 0, duration: 0.7, ease: 'power3.out' });
        gsap.from('.gsap-headline', { y: 30, opacity: 0, duration: 0.9, delay: 0.15, ease: 'power3.out' });
        gsap.from('.gsap-subtitle', { y: 20, opacity: 0, duration: 0.8, delay: 0.3, ease: 'power3.out' });
        gsap.from('.gsap-cta', { y: 20, opacity: 0, duration: 0.8, delay: 0.45, ease: 'power3.out' });
        gsap.from('.gsap-hero-ribbon', { scale: 0.94, opacity: 0, duration: 1.1, delay: 0.5, ease: 'power2.out' });
        gsap.to('.gsap-laser-beam', { boxShadow: '0 0 10px rgba(255,255,255,0.85), 0 0 16px rgba(56,189,248,0.25)', duration: 2.2, repeat: -1, yoyo: true, ease: 'sine.inOut' });

        const streamConfigs = [
            { cls: '.stream-avatar-1', duration: 15, startY: '20%', midY: '34%', endY: '20%', startScale: 1.15, midScale: 0.70, progress: 0.02 },
            { cls: '.stream-avatar-2', duration: 13, startY: '36%', midY: '42%', endY: '36%', startScale: 1.08, midScale: 0.68, progress: 0.13 },
            { cls: '.stream-avatar-3', duration: 16, startY: '50%', midY: '50%', endY: '50%', startScale: 1.25, midScale: 0.74, progress: 0.24 },
            { cls: '.stream-avatar-4', duration: 14, startY: '66%', midY: '58%', endY: '66%', startScale: 1.10, midScale: 0.70, progress: 0.35 },
            { cls: '.stream-avatar-5', duration: 17, startY: '80%', midY: '66%', endY: '80%', startScale: 1.15, midScale: 0.70, progress: 0.46 },
            { cls: '.stream-avatar-6', duration: 18, startY: '16%', midY: '28%', endY: '16%', startScale: 1.05, midScale: 0.66, progress: 0.57 },
            { cls: '.stream-avatar-7', duration: 13.5, startY: '84%', midY: '68%', endY: '84%', startScale: 1.08, midScale: 0.68, progress: 0.68 },
            { cls: '.stream-avatar-8', duration: 15.5, startY: '28%', midY: '38%', endY: '28%', startScale: 1.12, midScale: 0.72, progress: 0.79 },
            { cls: '.stream-avatar-9', duration: 16.5, startY: '52%', midY: '50%', endY: '52%', startScale: 1.14, midScale: 0.72, progress: 0.90 },
            { cls: '.stream-bubble-1', duration: 14, startY: '12%', midY: '24%', endY: '12%', startScale: 1.0, midScale: 0.65, progress: 0.07 },
            { cls: '.stream-bubble-2', duration: 16, startY: '44%', midY: '46%', endY: '44%', startScale: 0.95, midScale: 0.62, progress: 0.18 },
            { cls: '.stream-bubble-3', duration: 13, startY: '72%', midY: '62%', endY: '72%', startScale: 1.05, midScale: 0.68, progress: 0.29 },
            { cls: '.stream-bubble-4', duration: 15, startY: '24%', midY: '34%', endY: '24%', startScale: 0.92, midScale: 0.60, progress: 0.40 },
            { cls: '.stream-bubble-5', duration: 17, startY: '58%', midY: '54%', endY: '58%', startScale: 1.0, midScale: 0.64, progress: 0.51 },
            { cls: '.stream-bubble-6', duration: 14.5, startY: '88%', midY: '72%', endY: '88%', startScale: 0.95, midScale: 0.62, progress: 0.62 },
            { cls: '.stream-bubble-7', duration: 13, startY: '30%', midY: '40%', endY: '30%', startScale: 1.02, midScale: 0.66, progress: 0.73 },
            { cls: '.stream-bubble-8', duration: 16, startY: '64%', midY: '56%', endY: '64%', startScale: 0.95, midScale: 0.62, progress: 0.84 },
            { cls: '.stream-bubble-9', duration: 15, startY: '48%', midY: '48%', endY: '48%', startScale: 0.98, midScale: 0.64, progress: 0.95 },
            { cls: '.stream-dot-1', duration: 12, startY: '10%', midY: '22%', endY: '10%', startScale: 1.2, midScale: 0.60, progress: 0.02 },
            { cls: '.stream-dot-2', duration: 14, startY: '22%', midY: '30%', endY: '22%', startScale: 1.0, midScale: 0.58, progress: 0.14 },
            { cls: '.stream-dot-3', duration: 11.5, startY: '38%', midY: '44%', endY: '38%', startScale: 1.3, midScale: 0.65, progress: 0.26 },
            { cls: '.stream-dot-4', duration: 15, startY: '48%', midY: '48%', endY: '48%', startScale: 0.9, midScale: 0.55, progress: 0.38 },
            { cls: '.stream-dot-5', duration: 13, startY: '62%', midY: '56%', endY: '62%', startScale: 1.1, midScale: 0.60, progress: 0.50 },
            { cls: '.stream-dot-6', duration: 16, startY: '76%', midY: '64%', endY: '76%', startScale: 1.2, midScale: 0.62, progress: 0.62 },
            { cls: '.stream-dot-7', duration: 12.5, startY: '86%', midY: '70%', endY: '86%', startScale: 1.0, midScale: 0.58, progress: 0.74 },
            { cls: '.stream-dot-8', duration: 14.5, startY: '18%', midY: '26%', endY: '18%', startScale: 1.1, midScale: 0.60, progress: 0.86 },
            { cls: '.stream-particle-1', duration: 11, startY: '14%', midY: '24%', endY: '14%', startScale: 1.1, midScale: 0.55, progress: 0.11 },
            { cls: '.stream-particle-2', duration: 13.5, startY: '32%', midY: '40%', endY: '32%', startScale: 0.9, midScale: 0.50, progress: 0.23 },
            { cls: '.stream-particle-3', duration: 15, startY: '42%', midY: '46%', endY: '42%', startScale: 1.2, midScale: 0.60, progress: 0.36 },
            { cls: '.stream-particle-4', duration: 12, startY: '54%', midY: '52%', endY: '54%', startScale: 1.0, midScale: 0.52, progress: 0.48 },
            { cls: '.stream-particle-5', duration: 14, startY: '68%', midY: '60%', endY: '68%', startScale: 1.1, midScale: 0.56, progress: 0.60 },
            { cls: '.stream-particle-6', duration: 16.5, startY: '82%', midY: '66%', endY: '82%', startScale: 0.9, midScale: 0.50, progress: 0.73 },
            { cls: '.stream-particle-7', duration: 12, startY: '90%', midY: '74%', endY: '90%', startScale: 1.0, midScale: 0.55, progress: 0.85 },
            { cls: '.stream-particle-8', duration: 13, startY: '26%', midY: '36%', endY: '26%', startScale: 1.1, midScale: 0.58, progress: 0.97 },
        ];
        streamConfigs.forEach(st => {
            const tl = gsap.timeline({ repeat: -1 });
            tl.fromTo(st.cls, { left: '-12%', top: st.startY, scale: st.startScale }, { left: '50%', top: st.midY, scale: st.midScale, duration: st.duration * 0.5, ease: 'sine.inOut' })
              .to(st.cls, { left: '112%', top: st.endY, scale: st.startScale, duration: st.duration * 0.5, ease: 'sine.inOut' });
            tl.progress(st.progress);
        });
    }

    // 3. Tabs (Jadwal vs Rekap)
    const tabBtnJ = document.getElementById('tab-btn-jadwal');
    const tabBtnR = document.getElementById('tab-btn-rekap');
    const tabPanJ = document.getElementById('tab-panel-jadwal');
    const tabPanR = document.getElementById('tab-panel-rekap');
    tabBtnJ?.addEventListener('click', () => {
        tabPanJ.classList.remove('hidden'); tabPanR.classList.add('hidden');
        tabBtnJ.className = 'px-4 py-1.5 rounded-full text-xs font-bold transition-all bg-slate-900 text-white shadow-xs';
        tabBtnR.className = 'px-4 py-1.5 rounded-full text-xs font-bold transition-all text-slate-600 hover:text-slate-900';
    });
    tabBtnR?.addEventListener('click', () => {
        tabPanR.classList.remove('hidden'); tabPanJ.classList.add('hidden');
        tabBtnR.className = 'px-4 py-1.5 rounded-full text-xs font-bold transition-all bg-slate-900 text-white shadow-xs';
        tabBtnJ.className = 'px-4 py-1.5 rounded-full text-xs font-bold transition-all text-slate-600 hover:text-slate-900';
    });

    // 4. DataTable Eskul
    const eskulsData = @json($eskulsList);
    let selectedCategory = 'Semua';
    let searchQuery = '';
    let currentPage = 1;
    const perPage = 10;
    let sortCol = 'name';
    let sortDir = 'asc';

    function renderEskulTable() {
        const q = searchQuery.toLowerCase();
        let filtered = eskulsData.filter(item => {
            const matchCat = selectedCategory === 'Semua' || item.category === selectedCategory;
            const matchQ = !q || (item.name || '').toLowerCase().includes(q) || (item.instruktur_name || '').toLowerCase().includes(q) || (item.day || '').toLowerCase().includes(q);
            return matchCat && matchQ;
        });
        filtered.sort((a, b) => {
            const va = String(sortCol === 'instruktur' ? (a.instruktur_name || '') : (a[sortCol] || '')).toLowerCase();
            const vb = String(sortCol === 'instruktur' ? (b.instruktur_name || '') : (b[sortCol] || '')).toLowerCase();
            return sortDir === 'asc' ? va.localeCompare(vb) : vb.localeCompare(va);
        });
        const total = filtered.length;
        const totalPages = Math.max(1, Math.ceil(total / perPage));
        currentPage = Math.min(currentPage, totalPages);
        const start = (currentPage - 1) * perPage;
        const paged = filtered.slice(start, start + perPage);

        const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        const tbody = document.getElementById('eskul-table-body');
        tbody.innerHTML = paged.map(item => `
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-3 px-3"><div class="font-extrabold text-slate-900">${esc(item.name)}</div><div class="text-[10px] text-slate-400">${esc(item.sub_category || '')}</div></td>
                <td class="py-3 px-3"><span class="px-2.5 py-1 rounded-full bg-sky-50 text-[#0077b6] font-bold text-[10px]">${esc(item.category)}</span></td>
                <td class="py-3 px-3 font-semibold text-slate-800">${esc(item.instruktur_name || 'Instruktur Utama')}</td>
                <td class="py-3 px-3 whitespace-nowrap">${esc(item.time && item.time !== '-' ? `${item.day}, ${item.time}` : item.day)}</td>
                <td class="py-3 px-3 text-slate-500">${esc(item.location_name)}</td>
                <td class="py-3 px-3 text-right">
                    <button type="button" onclick='openEskulDetail(${JSON.stringify(item).replace(/'/g, "&#39;")})' class="px-3 py-1 bg-slate-100 hover:bg-[#0077b6] hover:text-white rounded-lg text-[11px] font-bold transition-colors">Lihat</button>
                </td>
            </tr>
        `).join('');

        document.getElementById('eskul-pagination-info').textContent = total > 0 ? `Menampilkan ${start + 1} - ${Math.min(start + perPage, total)} dari ${total} eskul` : 'Tidak ada eskul yang cocok';
        document.getElementById('eskul-page-indicator').textContent = `${currentPage} / ${totalPages}`;
        document.getElementById('eskul-prev-btn').disabled = currentPage <= 1;
        document.getElementById('eskul-next-btn').disabled = currentPage >= totalPages;
    }

    document.querySelectorAll('.cat-pill').forEach(btn => btn.addEventListener('click', () => {
        selectedCategory = btn.dataset.cat;
        currentPage = 1;
        document.querySelectorAll('.cat-pill').forEach(b => {
            b.className = b === btn
                ? 'cat-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all bg-[#0077b6] text-white shadow-xs'
                : 'cat-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all bg-slate-100 text-slate-600 hover:bg-slate-200';
        });
        renderEskulTable();
    }));
    document.getElementById('eskul-search-input')?.addEventListener('input', (e) => { searchQuery = e.target.value; currentPage = 1; renderEskulTable(); });
    document.querySelectorAll('.sort-th').forEach(th => th.addEventListener('click', () => {
        const col = th.dataset.sort;
        if (sortCol === col) sortDir = sortDir === 'asc' ? 'desc' : 'asc';
        else { sortCol = col; sortDir = 'asc'; }
        renderEskulTable();
    }));
    document.getElementById('eskul-prev-btn')?.addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderEskulTable(); } });
    document.getElementById('eskul-next-btn')?.addEventListener('click', () => { currentPage++; renderEskulTable(); });
    renderEskulTable();

    // 5. FAQ Accordion
    document.querySelectorAll('.faq-toggle').forEach(btn => btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const isOpen = item.dataset.open === '1';
        document.querySelectorAll('.faq-item').forEach(it => {
            it.dataset.open = '0';
            it.className = 'faq-item rounded-2xl border transition-all duration-200 bg-white/70 border-slate-200/80 hover:border-sky-200';
            it.querySelector('.faq-body').classList.add('hidden');
            it.querySelector('.faq-q').className = 'faq-q text-xs sm:text-sm font-bold text-slate-800';
            it.querySelector('.faq-chev').className = 'faq-chev w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all bg-slate-100 text-slate-500';
        });
        if (!isOpen) {
            item.dataset.open = '1';
            item.className = 'faq-item rounded-2xl border transition-all duration-200 bg-white border-sky-200 shadow-sm';
            item.querySelector('.faq-body').classList.remove('hidden');
            item.querySelector('.faq-q').className = 'faq-q text-xs sm:text-sm font-bold text-[#1a73e8]';
            item.querySelector('.faq-chev').className = 'faq-chev w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all bg-[#1a73e8]/10 text-[#1a73e8] rotate-180';
        }
    }));

    // 6. NIS Lookup Modal
    document.getElementById('nis-search-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const q = document.getElementById('nis-input').value.trim();
        const errEl = document.getElementById('nis-error');
        const resEl = document.getElementById('nis-result');
        const btn = document.getElementById('nis-submit-btn');
        if (!q) return;

        errEl.classList.add('hidden');
        resEl.classList.add('hidden');
        btn.disabled = true;
        btn.textContent = 'Mencari...';
        try {
            const resp = await fetch('/api/cek-presensi?q=' + encodeURIComponent(q));
            const json = await resp.json();
            const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
            if (json.success && json.data && json.data.length > 0) {
                const st = json.data[0];
                resEl.innerHTML = `
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <div>
                            <h4 class="text-sm font-black text-slate-900">${esc(st.name)}</h4>
                            <p class="text-[11px] text-slate-500">NIS: ${esc(st.nis)} • Rayon: ${esc(st.rayon)}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-black text-[#1a73e8]">${esc(st.percentage)}%</div>
                            <div class="text-[10px] text-slate-400">Tingkat Kehadiran</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-2 text-center text-xs">
                        <div class="bg-white p-2 rounded-xl border border-slate-100"><div class="font-extrabold text-[#1a73e8]">${esc(st.hadir)}</div><div class="text-[10px] text-slate-400">Hadir</div></div>
                        <div class="bg-white p-2 rounded-xl border border-slate-100"><div class="font-extrabold text-sky-600">${esc(st.sakit)}</div><div class="text-[10px] text-slate-400">Sakit</div></div>
                        <div class="bg-white p-2 rounded-xl border border-slate-100"><div class="font-extrabold text-slate-600">${esc(st.izin)}</div><div class="text-[10px] text-slate-400">Izin</div></div>
                        <div class="bg-white p-2 rounded-xl border border-slate-100"><div class="font-extrabold text-slate-400">${esc(st.alpa)}</div><div class="text-[10px] text-slate-400">Alpa</div></div>
                    </div>`;
                resEl.classList.remove('hidden');
            } else {
                errEl.innerHTML = `<i class="bi bi-exclamation-circle-fill text-rose-500"></i><span>${esc(json.message || 'Data tidak ditemukan.')}</span>`;
                errEl.classList.remove('hidden');
            }
        } catch (_) {
            errEl.innerHTML = `<i class="bi bi-exclamation-circle-fill text-rose-500"></i><span>Gagal menghubungi server. Silakan coba kembali.</span>`;
            errEl.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Cari';
        }
    });
});

function openNisModal() {
    const m = document.getElementById('nis-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeNisModal() {
    const m = document.getElementById('nis-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
function openEskulDetail(item) {
    document.getElementById('detail-eskul-name').textContent = item.name || '';
    document.getElementById('detail-eskul-cat').textContent = item.category || '';
    document.getElementById('detail-eskul-inst').textContent = item.instruktur_name || '-';
    document.getElementById('detail-eskul-time').textContent = `${item.day || '-'} (${item.time || '-'})`;
    document.getElementById('detail-eskul-loc').textContent = item.location_name || '-';
    document.getElementById('detail-eskul-members').textContent = `${item.total_students || 0} Siswa`;
    const m = document.getElementById('eskul-detail-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeEskulDetail() {
    const m = document.getElementById('eskul-detail-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
</script>
@endpush
