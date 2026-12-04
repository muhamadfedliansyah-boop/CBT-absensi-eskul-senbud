@php
    $user = auth()->user();
    $effectiveRole = $user?->getEffectiveRole();
    $roleName = strtolower($effectiveRole?->name ?? '');
    $isAdmin = str_contains($roleName, 'admin') || str_contains($roleName, 'koordinator');
    $isKesiswaan = str_contains($roleName, 'kesiswaan');
    $isInstruktur = str_contains($roleName, 'instruktur') || str_contains($roleName, 'pembina');
    $isPS = str_contains($roleName, 'pembimbing') || str_contains($roleName, 'ps') || str_contains($roleName, 'guru') || str_contains($roleName, 'laboran');

    $firstName = explode(' ', $user?->name ?? 'User')[0];
    $userInitial = strtoupper(substr($user?->name ?? 'U', 0, 1));
    $roleDisplayName = $isAdmin
        ? 'Administrator Kesiswaan'
        : ($isKesiswaan ? 'Bagian Kesiswaan' : ($isPS ? 'Pembimbing Siswa (PS)' : 'Instruktur Eskul & Senbud'));

    $quickModules = $isAdmin ? [
        ['label' => 'Dashboard Utama', 'href' => '/dashboard', 'icon' => 'bi-grid-fill'],
        ['label' => 'Master Ekstrakurikuler', 'href' => '/admin/eskul', 'icon' => 'bi-palette-fill'],
        ['label' => 'Master Data Siswa', 'href' => '/admin/students', 'icon' => 'bi-mortarboard-fill'],
        ['label' => 'Rayon & Pembimbing', 'href' => '/admin/rayons', 'icon' => 'bi-geo-alt-fill'],
        ['label' => 'Data Pegawai & Role', 'href' => '/admin/pegawai', 'icon' => 'bi-person-vcard-fill'],
        ['label' => 'Data Instruktur', 'href' => '/admin/instructors', 'icon' => 'bi-person-badge-fill'],
        ['label' => 'Kelola Akun Pengguna', 'href' => '/admin/users', 'icon' => 'bi-people-fill'],
        ['label' => 'Patokan Kesiswaan', 'href' => '/kesiswaan/patokan-kehadiran', 'icon' => 'bi-clipboard-check-fill'],
        ['label' => 'Jadwal & Alokasi Ruangan', 'href' => '/admin/schedules', 'icon' => 'bi-calendar3'],
        ['label' => 'Riwayat Pertemuan Tanggal', 'href' => '/riwayat-pertemuan', 'icon' => 'bi-clock-history'],
        ['label' => 'Galeri Foto Kegiatan', 'href' => '/admin/galeri', 'icon' => 'bi-images'],
        ['label' => 'Deteksi Jadwal Bentrok', 'href' => '/admin/clash-detection', 'icon' => 'bi-exclamation-triangle-fill'],
        ['label' => 'Rekap & Export Absensi', 'href' => '/admin/rekapitulasi', 'icon' => 'bi-file-earmark-spreadsheet-fill'],
        ['label' => 'Input Presensi Eskul', 'href' => '/instruktur/my-eskul', 'icon' => 'bi-pencil-square'],
    ] : ($isKesiswaan ? [
        ['label' => 'Dashboard Kesiswaan', 'href' => '/dashboard', 'icon' => 'bi-grid-fill'],
        ['label' => 'Patokan Awal Kehadiran', 'href' => '/kesiswaan/patokan-kehadiran', 'icon' => 'bi-clipboard-check-fill'],
        ['label' => 'Rekap Perubahan Absen', 'href' => '/kesiswaan/rekap', 'icon' => 'bi-file-earmark-bar-graph'],
        ['label' => 'Riwayat Pertemuan Tanggal', 'href' => '/riwayat-pertemuan', 'icon' => 'bi-clock-history'],
    ] : ($isPS ? [
        ['label' => 'Dashboard Pembimbing', 'href' => '/dashboard', 'icon' => 'bi-grid-fill'],
        ['label' => 'Portal Kehadiran PS', 'href' => '/ps/kehadiran', 'icon' => 'bi-clipboard2-check-fill'],
        ['label' => 'Monitoring Siswa Rayon', 'href' => '/ps/monitoring-rayon', 'icon' => 'bi-people-fill'],
        ['label' => 'Riwayat Pertemuan Tanggal', 'href' => '/riwayat-pertemuan', 'icon' => 'bi-clock-history'],
        ['label' => 'Dispensasi & Izin Siswa', 'href' => '/ps/dispensasi', 'icon' => 'bi-file-earmark-medical-fill'],
        ['label' => 'Laporan Keaktifan Rayon', 'href' => '/ps/laporan', 'icon' => 'bi-calendar3-range-fill'],
    ] : [
        ['label' => 'Dashboard Instruktur', 'href' => '/dashboard', 'icon' => 'bi-grid-fill'],
        ['label' => 'Eskul & Sesi Saya', 'href' => '/instruktur/my-eskul', 'icon' => 'bi-award-fill'],
        ['label' => 'Riwayat Pertemuan Tanggal', 'href' => '/riwayat-pertemuan', 'icon' => 'bi-clock-history'],
        ['label' => 'Galeri Foto Kegiatan', 'href' => '/instruktur/galeri', 'icon' => 'bi-images'],
        ['label' => 'Rekap Kehadiran Siswa', 'href' => '/instruktur/rekap', 'icon' => 'bi-file-earmark-spreadsheet-fill'],
    ]));

    $navClass = function ($path) {
        $active = $path === '/dashboard' ? request()->is('dashboard') : request()->is(ltrim($path, '/') . '*');
        return 'group flex items-center gap-3.5 px-4 py-2.5 rounded-2xl text-xs font-semibold transition-all ' .
            ($active ? 'bg-white text-[#0077b6] font-extrabold shadow-xs' : 'text-white/85 hover:text-white hover:bg-white/10');
    };
    $iconClass = function ($path) {
        $active = $path === '/dashboard' ? request()->is('dashboard') : request()->is(ltrim($path, '/') . '*');
        return 'text-base transition-colors ' . ($active ? 'text-[#0077b6]' : 'text-white/80 group-hover:text-white');
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIBAS Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-white text-slate-800 selection:bg-[#0077b6] selection:text-white">
<div class="min-h-screen bg-white flex flex-col">
    @include('components.page-loading')

    <!-- TOP HEADER BAR -->
    <header class="sticky top-0 z-40 bg-white border-b border-slate-100 shadow-2xs">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 gap-4">
                <!-- Left: Logo + Mobile Toggle -->
                <div class="flex items-center gap-3 shrink-0">
                    <button type="button" id="sibas-mobile-toggle" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors">
                        <i id="sibas-mobile-icon" class="bi bi-list text-xl"></i>
                    </button>
                    <a href="/dashboard" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#0077b6] to-[#0096c7] flex items-center justify-center text-white text-lg font-black shadow-md shadow-sky-600/25 group-hover:scale-105 transition-transform">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <span class="font-black text-xl tracking-tight text-slate-900 block leading-tight">
                                SIBAS <span class="text-[#0077b6] font-extrabold">Cloud</span>
                            </span>
                            <span class="text-[10px] font-semibold text-slate-400 block leading-none">
                                Seni Budaya &amp; Presensi Eskul
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Center: Global Search -->
                <div class="hidden md:flex flex-1 max-w-xl mx-auto relative">
                    <form id="sibas-global-search-form" class="relative w-full flex items-center">
                        <span class="absolute left-4.5 text-slate-400 text-sm pointer-events-none">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="sibas-global-search-input"
                            autocomplete="off"
                            placeholder="{{ $isAdmin ? 'Cari siswa (NIS/Nama) atau buka modul cepat (tekan Enter)...' : ($isPS ? 'Cari siswa rayon (NIS/Nama) atau menu cepat...' : 'Cari menu eskul, galeri, atau rekap...') }}"
                            class="w-full bg-[#f1f3f4] hover:bg-[#e8eaed] focus:bg-white text-xs sm:text-sm font-medium text-slate-700 placeholder-slate-400 rounded-full py-2.5 pl-11 pr-10 border-none focus:outline-none focus:ring-2 focus:ring-[#0077b6]/20 transition-all shadow-inner"
                        />
                        <button type="button" id="sibas-global-search-clear" class="hidden absolute right-4 text-slate-400 hover:text-slate-600 text-xs">
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    </form>
                    <div id="sibas-global-search-dropdown" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl border border-slate-200 shadow-xl py-2 z-50 text-xs"></div>
                </div>

                <!-- Right: Utility Icons, Profile & Logout -->
                <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0 relative">
                    <a href="/" target="_blank" class="hidden lg:flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-[#0077b6] bg-sky-50 hover:bg-sky-100 rounded-full transition-colors border border-sky-200">
                        <i class="bi bi-box-arrow-up-right text-[10px]"></i>
                        <span>Portal Siswa</span>
                    </a>

                    <button type="button" data-panel="notif" title="Notifikasi" class="sibas-panel-btn w-9 h-9 rounded-full flex items-center justify-center transition-colors relative text-slate-600 hover:bg-slate-100">
                        <i class="bi bi-bell text-lg"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#0077b6]"></span>
                    </button>

                    <button type="button" data-panel="help" title="Bantuan & Petunjuk" class="sibas-panel-btn w-9 h-9 rounded-full hidden sm:flex items-center justify-center transition-colors text-slate-600 hover:bg-slate-100">
                        <i class="bi bi-question-circle text-lg"></i>
                    </button>

                    <button type="button" data-panel="settings" title="Pengaturan & Info Akun" class="sibas-panel-btn w-9 h-9 rounded-full flex items-center justify-center transition-colors text-slate-600 hover:bg-slate-100">
                        <i class="bi bi-gear text-lg"></i>
                    </button>

                    <!-- Utility Popover -->
                    <div id="sibas-header-popover" class="hidden absolute top-full right-0 mt-3 w-80 bg-white rounded-2xl border border-slate-200 shadow-2xl p-4 z-50 text-xs space-y-3">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                            <span id="sibas-popover-title" class="font-black text-slate-900 uppercase tracking-wider text-[11px]"></span>
                            <button type="button" id="sibas-popover-close" class="text-slate-400 hover:text-slate-700"><i class="bi bi-x-lg"></i></button>
                        </div>

                        <div id="sibas-panel-notif" class="hidden space-y-2">
                            @if($isAdmin)
                                <a href="/admin/clash-detection" class="block p-2.5 rounded-xl bg-sky-50/70 hover:bg-sky-50 border border-sky-100">
                                    <div class="font-bold text-[#0077b6]">Cek Deteksi Jadwal Bentrok</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Pantau siswa dengan jadwal bertabrakan</div>
                                </a>
                                <a href="/admin/rekapitulasi" class="block p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-100">
                                    <div class="font-bold text-slate-800">Rekap &amp; Export Absensi</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Unduh laporan kehadiran terbaru (.xlsx)</div>
                                </a>
                            @elseif($isPS)
                                <a href="/ps/monitoring-rayon" class="block p-2.5 rounded-xl bg-sky-50/70 hover:bg-sky-50 border border-sky-100">
                                    <div class="font-bold text-[#0077b6]">Monitoring Siswa Rayon</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Cek kehadiran &amp; tindak lanjut alpa</div>
                                </a>
                                <a href="/ps/dispensasi" class="block p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-100">
                                    <div class="font-bold text-slate-800">Dispensasi &amp; Izin Siswa</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Ajukan surat izin atau dispensasi rayon</div>
                                </a>
                            @else
                                <a href="/instruktur/my-eskul" class="block p-2.5 rounded-xl bg-sky-50/70 hover:bg-sky-50 border border-sky-100">
                                    <div class="font-bold text-[#0077b6]">Isi Presensi Pertemuan</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Buka daftar eskul &amp; sesi terjadwal</div>
                                </a>
                                <a href="/instruktur/galeri" class="block p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-100">
                                    <div class="font-bold text-slate-800">Dokumentasi Kegiatan</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Unggah foto &amp; materi pertemuan</div>
                                </a>
                            @endif
                        </div>

                        <div id="sibas-panel-help" class="hidden space-y-2 text-[11px] text-slate-600 leading-relaxed">
                            <p><strong class="text-slate-800">1. Pencarian Cepat:</strong> Ketik NIS atau nama siswa di bilah pencarian atas lalu tekan <kbd class="px-1.5 py-0.5 bg-slate-100 rounded border">Enter</kbd>.</p>
                            <p><strong class="text-slate-800">2. Presensi &amp; Foto:</strong> Pilih jadwal pertemuan lalu rekam status (Hadir/Sakit/Izin/Alpa/Dispen) dan foto kegiatan.</p>
                            <p><strong class="text-slate-800">3. Portal Publik:</strong> Siswa dapat mengecek kehadiran mandiri lewat tombol <em>Portal Siswa</em> tanpa login.</p>
                        </div>

                        <div id="sibas-panel-settings" class="hidden space-y-2.5">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 space-y-1">
                                <div class="font-bold text-slate-900">{{ $user?->name ?? 'Pengguna' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $user?->email ?? '-' }}</div>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-sky-100 text-[#0077b6] font-bold text-[10px]">{{ $roleDisplayName }}</span>
                            </div>
                            @if($isAdmin)
                                <a href="/admin/users" class="w-full py-2 px-3 rounded-xl bg-[#0077b6] hover:bg-[#005f93] text-white font-bold flex items-center justify-center gap-1.5">
                                    <i class="bi bi-people-fill"></i>
                                    <span>Kelola Akun &amp; Hak Akses</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pl-2">
                        <span class="hidden sm:inline text-xs font-bold text-slate-700">{{ $firstName }}</span>
                        <div class="w-9 h-9 rounded-full bg-[#0077b6] text-white flex items-center justify-center font-bold text-sm shadow-xs border-2 border-white">
                            {{ $userInitial }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" title="Keluar dari akun" class="w-8 h-8 rounded-full text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition-colors">
                            <i class="bi bi-box-arrow-right text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN APP SHELL -->
    <div class="flex-1 flex flex-col lg:flex-row w-full bg-white">
        <aside id="sibas-sidebar" class="hidden lg:flex w-full lg:w-68 shrink-0 bg-[#0077b6] text-white p-5 lg:p-6 space-y-6 flex-col justify-between lg:rounded-tr-[40px] z-30 transition-all shadow-xl shadow-sky-950/10">
            <div class="space-y-6">
                <div class="pt-2">
                    <a href="{{ $isKesiswaan ? '/kesiswaan/patokan-kehadiran' : ($isPS ? '/ps/dispensasi' : '/instruktur/my-eskul') }}" class="w-full py-3 px-5 bg-white text-slate-800 hover:bg-sky-50 rounded-full font-black text-xs tracking-wide shadow-md shadow-sky-950/20 hover:shadow-lg transition-all flex items-center justify-center gap-2 transform active:scale-98">
                        <i class="bi bi-plus-circle-fill text-sm text-[#0077b6]"></i>
                        <span>{{ $isAdmin ? '+ Input Presensi Eskul' : ($isKesiswaan ? '+ Input Patokan Awal' : ($isPS ? '+ Ajukan Dispensasi' : '+ Isi Presensi Saya')) }}</span>
                    </a>
                </div>

                <nav class="space-y-1 text-xs">
                    @if($isAdmin)
                        <a href="/dashboard" class="{{ $navClass('/dashboard') }}"><i class="bi bi-grid-fill {{ $iconClass('/dashboard') }}"></i><span>Dashboard Utama</span></a>
                        <div class="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">DATA MASTER</div>
                        <a href="/admin/eskul" class="{{ $navClass('/admin/eskul') }}"><i class="bi bi-palette-fill {{ $iconClass('/admin/eskul') }}"></i><span>Ekstrakurikuler</span></a>
                        <a href="/admin/students" class="{{ $navClass('/admin/students') }}"><i class="bi bi-mortarboard-fill {{ $iconClass('/admin/students') }}"></i><span>Data Siswa</span></a>
                        <a href="/admin/rayons" class="{{ $navClass('/admin/rayons') }}"><i class="bi bi-geo-alt-fill {{ $iconClass('/admin/rayons') }}"></i><span>Rayon &amp; Pembimbing</span></a>
                        <a href="/admin/pegawai" class="{{ $navClass('/admin/pegawai') }}"><i class="bi bi-person-vcard-fill {{ $iconClass('/admin/pegawai') }}"></i><span>Data Pegawai &amp; Role</span></a>
                        <a href="/admin/instructors" class="{{ $navClass('/admin/instructors') }}"><i class="bi bi-person-badge-fill {{ $iconClass('/admin/instructors') }}"></i><span>Data Instruktur</span></a>
                        <a href="/admin/users" class="{{ $navClass('/admin/users') }}"><i class="bi bi-people-fill {{ $iconClass('/admin/users') }}"></i><span>Kelola Akun Pengguna</span></a>
                        <a href="/admin/schedules" class="{{ $navClass('/admin/schedules') }}"><i class="bi bi-calendar3 {{ $iconClass('/admin/schedules') }}"></i><span>Jadwal &amp; Ruangan</span></a>
                        <div class="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">PEMANTAUAN &amp; LAPORAN</div>
                        <a href="/kesiswaan/patokan-kehadiran" class="{{ $navClass('/kesiswaan/patokan-kehadiran') }}"><i class="bi bi-clipboard-check-fill {{ $iconClass('/kesiswaan/patokan-kehadiran') }}"></i><span>Patokan Kesiswaan</span></a>
                        <a href="/riwayat-pertemuan" class="{{ $navClass('/riwayat-pertemuan') }}"><i class="bi bi-clock-history {{ $iconClass('/riwayat-pertemuan') }}"></i><span>Riwayat Pertemuan</span></a>
                        <a href="/admin/galeri" class="{{ $navClass('/admin/galeri') }}"><i class="bi bi-images {{ $iconClass('/admin/galeri') }}"></i><span>Galeri Foto</span></a>
                        <a href="/admin/clash-detection" class="{{ $navClass('/admin/clash-detection') }}"><i class="bi bi-exclamation-triangle-fill {{ $iconClass('/admin/clash-detection') }}"></i><span>Deteksi Bentrok</span></a>
                        <a href="/admin/rekapitulasi" class="{{ $navClass('/admin/rekapitulasi') }}"><i class="bi bi-file-earmark-spreadsheet-fill {{ $iconClass('/admin/rekapitulasi') }}"></i><span>Rekap &amp; Export Absensi</span></a>
                    @elseif($isKesiswaan)
                        <a href="/dashboard" class="{{ $navClass('/dashboard') }}"><i class="bi bi-grid-fill {{ $iconClass('/dashboard') }}"></i><span>Dashboard Kesiswaan</span></a>
                        <div class="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">KEHADIRAN KESISWAAN</div>
                        <a href="/kesiswaan/patokan-kehadiran" class="{{ $navClass('/kesiswaan/patokan-kehadiran') }}"><i class="bi bi-clipboard-check-fill {{ $iconClass('/kesiswaan/patokan-kehadiran') }}"></i><span>Patokan Awal Kehadiran</span></a>
                        <a href="/kesiswaan/rekap" class="{{ $navClass('/kesiswaan/rekap') }}"><i class="bi bi-file-earmark-bar-graph {{ $iconClass('/kesiswaan/rekap') }}"></i><span>Rekap Perubahan Absen</span></a>
                        <a href="/riwayat-pertemuan" class="{{ $navClass('/riwayat-pertemuan') }}"><i class="bi bi-clock-history {{ $iconClass('/riwayat-pertemuan') }}"></i><span>Riwayat Pertemuan</span></a>
                    @elseif($isPS)
                        <a href="/dashboard" class="{{ $navClass('/dashboard') }}"><i class="bi bi-grid-fill {{ $iconClass('/dashboard') }}"></i><span>Dashboard Pembimbing</span></a>
                        <div class="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">MONITORING SISWA</div>
                        <a href="/ps/kehadiran" class="{{ $navClass('/ps/kehadiran') }}"><i class="bi bi-clipboard2-check-fill {{ $iconClass('/ps/kehadiran') }}"></i><span>Portal Kehadiran PS</span></a>
                        <a href="/ps/monitoring-rayon" class="{{ $navClass('/ps/monitoring-rayon') }}"><i class="bi bi-people-fill {{ $iconClass('/ps/monitoring-rayon') }}"></i><span>Monitoring Siswa Rayon</span></a>
                        <a href="/riwayat-pertemuan" class="{{ $navClass('/riwayat-pertemuan') }}"><i class="bi bi-clock-history {{ $iconClass('/riwayat-pertemuan') }}"></i><span>Riwayat Pertemuan</span></a>
                        <a href="/ps/dispensasi" class="{{ $navClass('/ps/dispensasi') }}"><i class="bi bi-file-earmark-medical-fill {{ $iconClass('/ps/dispensasi') }}"></i><span>Dispensasi &amp; Izin</span></a>
                        <a href="/ps/laporan" class="{{ $navClass('/ps/laporan') }}"><i class="bi bi-calendar3-range-fill {{ $iconClass('/ps/laporan') }}"></i><span>Laporan Keaktifan</span></a>
                    @else
                        <a href="/dashboard" class="{{ $navClass('/dashboard') }}"><i class="bi bi-grid-fill {{ $iconClass('/dashboard') }}"></i><span>Dashboard Instruktur</span></a>
                        <div class="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">KEGIATAN &amp; PRESENSI</div>
                        <a href="/instruktur/my-eskul" class="{{ $navClass('/instruktur/my-eskul') }}"><i class="bi bi-award-fill {{ $iconClass('/instruktur/my-eskul') }}"></i><span>Eskul &amp; Sesi Saya</span></a>
                        <a href="/riwayat-pertemuan" class="{{ $navClass('/riwayat-pertemuan') }}"><i class="bi bi-clock-history {{ $iconClass('/riwayat-pertemuan') }}"></i><span>Riwayat Pertemuan</span></a>
                        <a href="/instruktur/galeri" class="{{ $navClass('/instruktur/galeri') }}"><i class="bi bi-images {{ $iconClass('/instruktur/galeri') }}"></i><span>Galeri Foto</span></a>
                        <a href="/instruktur/rekap" class="{{ $navClass('/instruktur/rekap') }}"><i class="bi bi-file-earmark-spreadsheet-fill {{ $iconClass('/instruktur/rekap') }}"></i><span>Rekap Kehadiran</span></a>
                    @endif
                </nav>
            </div>

            <div class="pt-6 border-t border-white/15 space-y-4">
                <div class="space-y-3">
                    <div class="text-[10px] font-black uppercase tracking-wider text-white/80">STATUS PRESENSI CLOUD</div>
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2 text-xs font-semibold text-white"><i class="bi bi-cloud-check text-sm"></i><span>Presensi Real-Time</span></div>
                        <div class="h-1 w-full bg-white/25 rounded-full overflow-hidden"><div class="h-full bg-white rounded-full w-[88%]"></div></div>
                        <div class="text-[10px] text-white/75 font-medium">Semester Ganjil • Terhubung</div>
                    </div>
                    <div class="space-y-1.5 pt-1">
                        <div class="flex items-center gap-2 text-xs font-semibold text-white"><i class="bi bi-journal-check text-sm"></i><span>Jurnal &amp; Dokumentasi</span></div>
                        <div class="h-1 w-full bg-white/25 rounded-full overflow-hidden"><div class="h-full bg-white rounded-full w-[75%]"></div></div>
                        <div class="text-[10px] text-white/75 font-medium">Sinkronisasi Otomatis</div>
                    </div>
                    <div class="pt-1">
                        <a href="{{ $isAdmin ? '/admin/rekapitulasi' : ($isKesiswaan ? '/kesiswaan/rekap' : ($isPS ? '/ps/laporan' : '/instruktur/rekap')) }}" class="text-xs font-bold text-white hover:underline flex items-center gap-1.5">
                            <span>Unduh Rekap Excel / PDF</span>
                            <i class="bi bi-arrow-up-right text-[11px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 min-w-0 p-6 sm:p-8 lg:p-10 space-y-7 overflow-y-auto bg-white">
            @if(session('success'))
                <div class="sibas-flash p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs font-bold text-emerald-800 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5"><i class="bi bi-check-circle-fill text-emerald-600 text-base"></i><span>{{ session('success') }}</span></div>
                    <button type="button" onclick="this.closest('.sibas-flash').remove()" class="text-emerald-500 hover:text-emerald-700 p-1"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="sibas-flash p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs font-bold text-rose-800 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5"><i class="bi bi-exclamation-triangle-fill text-rose-600 text-base"></i><span>{{ session('error') }}</span></div>
                    <button type="button" onclick="this.closest('.sibas-flash').remove()" class="text-rose-500 hover:text-rose-700 p-1"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif
            @if($errors->any())
                <div class="sibas-flash p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs font-bold text-rose-800 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5"><i class="bi bi-exclamation-octagon-fill text-rose-600 text-base"></i><span>{{ $errors->first() }}</span></div>
                    <button type="button" onclick="this.closest('.sibas-flash').remove()" class="text-rose-500 hover:text-rose-700 p-1"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mobileBtn = document.getElementById('sibas-mobile-toggle');
    const mobileIcon = document.getElementById('sibas-mobile-icon');
    const sidebar = document.getElementById('sibas-sidebar');
    if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', () => {
            const isHidden = sidebar.classList.contains('hidden');
            sidebar.classList.toggle('hidden', !isHidden);
            sidebar.classList.toggle('flex', isHidden);
            mobileIcon.className = isHidden ? 'bi bi-x-lg text-xl' : 'bi bi-list text-xl';
        });
    }

    // Header Popover
    const popover = document.getElementById('sibas-header-popover');
    const popTitle = document.getElementById('sibas-popover-title');
    const titles = { notif: 'Pintasan & Notifikasi', help: 'Panduan Cepat SIBAS', settings: 'Informasi Akun & Sistem' };
    let activePanel = null;

    document.querySelectorAll('.sibas-panel-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const panel = btn.dataset.panel;
            if (activePanel === panel) {
                activePanel = null;
                popover.classList.add('hidden');
            } else {
                activePanel = panel;
                popTitle.textContent = titles[panel] || '';
                ['notif', 'help', 'settings'].forEach(p => {
                    document.getElementById('sibas-panel-' + p)?.classList.toggle('hidden', p !== panel);
                });
                popover.classList.remove('hidden');
            }
        });
    });
    document.getElementById('sibas-popover-close')?.addEventListener('click', () => {
        activePanel = null;
        popover.classList.add('hidden');
    });

    // Global Search
    const quickModules = @json($quickModules);
    const isAdmin = @json($isAdmin);
    const isPS = @json($isPS);
    const searchInput = document.getElementById('sibas-global-search-input');
    const searchClear = document.getElementById('sibas-global-search-clear');
    const searchDropdown = document.getElementById('sibas-global-search-dropdown');
    const searchForm = document.getElementById('sibas-global-search-form');

    function renderSearchDropdown() {
        const q = (searchInput?.value || '').trim();
        if (!q) {
            searchDropdown.classList.add('hidden');
            searchClear.classList.add('hidden');
            return;
        }
        searchClear.classList.remove('hidden');
        const matches = quickModules.filter(m => m.label.toLowerCase().includes(q.toLowerCase()));
        let html = '';
        if (isAdmin || isPS) {
            const target = isAdmin ? '/admin/students?search=' + encodeURIComponent(q) : '/ps/monitoring-rayon?search=' + encodeURIComponent(q);
            html += `<a href="${target}" class="w-full px-4 py-2.5 text-left hover:bg-sky-50 flex items-center justify-between text-[#0077b6] font-bold border-b border-slate-100">
                <span class="flex items-center gap-2"><i class="bi bi-search"></i><span>Cari siswa dengan kata kunci "${q.replace(/"/g, '&quot;')}"</span></span>
                <span class="text-[10px] bg-sky-100 px-2 py-0.5 rounded-full">Enter</span>
            </a>`;
        }
        if (matches.length > 0) {
            html += matches.map(m => `<a href="${m.href}" class="px-4 py-2 hover:bg-slate-50 flex items-center gap-2.5 font-semibold text-slate-700"><i class="bi ${m.icon} text-[#0077b6]"></i><span>${m.label}</span></a>`).join('');
        } else if (!isAdmin && !isPS) {
            html += `<div class="px-4 py-2.5 text-slate-400 font-medium">Tidak ada modul yang cocok.</div>`;
        }
        searchDropdown.innerHTML = html;
        searchDropdown.classList.remove('hidden');
    }

    searchInput?.addEventListener('input', renderSearchDropdown);
    searchClear?.addEventListener('click', () => { searchInput.value = ''; renderSearchDropdown(); });
    searchForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const q = (searchInput?.value || '').trim();
        if (!q) return;
        if (isAdmin) window.location.href = '/admin/students?search=' + encodeURIComponent(q);
        else if (isPS) window.location.href = '/ps/monitoring-rayon?search=' + encodeURIComponent(q);
        else {
            const matches = quickModules.filter(m => m.label.toLowerCase().includes(q.toLowerCase()));
            window.location.href = matches.length > 0 ? matches[0].href : '/instruktur/my-eskul';
        }
    });
});
</script>
@stack('scripts')
</body>
</html>
