import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function AdminDashboard({
    totalStudents = 0,
    totalEskuls = 0,
    totalSchedules = 0,
    totalUsers = 0,
    recentAttendances = [],
    totalGroups = 0,
    incompleteData = 0,
    clashWarnings = 0,
    unrecordedSessions = 0,
    averageAttendanceRate = 0,
    completionRate = 0,
    totalPhotos = 0,
    eskuls = [],
    schedulesList = [],
    recordedSessions = 0,
}) {
    const today = new Date();
    const todayStr = today.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    const [selectedRow, setSelectedRow] = useState(0);
    const [hoveredCard, setHoveredCard] = useState(null); // null | 'eskul' | 'siswa' | 'jadwal' | 'rekap'
    const [viewMode, setViewMode] = useState('grid'); // 'grid' | 'compact'
    const [isSystemInfoOpen, setIsSystemInfoOpen] = useState(false);

    return (
        <AuthenticatedLayout>
            <Head title="Dashboard Utama - Administrator SIBAS" />

            <div className="space-y-8 max-w-7xl">
                
                {/* ============================================================== */}
                {/* 1. TOP HEADER: "Dashboard Utama" + BLUE FOLDER ICON            */}
                {/* ============================================================== */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div className="flex items-center gap-3">
                        <h1 className="text-2xl sm:text-3xl font-black tracking-tight text-slate-800">
                            Dashboard Utama
                        </h1>
                        <div className="w-9 h-9 rounded-xl bg-[#0077b6] text-white flex items-center justify-center text-lg shadow-sm">
                            <i className="bi bi-folder-fill"></i>
                        </div>
                    </div>

                    {/* Right Action Icons: Grid & Status */}
                    <div className="flex items-center gap-2.5">
                        <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-slate-600 text-xs font-bold shadow-2xs">
                            <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Tahun Ajaran 2026/2027 • Semester Ganjil</span>
                        </div>

                        <div className="flex items-center gap-1 bg-[#eef2f6] p-1 rounded-xl">
                            <button
                                type="button"
                                onClick={() => setViewMode(viewMode === 'grid' ? 'compact' : 'grid')}
                                title={viewMode === 'grid' ? 'Ubah ke Tampilan Daftar Ringkas' : 'Ubah ke Tampilan Grid'}
                                className={`w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all font-bold ${
                                    viewMode === 'grid'
                                        ? 'bg-white text-[#0077b6] shadow-2xs'
                                        : 'bg-[#0077b6] text-white shadow-2xs'
                                }`}
                            >
                                <i className={`bi ${viewMode === 'grid' ? 'bi-grid-fill' : 'bi-list-ul'}`}></i>
                            </button>
                            <button
                                type="button"
                                onClick={() => setIsSystemInfoOpen(true)}
                                title="Informasi Sistem"
                                className="w-8 h-8 rounded-lg text-slate-500 hover:text-[#0077b6] hover:bg-white flex items-center justify-center text-sm transition-colors"
                            >
                                <i className="bi bi-info-circle"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {/* ============================================================== */}
                {/* 2. SECTION: QUICK ACCESS (DATA ASLI SIBAS BERBENTUK TAB FOLDER)*/}
                {/* ============================================================== */}
                <div className="space-y-4">
                    <div className="flex items-center justify-between">
                        <h2 className="text-xs sm:text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                            QUICK ACCESS
                        </h2>
                        <span className="text-[11px] font-semibold text-slate-400">
                            4 Modul Terpusat
                        </span>
                    </div>

                    <div className={viewMode === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5' : 'grid grid-cols-1 sm:grid-cols-2 gap-4'}>
                        
                        {/* ── CARD 1: Ekstrakurikuler & Senbud ── */}
                        {(() => {
                            const isBlue = hoveredCard === null ? true : hoveredCard === 'eskul';
                            return (
                                <div
                                    className="relative pt-4"
                                    onMouseEnter={() => setHoveredCard('eskul')}
                                    onMouseLeave={() => setHoveredCard(null)}
                                    style={{ transform: isBlue ? 'scale(1.03)' : 'scale(1)', transition: 'transform 0.3s cubic-bezier(0.4,0,0.2,1)', zIndex: isBlue ? 2 : 1 }}
                                >
                                    <div
                                        className="absolute top-0 left-0 w-32 h-6 rounded-t-2xl z-0 transition-all duration-300"
                                        style={{ backgroundColor: isBlue ? '#0077b6' : '#edf1f7' }}
                                    />
                                    <Link
                                        href="/admin/eskul"
                                        className="relative z-10 block rounded-2xl rounded-tl-none p-5 shadow-sm h-38 flex flex-col justify-between transition-all duration-300"
                                        style={{
                                            backgroundColor: isBlue ? '#0077b6' : '#edf1f7',
                                            color: isBlue ? 'white' : '#1e293b',
                                            boxShadow: isBlue ? '0 8px 24px rgba(0,119,182,0.30)' : '0 1px 3px rgba(15,23,42,0.06)',
                                        }}
                                    >
                                        <div className="space-y-2">
                                            <div className="text-[10px] font-black uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#64748b' }}>
                                                SHARED WITH
                                            </div>
                                            <div className="flex items-center -space-x-1.5">
                                                {[0,1,2].map(i => (
                                                    <div key={i} className="w-6 h-6 rounded-full border-2 flex items-center justify-center text-[10px] transition-all duration-300"
                                                        style={{ backgroundColor: isBlue ? 'rgba(255,255,255,0.25)' : '#dbeafe', color: isBlue ? 'white' : '#0077b6', borderColor: isBlue ? '#0077b6' : '#edf1f7' }}>
                                                        <i className="bi bi-person-fill"></i>
                                                    </div>
                                                ))}
                                                <div className="w-6 h-6 rounded-full border-2 flex items-center justify-center text-[9px] font-black transition-all duration-300"
                                                    style={{ backgroundColor: isBlue ? 'white' : '#0077b6', color: isBlue ? '#0077b6' : 'white', borderColor: isBlue ? '#0077b6' : '#edf1f7' }}>
                                                    +{totalEskuls > 3 ? totalEskuls - 3 : 1}
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div className="text-[10px] font-bold uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#94a3b8' }}>FOLDER</div>
                                            <div className="text-xs font-black truncate transition-colors duration-300" style={{ color: isBlue ? 'white' : '#0077b6' }}>Ekstrakurikuler &amp; Senbud</div>
                                            <div className="text-[11px] font-medium mt-0.5 transition-colors duration-300" style={{ color: isBlue ? '#e0f2fe' : '#64748b' }}>{totalEskuls} Cabang Aktif</div>
                                        </div>
                                    </Link>
                                </div>
                            );
                        })()}

                        {/* ── CARD 2: Data Siswa & Rayon ── */}
                        {(() => {
                            const isBlue = hoveredCard === 'siswa';
                            return (
                                <div
                                    className="relative pt-4"
                                    onMouseEnter={() => setHoveredCard('siswa')}
                                    onMouseLeave={() => setHoveredCard(null)}
                                    style={{ transform: isBlue ? 'scale(1.03)' : 'scale(1)', transition: 'transform 0.3s cubic-bezier(0.4,0,0.2,1)', zIndex: isBlue ? 2 : 1 }}
                                >
                                    <div
                                        className="absolute top-0 left-0 w-32 h-6 rounded-t-2xl z-0 transition-all duration-300"
                                        style={{ backgroundColor: isBlue ? '#0077b6' : '#edf1f7' }}
                                    />
                                    <Link
                                        href="/admin/students"
                                        className="relative z-10 block rounded-2xl rounded-tl-none p-5 h-38 flex flex-col justify-between transition-all duration-300"
                                        style={{
                                            backgroundColor: isBlue ? '#0077b6' : '#edf1f7',
                                            color: isBlue ? 'white' : '#1e293b',
                                            boxShadow: isBlue ? '0 8px 24px rgba(0,119,182,0.30)' : '0 1px 3px rgba(15,23,42,0.06)',
                                        }}
                                    >
                                        <div className="space-y-2">
                                            <div className="text-[10px] font-black uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#64748b' }}>SHARED WITH</div>
                                            <div className="flex items-center -space-x-1.5">
                                                {[['PS','sky'],['SW','blue'],['RY','cyan']].map(([lbl, c]) => (
                                                    <div key={lbl} className="w-6 h-6 rounded-full border-2 flex items-center justify-center text-[9px] font-bold transition-all duration-300"
                                                        style={{ backgroundColor: isBlue ? 'rgba(255,255,255,0.25)' : (c === 'sky' ? '#e0f2fe' : c === 'blue' ? '#dbeafe' : '#cffafe'), color: isBlue ? 'white' : '#0077b6', borderColor: isBlue ? '#0077b6' : '#edf1f7' }}>
                                                        {lbl}
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                        <div>
                                            <div className="text-[10px] font-bold uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#94a3b8' }}>FOLDER</div>
                                            <div className="text-xs font-black truncate transition-colors duration-300" style={{ color: isBlue ? 'white' : '#0077b6' }}>Data Siswa &amp; Rayon</div>
                                            <div className="text-[11px] font-medium mt-0.5 transition-colors duration-300" style={{ color: isBlue ? '#e0f2fe' : '#64748b' }}>{totalStudents} Siswa Terdaftar</div>
                                        </div>
                                    </Link>
                                </div>
                            );
                        })()}

                        {/* ── CARD 3: Jadwal & Alokasi Ruangan ── */}
                        {(() => {
                            const isBlue = hoveredCard === 'jadwal';
                            return (
                                <div
                                    className="relative pt-4"
                                    onMouseEnter={() => setHoveredCard('jadwal')}
                                    onMouseLeave={() => setHoveredCard(null)}
                                    style={{ transform: isBlue ? 'scale(1.03)' : 'scale(1)', transition: 'transform 0.3s cubic-bezier(0.4,0,0.2,1)', zIndex: isBlue ? 2 : 1 }}
                                >
                                    <div
                                        className="absolute top-0 left-0 w-32 h-6 rounded-t-2xl z-0 transition-all duration-300"
                                        style={{ backgroundColor: isBlue ? '#0077b6' : '#edf1f7' }}
                                    />
                                    <Link
                                        href="/admin/schedules"
                                        className="relative z-10 block rounded-2xl rounded-tl-none p-5 h-38 flex flex-col justify-between transition-all duration-300"
                                        style={{
                                            backgroundColor: isBlue ? '#0077b6' : '#edf1f7',
                                            color: isBlue ? 'white' : '#1e293b',
                                            boxShadow: isBlue ? '0 8px 24px rgba(0,119,182,0.30)' : '0 1px 3px rgba(15,23,42,0.06)',
                                        }}
                                    >
                                        <div className="space-y-2">
                                            <div className="text-[10px] font-black uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#64748b' }}>SHARED WITH</div>
                                            <div className="flex items-center -space-x-1.5">
                                                {[['JD','sky'],['RG','blue']].map(([lbl, c]) => (
                                                    <div key={lbl} className="w-6 h-6 rounded-full border-2 flex items-center justify-center text-[9px] font-bold transition-all duration-300"
                                                        style={{ backgroundColor: isBlue ? 'rgba(255,255,255,0.25)' : '#dbeafe', color: isBlue ? 'white' : '#0077b6', borderColor: isBlue ? '#0077b6' : '#edf1f7' }}>
                                                        {lbl}
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                        <div>
                                            <div className="text-[10px] font-bold uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#94a3b8' }}>FOLDER</div>
                                            <div className="text-xs font-black truncate transition-colors duration-300" style={{ color: isBlue ? 'white' : '#0077b6' }}>Jadwal &amp; Alokasi Ruangan</div>
                                            <div className="text-[11px] font-medium mt-0.5 transition-colors duration-300" style={{ color: isBlue ? '#e0f2fe' : '#64748b' }}>{totalSchedules} Sesi Terjadwal</div>
                                        </div>
                                    </Link>
                                </div>
                            );
                        })()}

                        {/* ── CARD 4: Rekapitulasi Presensi Mingguan ── */}
                        {(() => {
                            const isBlue = hoveredCard === null ? false : hoveredCard === 'rekap';
                            return (
                                <div
                                    className="relative pt-4"
                                    onMouseEnter={() => setHoveredCard('rekap')}
                                    onMouseLeave={() => setHoveredCard(null)}
                                    style={{ transform: isBlue ? 'scale(1.03)' : 'scale(1)', transition: 'transform 0.3s cubic-bezier(0.4,0,0.2,1)', zIndex: isBlue ? 2 : 1 }}
                                >
                                    {/* Tab folder atas */}
                                    <div
                                        className="absolute top-0 left-0 w-32 h-6 rounded-t-2xl z-0 transition-all duration-300"
                                        style={{ backgroundColor: isBlue ? '#0077b6' : '#edf1f7' }}
                                    />
                                    <Link
                                        href="/admin/rekapitulasi"
                                        className="relative z-10 block rounded-2xl rounded-tl-none p-5 h-38 flex flex-col justify-between transition-all duration-300"
                                        style={{
                                            backgroundColor: isBlue ? '#0077b6' : '#edf1f7',
                                            color: isBlue ? 'white' : '#1e293b',
                                            boxShadow: isBlue ? '0 8px 24px rgba(0,119,182,0.30)' : '0 1px 3px rgba(15,23,42,0.06)',
                                        }}
                                    >
                                        <div className="flex items-start justify-between">
                                            <div className="flex items-center gap-2">
                                                <i className="bi bi-file-earmark-spreadsheet-fill text-base transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#0077b6' }}></i>
                                                <span className="text-xs font-bold leading-tight transition-colors duration-300" style={{ color: isBlue ? 'white' : '#1e293b' }}>
                                                    Rekapitulasi Presensi Mingguan
                                                </span>
                                            </div>
                                            <div className="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 transition-all duration-300"
                                                style={{ backgroundColor: isBlue ? 'rgba(255,255,255,0.2)' : '#d1fae5', color: isBlue ? '#86efac' : '#059669' }}>
                                                <i className="bi bi-check-lg"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div className="text-[10px] font-bold uppercase tracking-wider transition-colors duration-300" style={{ color: isBlue ? '#bae6fd' : '#94a3b8' }}>TERAKHIR DIPERBARUI</div>
                                            <div className="text-xs font-black truncate transition-colors duration-300" style={{ color: isBlue ? 'white' : '#1e293b' }}>{todayStr}</div>
                                            <div className="text-[11px] font-semibold mt-0.5 transition-colors duration-300" style={{ color: isBlue ? '#86efac' : '#059669' }}>{recordedSessions} Sesi Diabsen</div>
                                        </div>
                                    </Link>
                                </div>
                            );
                        })()}

                    </div>
                </div>

                {/* ============================================================== */}
                {/* 3. SECTION: 5 METRIK STATISTIK UTAMA SIBAS                     */}
                {/* ============================================================== */}
                <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
                    <div className="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex items-center justify-between">
                        <div>
                            <div className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">SISWA AKTIF</div>
                            <div className="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{totalStudents}</div>
                            <div className="text-[11px] font-medium text-slate-400">Terdaftar di eskul</div>
                        </div>
                        <div className="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg shrink-0">
                            <i className="bi bi-people-fill"></i>
                        </div>
                    </div>

                    <div className="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex items-center justify-between">
                        <div>
                            <div className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL ESKUL</div>
                            <div className="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{totalEskuls}</div>
                            <div className="text-[11px] font-medium text-slate-400">Cabang kegiatan</div>
                        </div>
                        <div className="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg shrink-0">
                            <i className="bi bi-palette-fill"></i>
                        </div>
                    </div>

                    <div className="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex items-center justify-between">
                        <div>
                            <div className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">SESI TERJADWAL</div>
                            <div className="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{totalSchedules}</div>
                            <div className="text-[11px] font-medium text-slate-400">Pertemuan semester</div>
                        </div>
                        <div className="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg shrink-0">
                            <i className="bi bi-calendar3"></i>
                        </div>
                    </div>

                    <div className="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex items-center justify-between">
                        <div>
                            <div className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">BENTROK JADWAL</div>
                            <div className="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{clashWarnings}</div>
                            <div className="text-[11px] font-medium text-slate-400">Jadwal ganda</div>
                        </div>
                        <div className="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg shrink-0">
                            <i className="bi bi-exclamation-triangle-fill"></i>
                        </div>
                    </div>

                    <div className="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex items-center justify-between col-span-2 sm:col-span-1">
                        <div>
                            <div className="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">BELUM DIABSEN</div>
                            <div className="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{unrecordedSessions}</div>
                            <div className="text-[11px] font-medium text-slate-400">Sesi menanti</div>
                        </div>
                        <div className="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg shrink-0">
                            <i className="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>

                {/* ============================================================== */}
                {/* 4. SECTION: ALL FILES / AKTIVITAS PRESENSI TERBARU (DATA RIIL) */}
                {/* ============================================================== */}
                <div className="space-y-4 pt-2">
                    <div className="flex items-center justify-between">
                        <h2 className="text-xs sm:text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                            ALL FILES • PERTEMUAN &amp; PRESENSI TERBARU
                        </h2>
                        <span className="text-[11px] font-semibold text-slate-400">
                            Data Terkini
                        </span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left">
                            <thead>
                                <tr className="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                    <th className="pb-3 px-4 font-extrabold">NAME / KEGIATAN</th>
                                    <th className="pb-3 px-4 font-extrabold">OWNERS / INSTRUKTUR</th>
                                    <th className="pb-3 px-4 font-extrabold">LAST MODIFIED</th>
                                    <th className="pb-3 px-4 font-extrabold">STATUS PRESENSI</th>
                                    <th className="pb-3 px-4 text-center font-extrabold">LINK</th>
                                    <th className="pb-3 px-4 text-right font-extrabold">AKSI</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100/60 text-xs font-medium text-slate-700">
                                {schedulesList.length === 0 ? (
                                    <tr>
                                        <td colSpan="6" className="py-8 text-center text-slate-400">
                                            Belum ada sesi pertemuan yang terdaftar.
                                        </td>
                                    </tr>
                                ) : (
                                    schedulesList.map((sch, idx) => {
                                        const hasAttendances = sch.attendances && sch.attendances.length > 0;
                                        const hadirCount = hasAttendances
                                            ? sch.attendances.filter((a) => a.status === 'HADIR').length
                                            : 0;
                                        const isSenbud = sch.eskul?.type === 'SENBUD';
                                        const isPramuka = sch.eskul?.type === 'PRAMUKA';
                                        
                                        // Format file icon color (Consistent Blue Theme)
                                        const iconBg = isSenbud
                                            ? 'bg-[#1a73e8]'
                                            : isPramuka
                                            ? 'bg-[#0077b6]'
                                            : hasAttendances
                                            ? 'bg-[#0284c7]'
                                            : 'bg-[#0369a1]';

                                        const fileIcon = isSenbud
                                            ? 'bi-palette-fill'
                                            : isPramuka
                                            ? 'bi-compass-fill'
                                            : hasAttendances
                                            ? 'bi-file-earmark-check-fill'
                                            : 'bi-file-earmark-text-fill';

                                        return (
                                            <tr
                                                key={sch.id}
                                                onClick={() => setSelectedRow(idx)}
                                                className={`cursor-pointer transition-colors ${
                                                    selectedRow === idx ? 'bg-[#e8f0fe]' : 'hover:bg-slate-50'
                                                }`}
                                            >
                                                {/* 1. Name */}
                                                <td className="py-3 px-4">
                                                    <div className="flex items-center gap-3">
                                                        <div className={`w-7 h-7 rounded-lg ${iconBg} text-white flex items-center justify-center text-xs shadow-2xs`}>
                                                            <i className={`bi ${fileIcon}`}></i>
                                                        </div>
                                                        <div>
                                                            <span className="font-bold text-slate-800 block">
                                                                {sch.eskul?.name || 'Kegiatan Eskul'}
                                                            </span>
                                                            <span className="text-[10px] text-slate-400 block">
                                                                {sch.location || 'Lokasi Sekolah'}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                {/* 2. Owners */}
                                                <td className="py-3 px-4">
                                                    <div className="flex items-center gap-2">
                                                        <div className="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] font-bold">
                                                            {sch.eskul?.instruktur?.name ? sch.eskul.instruktur.name[0] : 'I'}
                                                        </div>
                                                        <span className="text-slate-700 truncate max-w-[130px]">
                                                            {sch.eskul?.instruktur?.name || 'Instruktur Utama'}
                                                        </span>
                                                    </div>
                                                </td>

                                                {/* 3. Last Modified / Date */}
                                                <td className="py-3 px-4 text-slate-500 whitespace-nowrap">
                                                    {sch.activity_date}
                                                </td>

                                                {/* 4. Status Presensi */}
                                                <td className="py-3 px-4">
                                                    <span
                                                        className={`inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold ${
                                                            hasAttendances
                                                                ? 'bg-sky-50 text-[#0077b6] border border-sky-200'
                                                                : 'bg-slate-100 text-slate-500 border border-slate-200'
                                                        }`}
                                                    >
                                                        <span
                                                            className={`w-1.5 h-1.5 rounded-full ${
                                                                hasAttendances ? 'bg-[#0077b6]' : 'bg-slate-400'
                                                            }`}
                                                        ></span>
                                                        <span>
                                                            {hasAttendances
                                                                ? `${hadirCount}/${sch.attendances.length} Hadir`
                                                                : 'Belum Diabsen'}
                                                        </span>
                                                    </span>
                                                </td>

                                                {/* 5. Link Icon */}
                                                <td className="py-3 px-4 text-center">
                                                    <Link
                                                        href={`/instruktur/presensi/${sch.id}`}
                                                        title="Buka Lembar Presensi"
                                                        className="text-slate-400 hover:text-[#0077b6] transition-colors"
                                                    >
                                                        <i className="bi bi-link-45deg text-lg"></i>
                                                    </Link>
                                                </td>

                                                {/* 6. Action Button */}
                                                <td className="py-3 px-4 text-right">
                                                    <Link
                                                        href={`/instruktur/presensi/${sch.id}`}
                                                        className="px-3 py-1 rounded-lg bg-white border border-slate-200 hover:bg-[#0077b6] hover:text-white text-slate-700 text-[11px] font-bold transition-all shadow-2xs inline-flex items-center gap-1"
                                                    >
                                                        <span>Input</span>
                                                        <i className="bi bi-chevron-right text-[9px]"></i>
                                                    </Link>
                                                </td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* ============================================================== */}
                {/* 5. SECTION: RINGKASAN PERSENTASE KEHADIRAN & KETUNTASAN        */}
                {/* ============================================================== */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2">
                    
                    {/* Ringkasan Kehadiran Rata-rata */}
                    <div className="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                        <div className="space-y-1.5">
                            <div className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                RATA-RATA KEHADIRAN
                            </div>
                            <div className="text-3xl font-black text-slate-900">
                                {averageAttendanceRate}%
                            </div>
                            <div className="text-xs font-bold text-emerald-600 flex items-center gap-1">
                                <i className="bi bi-arrow-up-right"></i>
                                <span>Pencapaian Siswa Global</span>
                            </div>
                        </div>

                        {/* Circular Meter */}
                        <div className="relative w-20 h-20 flex items-center justify-center">
                            <svg className="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <path
                                    className="text-slate-100"
                                    strokeWidth="3.5"
                                    stroke="currentColor"
                                    fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                />
                                <path
                                    className="text-[#0077b6]"
                                    strokeDasharray={`${Math.min(averageAttendanceRate, 100)}, 100`}
                                    strokeWidth="3.5"
                                    strokeLinecap="round"
                                    stroke="currentColor"
                                    fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                />
                            </svg>
                            <span className="absolute text-xs font-black text-slate-800">{averageAttendanceRate}%</span>
                        </div>
                    </div>

                    {/* Ketuntasan Presensi */}
                    <div className="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
                        <div className="flex items-start justify-between">
                            <div>
                                <div className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                    KETUNTASAN PRESENSI
                                </div>
                                <div className="text-3xl font-black text-slate-900 mt-1">
                                    {completionRate}%
                                </div>
                            </div>
                            <div className="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                                <i className="bi bi-check-all"></i>
                            </div>
                        </div>

                        <div className="space-y-1.5">
                            <div className="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div className="bg-emerald-600 h-full rounded-full" style={{ width: `${completionRate}%` }}></div>
                            </div>
                            <div className="flex items-center justify-between text-[11px] font-bold text-slate-500">
                                <span>{recordedSessions} dari {totalSchedules} jadwal diabsen</span>
                                <span className="text-slate-400">Target 95%</span>
                            </div>
                        </div>
                    </div>

                    {/* Foto Dokumentasi */}
                    <div className="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
                        <div className="flex items-start justify-between">
                            <div>
                                <div className="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                    DOKUMENTASI FOTO
                                </div>
                                <div className="text-3xl font-black text-slate-900 mt-1">
                                    {totalPhotos} Foto
                                </div>
                            </div>
                            <div className="w-9 h-9 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg">
                                <i className="bi bi-camera-fill"></i>
                            </div>
                        </div>

                        <div className="flex items-center justify-between text-[11px] font-medium text-slate-500">
                            <span>Kegiatan terverifikasi pembina</span>
                            <Link href="/admin/galeri" className="text-[#0077b6] font-bold hover:underline">
                                Buka Galeri →
                            </Link>
                        </div>
                    </div>

                </div>

            </div>

            {/* MODAL INFORMASI SISTEM SIBAS */}
            {isSystemInfoOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-2.5">
                                <div className="w-9 h-9 rounded-xl bg-sky-100 text-[#0077b6] flex items-center justify-center text-lg">
                                    <i className="bi bi-shield-check"></i>
                                </div>
                                <div>
                                    <h3 className="text-base font-black text-slate-900">Informasi Sistem SIBAS</h3>
                                    <p className="text-[11px] text-slate-500">Ringkasan Status Database &amp; Modul</p>
                                </div>
                            </div>
                            <button
                                type="button"
                                onClick={() => setIsSystemInfoOpen(false)}
                                className="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div className="bg-slate-50 rounded-2xl p-4 border border-slate-100 space-y-2.5 text-xs">
                            <div className="flex justify-between">
                                <span className="text-slate-500 font-semibold">Total Akun Pengguna</span>
                                <span className="font-bold text-slate-900">{totalUsers} Akun</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500 font-semibold">Siswa Belum Punya Rayon</span>
                                <span className="font-bold text-slate-900">{incompleteData} Siswa</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500 font-semibold">Deteksi Jadwal Bentrok</span>
                                <span className="font-bold text-[#0077b6]">{clashWarnings} Siswa</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500 font-semibold">Ketuntasan Input Presensi</span>
                                <span className="font-bold text-emerald-700">{completionRate}%</span>
                            </div>
                        </div>

                        <button
                            type="button"
                            onClick={() => setIsSystemInfoOpen(false)}
                            className="w-full py-2.5 rounded-xl bg-[#0077b6] hover:bg-[#005f93] text-white text-xs font-bold transition-all"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
