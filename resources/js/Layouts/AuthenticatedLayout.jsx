import React, { useState } from 'react';
import { Link, usePage, router } from '@inertiajs/react';
import PageLoadingOverlay from '@/Components/PageLoadingOverlay';

export default function AuthenticatedLayout({ children, title = 'SIBAS Dashboard' }) {
    const { auth, flash } = usePage().props;
    const { url } = usePage();
    const user = auth?.user || {};
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [flashVisible, setFlashVisible] = useState(true);
    const [headerSearch, setHeaderSearch] = useState('');

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/logout');
    };

    const roleName = (user.role || '').toLowerCase();
    const isAdmin = roleName.includes('admin') || roleName.includes('koordinator');
    const isInstruktur = roleName.includes('instruktur') || roleName.includes('pembina');
    const isPS = roleName.includes('pembimbing') || roleName.includes('ps') || roleName.includes('guru') || roleName.includes('laboran');

    const firstName = (user.name || 'User').split(' ')[0];
    const userInitial = (user.name || 'U').charAt(0).toUpperCase();

    const roleDisplayName = isAdmin
        ? 'Administrator Kesiswaan'
        : isPS
        ? 'Pembimbing Siswa (PS)'
        : 'Instruktur Eskul & Senbud';

    // Helper to determine active state of navigation links
    const isActive = (path) => {
        if (path === '/dashboard') return url === '/dashboard';
        return url.startsWith(path);
    };

    // Google Drive-Inspired Clean & Soft Navigation Pill
    const navLinkClass = (path) =>
        `group flex items-center gap-3.5 px-4 py-2.5 rounded-2xl text-xs font-semibold transition-all ${
            isActive(path)
                ? 'bg-white text-[#0077b6] font-extrabold shadow-xs'
                : 'text-white/85 hover:text-white hover:bg-white/10'
        }`;

    const iconClass = (path) =>
        `text-base transition-colors ${
            isActive(path)
                ? 'text-[#0077b6]'
                : 'text-white/80 group-hover:text-white'
        }`;

    return (
        <div className="min-h-screen bg-white flex flex-col font-sans text-slate-800 antialiased selection:bg-[#0077b6] selection:text-white">
            {/* PAGE LOADING OVERLAY */}
            <PageLoadingOverlay />

            {/* ============================================================== */}
            {/* TOP HEADER BAR (SIBAS BRAND + CLEAN GOOGLE DRIVE STRUCTURE)    */}
            {/* ============================================================== */}
            <header className="sticky top-0 z-40 bg-white border-b border-slate-100 shadow-2xs">
                <div className="w-full px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-18 gap-4">
                        
                        {/* 1. Left: LOGO ASLI SIBAS (Shield Biru + Teks SIBAS) */}
                        <div className="flex items-center gap-3 shrink-0">
                            <button
                                onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                                className="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors"
                            >
                                <i className={`bi ${mobileMenuOpen ? 'bi-x-lg' : 'bi-list'} text-xl`}></i>
                            </button>

                            <Link href="/dashboard" className="flex items-center gap-3 group">
                                <div className="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#0077b6] to-[#0096c7] flex items-center justify-center text-white text-lg font-black shadow-md shadow-sky-600/25 group-hover:scale-105 transition-transform">
                                    <i className="bi bi-shield-check"></i>
                                </div>
                                <div>
                                    <span className="font-black text-xl tracking-tight text-slate-900 block leading-tight">
                                        SIBAS <span className="text-[#0077b6] font-extrabold">Cloud</span>
                                    </span>
                                    <span className="text-[10px] font-semibold text-slate-400 block leading-none">
                                        Seni Budaya &amp; Presensi Eskul
                                    </span>
                                </div>
                            </Link>
                        </div>

                        {/* 2. Center: Large Pill Search Capsule */}
                        <div className="hidden md:flex flex-1 max-w-xl mx-auto">
                            <div className="relative w-full flex items-center">
                                <span className="absolute left-4.5 text-slate-400 text-sm pointer-events-none">
                                    <i className="bi bi-search"></i>
                                </span>
                                <input
                                    type="text"
                                    value={headerSearch}
                                    onChange={(e) => setHeaderSearch(e.target.value)}
                                    placeholder="Cari siswa, eskul, instruktur, jadwal pertemuan, atau rayon..."
                                    className="w-full bg-[#f1f3f4] hover:bg-[#e8eaed] focus:bg-white text-xs sm:text-sm font-medium text-slate-700 placeholder-slate-400 rounded-full py-2.5 pl-11 pr-10 border-none focus:outline-none focus:ring-2 focus:ring-[#0077b6]/20 transition-all shadow-inner"
                                />
                                {headerSearch && (
                                    <button
                                        onClick={() => setHeaderSearch('')}
                                        className="absolute right-4 text-slate-400 hover:text-slate-600 text-xs"
                                    >
                                        <i className="bi bi-x-circle-fill"></i>
                                    </button>
                                )}
                            </div>
                        </div>

                        {/* 3. Right: Utility Icons, User Profile & Sliders */}
                        <div className="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                            
                            {/* Portal Siswa Pill */}
                            <Link
                                href="/"
                                target="_blank"
                                className="hidden lg:flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-[#0077b6] bg-sky-50 hover:bg-sky-100 rounded-full transition-colors border border-sky-200"
                            >
                                <i className="bi bi-box-arrow-up-right text-[10px]"></i>
                                <span>Portal Siswa</span>
                            </Link>

                            {/* Notification Bell */}
                            <button
                                title="Notifikasi"
                                className="w-9 h-9 rounded-full text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors relative"
                            >
                                <i className="bi bi-bell text-lg"></i>
                                <span className="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#0077b6]"></span>
                            </button>

                            {/* Question / Help */}
                            <button
                                title="Bantuan & Petunjuk"
                                className="w-9 h-9 rounded-full text-slate-600 hover:bg-slate-100 hidden sm:flex items-center justify-center transition-colors"
                            >
                                <i className="bi bi-question-circle text-lg"></i>
                            </button>

                            {/* Settings Gear */}
                            <button
                                title="Pengaturan Sistem"
                                className="w-9 h-9 rounded-full text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors"
                            >
                                <i className="bi bi-gear text-lg"></i>
                            </button>

                            {/* User Profile Pill ("{User} [{Initial}]") */}
                            <div className="flex items-center gap-2 pl-2">
                                <span className="hidden sm:inline text-xs font-bold text-slate-700">
                                    {firstName}
                                </span>
                                <div className="w-9 h-9 rounded-full bg-[#0077b6] text-white flex items-center justify-center font-bold text-sm shadow-xs border-2 border-white">
                                    {userInitial}
                                </div>
                            </div>

                            {/* Logout Action */}
                            <button
                                onClick={handleLogout}
                                title="Keluar dari akun"
                                className="w-8 h-8 rounded-full text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition-colors"
                            >
                                <i className="bi bi-box-arrow-right text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            {/* ============================================================== */}
            {/* MAIN APP SHELL: SIDEBAR + CONTENT                             */}
            {/* ============================================================== */}
            <div className="flex-1 flex flex-col lg:flex-row w-full bg-white">

                {/* ── SIDEBAR NAVIGATION (SOFT-BLUE WITH ROUNDED-TR) ── */}
                <aside
                    className={`lg:block ${
                        mobileMenuOpen ? 'block' : 'hidden'
                    } w-full lg:w-68 shrink-0 bg-[#0077b6] text-white p-5 lg:p-6 space-y-6 flex flex-col justify-between lg:rounded-tr-[40px] z-30 transition-all shadow-xl shadow-sky-950/10`}
                >
                    <div className="space-y-6">
                        
                        {/* 1. Pill Button ("+ Input Presensi Siswa") */}
                        <div className="pt-2">
                            <Link
                                href={isAdmin ? '/admin/eskul' : isPS ? '/ps/dispensasi' : '/instruktur/my-eskul'}
                                className="w-full py-3 px-5 bg-white text-slate-800 hover:bg-sky-50 rounded-full font-black text-xs tracking-wide shadow-md shadow-sky-950/20 hover:shadow-lg transition-all flex items-center justify-center gap-2 transform active:scale-98"
                            >
                                <i className="bi bi-plus-circle-fill text-sm text-[#0077b6]"></i>
                                <span>
                                    {isAdmin
                                        ? '+ Input Presensi Eskul'
                                        : isPS
                                        ? '+ Ajukan Dispensasi'
                                        : '+ Isi Presensi Saya'}
                                </span>
                            </Link>
                        </div>

                        {/* 2. Menu Navigation List (DATA & MENU ASLI SIBAS) */}
                        <nav className="space-y-1 text-xs">
                            
                            {/* Role ADMIN */}
                            {isAdmin && (
                                <>
                                    <Link href="/dashboard" prefetch className={navLinkClass('/dashboard')}>
                                        <i className={`bi bi-grid-fill ${iconClass('/dashboard')}`}></i>
                                        <span>Dashboard Utama</span>
                                    </Link>

                                    <div className="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">
                                        DATA MASTER
                                    </div>

                                    <Link href="/admin/eskul" prefetch className={navLinkClass('/admin/eskul')}>
                                        <i className={`bi bi-palette-fill ${iconClass('/admin/eskul')}`}></i>
                                        <span>Ekstrakurikuler</span>
                                    </Link>

                                    <Link href="/admin/students" prefetch className={navLinkClass('/admin/students')}>
                                        <i className={`bi bi-mortarboard-fill ${iconClass('/admin/students')}`}></i>
                                        <span>Data Siswa</span>
                                    </Link>

                                    <Link href="/admin/rayons" prefetch className={navLinkClass('/admin/rayons')}>
                                        <i className={`bi bi-geo-alt-fill ${iconClass('/admin/rayons')}`}></i>
                                        <span>Rayon &amp; Pembimbing</span>
                                    </Link>

                                    <Link href="/admin/instructors" prefetch className={navLinkClass('/admin/instructors')}>
                                        <i className={`bi bi-person-badge-fill ${iconClass('/admin/instructors')}`}></i>
                                        <span>Data Instruktur</span>
                                    </Link>

                                    <Link href="/admin/users" prefetch className={navLinkClass('/admin/users')}>
                                        <i className={`bi bi-people-fill ${iconClass('/admin/users')}`}></i>
                                        <span>Kelola Akun Pengguna</span>
                                    </Link>

                                    <Link href="/admin/schedules" prefetch className={navLinkClass('/admin/schedules')}>
                                        <i className={`bi bi-calendar3 ${iconClass('/admin/schedules')}`}></i>
                                        <span>Jadwal &amp; Ruangan</span>
                                    </Link>

                                    <div className="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">
                                        PEMANTAUAN &amp; LAPORAN
                                    </div>

                                    <Link href="/admin/galeri" prefetch className={navLinkClass('/admin/galeri')}>
                                        <i className={`bi bi-images ${iconClass('/admin/galeri')}`}></i>
                                        <span>Galeri Foto</span>
                                    </Link>

                                    <Link href="/admin/clash-detection" prefetch className={navLinkClass('/admin/clash-detection')}>
                                        <i className={`bi bi-exclamation-triangle-fill ${iconClass('/admin/clash-detection')}`}></i>
                                        <span>Deteksi Bentrok</span>
                                    </Link>

                                    <Link href="/admin/rekapitulasi" prefetch className={navLinkClass('/admin/rekapitulasi')}>
                                        <i className={`bi bi-file-earmark-spreadsheet-fill ${iconClass('/admin/rekapitulasi')}`}></i>
                                        <span>Rekap &amp; Export Absensi</span>
                                    </Link>
                                </>
                            )}

                            {/* Role PEMBIMBING SISWA (PS) */}
                            {isPS && (
                                <>
                                    <Link href="/dashboard" prefetch className={navLinkClass('/dashboard')}>
                                        <i className={`bi bi-grid-fill ${iconClass('/dashboard')}`}></i>
                                        <span>Dashboard Pembimbing</span>
                                    </Link>

                                    <div className="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">
                                        MONITORING SISWA
                                    </div>

                                    <Link href="/ps/monitoring-rayon" prefetch className={navLinkClass('/ps/monitoring-rayon')}>
                                        <i className={`bi bi-people-fill ${iconClass('/ps/monitoring-rayon')}`}></i>
                                        <span>Monitoring Siswa Rayon</span>
                                    </Link>

                                    <Link href="/ps/dispensasi" prefetch className={navLinkClass('/ps/dispensasi')}>
                                        <i className={`bi bi-file-earmark-medical-fill ${iconClass('/ps/dispensasi')}`}></i>
                                        <span>Dispensasi &amp; Izin</span>
                                    </Link>

                                    <Link href="/ps/laporan" prefetch className={navLinkClass('/ps/laporan')}>
                                        <i className={`bi bi-calendar3-range-fill ${iconClass('/ps/laporan')}`}></i>
                                        <span>Laporan Keaktifan</span>
                                    </Link>
                                </>
                            )}

                            {/* Role INSTRUKTUR */}
                            {isInstruktur && (
                                <>
                                    <Link href="/dashboard" prefetch className={navLinkClass('/dashboard')}>
                                        <i className={`bi bi-grid-fill ${iconClass('/dashboard')}`}></i>
                                        <span>Dashboard Instruktur</span>
                                    </Link>

                                    <div className="pt-3 pb-1 px-4 text-[10px] font-black uppercase tracking-wider text-sky-200/80">
                                        KEGIATAN &amp; PRESENSI
                                    </div>

                                    <Link href="/instruktur/my-eskul" prefetch className={navLinkClass('/instruktur/my-eskul')}>
                                        <i className={`bi bi-award-fill ${iconClass('/instruktur/my-eskul')}`}></i>
                                        <span>Eskul &amp; Sesi Saya</span>
                                    </Link>

                                    <Link href="/instruktur/galeri" prefetch className={navLinkClass('/instruktur/galeri')}>
                                        <i className={`bi bi-images ${iconClass('/instruktur/galeri')}`}></i>
                                        <span>Galeri Foto</span>
                                    </Link>

                                    <Link href="/instruktur/rekap" prefetch className={navLinkClass('/instruktur/rekap')}>
                                        <i className={`bi bi-file-earmark-spreadsheet-fill ${iconClass('/instruktur/rekap')}`}></i>
                                        <span>Rekap Kehadiran</span>
                                    </Link>
                                </>
                            )}
                        </nav>
                    </div>

                    {/* 3. Bottom Sidebar: STATUS SISTEM PRESENSI (Google Drive Style Widget) */}
                    <div className="pt-6 border-t border-white/15 space-y-4">
                        <div className="space-y-3">
                            <div className="text-[10px] font-black uppercase tracking-wider text-white/80">
                                STATUS PRESENSI CLOUD
                            </div>

                            {/* Storage Line 1 */}
                            <div className="space-y-1.5">
                                <div className="flex items-center gap-2 text-xs font-semibold text-white">
                                    <i className="bi bi-cloud-check text-sm"></i>
                                    <span>Presensi Real-Time</span>
                                </div>
                                <div className="h-1 w-full bg-white/25 rounded-full overflow-hidden">
                                    <div className="h-full bg-white rounded-full w-[88%]"></div>
                                </div>
                                <div className="text-[10px] text-white/75 font-medium">
                                    Semester Ganjil • Terhubung
                                </div>
                            </div>

                            {/* Line 2 */}
                            <div className="space-y-1.5 pt-1">
                                <div className="flex items-center gap-2 text-xs font-semibold text-white">
                                    <i className="bi bi-journal-check text-sm"></i>
                                    <span>Jurnal &amp; Dokumentasi</span>
                                </div>
                                <div className="h-1 w-full bg-white/25 rounded-full overflow-hidden">
                                    <div className="h-full bg-white rounded-full w-[75%]"></div>
                                </div>
                                <div className="text-[10px] text-white/75 font-medium">
                                    Sinkronisasi Otomatis
                                </div>
                            </div>

                            {/* Link Rekap */}
                            <div className="pt-1">
                                <Link
                                    href="/admin/rekapitulasi"
                                    className="text-xs font-bold text-white hover:underline flex items-center gap-1.5"
                                >
                                    <span>Unduh Rekap Excel / PDF</span>
                                    <i className="bi bi-arrow-up-right text-[11px]"></i>
                                </Link>
                            </div>
                        </div>
                    </div>
                </aside>

                {/* ========================================================= */}
                {/* MAIN CONTENT AREA                                         */}
                {/* ========================================================= */}
                <main className="flex-1 min-w-0 p-6 sm:p-8 lg:p-10 space-y-7 overflow-y-auto bg-white">
                    {/* FLASH MESSAGES */}
                    {flash?.success && flashVisible && (
                        <div className="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs font-bold text-emerald-800 flex items-center justify-between shadow-xs animate-in fade-in">
                            <div className="flex items-center gap-2.5">
                                <i className="bi bi-check-circle-fill text-emerald-600 text-base"></i>
                                <span>{flash.success}</span>
                            </div>
                            <button
                                onClick={() => setFlashVisible(false)}
                                className="text-emerald-500 hover:text-emerald-700 p-1"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>
                    )}

                    {flash?.error && flashVisible && (
                        <div className="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs font-bold text-rose-800 flex items-center justify-between shadow-xs animate-in fade-in">
                            <div className="flex items-center gap-2.5">
                                <i className="bi bi-exclamation-triangle-fill text-rose-600 text-base"></i>
                                <span>{flash.error}</span>
                            </div>
                            <button
                                onClick={() => setFlashVisible(false)}
                                className="text-rose-500 hover:text-rose-700 p-1"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>
                    )}

                    {/* RENDER ACTIVE PAGE CONTENT */}
                    {children}
                </main>
            </div>
        </div>
    );
}
