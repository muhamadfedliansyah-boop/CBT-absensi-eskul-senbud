import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function PSDashboard({
    myRayons = [],
    totalStudents = 0,
    attendanceRate = 0,
    zeroAlpaCount = 0,
    actionNeededCount = 0,
    alpaCases = [],
    rayonSchedules = [],
    weeklyTrend = [],
    studentsList = [],
    rayonStats = {
        recordedWeeks: 0,
        totalWeeks: 9,
        cumulativeHadir: 0,
        totalIzinSakitDispen: 0,
        totalAlpa: 0,
        recentWeekDelta: null,
        semesterLabel: 'Semester Berjalan',
    },
}) {
    const rayonName = myRayons.length > 0 ? myRayons.map(r => r.name).join(', ') : 'Rayon Saya';
    const today = new Date();
    const todayStr = today.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short' });

    const [isBroadcastOpen, setIsBroadcastOpen] = useState(false);
    const [selectedStudentId, setSelectedStudentId] = useState(
        alpaCases[0]?.student?.id || studentsList[0]?.id || ''
    );
    const [parentPhone, setParentPhone] = useState('');
    const [copiedMsg, setCopiedMsg] = useState(false);

    // Kategori kehadiran dinamis berdasarkan rata-rata kehadiran
    const rateCategory = attendanceRate >= 90
        ? { label: 'Sangat Baik', color: 'text-emerald-700' }
        : attendanceRate >= 75
        ? { label: 'Baik', color: 'text-sky-700' }
        : attendanceRate > 0
        ? { label: 'Perlu Perhatian', color: 'text-amber-700' }
        : { label: 'Belum Ada Data', color: 'text-slate-500' };

    const activeTrend = weeklyTrend.length > 0
        ? weeklyTrend
        : Array.from({ length: 9 }, (_, i) => ({ week: `M${i + 1}`, rate: 0, pending: true }));

    const selectedStudent = studentsList.find(s => String(s.id) === String(selectedStudentId)) || studentsList[0];
    const studentAlpaItems = selectedStudent
        ? alpaCases.filter(a => String(a.student_id) === String(selectedStudent.id))
        : [];
    const defaultBroadcastMsg = selectedStudent
        ? `Assalamu'alaikum Wr. Wb. Bapak/Ibu Orang Tua/Wali dari ${selectedStudent.name} (NIS: ${selectedStudent.nis}, ${selectedStudent.rayon}).\n\nKami selaku Pembimbing Siswa (PS) ${rayonName} menyampaikan laporan presensi ekstrakurikuler & seni budaya:\n`
            + (studentAlpaItems.length > 0
                ? `- Tercatat ${studentAlpaItems.length} kali tidak hadir tanpa keterangan (ALPA), terakhir pada ${studentAlpaItems[0]?.schedule?.eskul?.name || 'kegiatan eskul'} (${studentAlpaItems[0]?.schedule?.activity_date || '-'}).\n`
                : `- Kehadiran siswa terpantau baik (${attendanceRate}% rata-rata rayon).\n`)
            + `Mohon konfirmasi dan bimbingan dari Bapak/Ibu di rumah. Terima kasih.`
        : `Assalamu'alaikum Wr. Wb. Laporan kehadiran ekstrakurikuler siswa Rayon ${rayonName}.`;

    const [broadcastMessage, setBroadcastMessage] = useState(defaultBroadcastMsg);

    const handleSelectStudent = (id) => {
        setSelectedStudentId(id);
        const st = studentsList.find(s => String(s.id) === String(id));
        if (!st) return;
        const stAlpa = alpaCases.filter(a => String(a.student_id) === String(st.id));
        setBroadcastMessage(
            `Assalamu'alaikum Wr. Wb. Bapak/Ibu Orang Tua/Wali dari ${st.name} (NIS: ${st.nis}, ${st.rayon}).\n\nKami selaku Pembimbing Siswa (PS) ${rayonName} menyampaikan laporan presensi ekstrakurikuler & seni budaya:\n`
            + (stAlpa.length > 0
                ? `- Tercatat ${stAlpa.length} kali tidak hadir tanpa keterangan (ALPA), terakhir pada ${stAlpa[0]?.schedule?.eskul?.name || 'kegiatan eskul'} (${stAlpa[0]?.schedule?.activity_date || '-'}).\n`
                : `- Kehadiran siswa terpantau baik.\n`)
            + `Mohon konfirmasi dan bimbingan dari Bapak/Ibu di rumah. Terima kasih.`
        );
    };

    const normalizePhone = (raw) => {
        const digits = String(raw || '').replace(/\D/g, '');
        if (!digits) return '';
        if (digits.startsWith('0')) return '62' + digits.slice(1);
        return digits;
    };

    const handleCopyMessage = async () => {
        try {
            await navigator.clipboard.writeText(broadcastMessage);
            setCopiedMsg(true);
            setTimeout(() => setCopiedMsg(false), 2000);
        } catch {
            // fallback noop
        }
    };

    return (
        <AuthenticatedLayout>
            <Head title={`Dashboard Pembimbing Siswa - ${rayonName}`} />

            <div className="space-y-6">

                {/* 1. BREADCRUMBS & PAGE HEADER */}
                <div className="space-y-2">
                    <div className="flex items-center gap-2 text-xs font-semibold text-slate-400">
                        <span>Kesiswaan</span>
                        <i className="bi bi-chevron-right text-[10px]"></i>
                        <span>Pembimbing Siswa (PS)</span>
                        <i className="bi bi-chevron-right text-[10px]"></i>
                        <span className="text-slate-800 font-bold">Dashboard Ringkasan</span>
                    </div>

                    <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pt-1">
                        <div>
                            <div className="flex items-center gap-3">
                                <h1 className="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
                                    Dashboard Pembimbing Siswa — {rayonName}
                                </h1>
                                <span className="px-3 py-1 bg-sky-100/80 text-sky-800 text-[11px] font-extrabold rounded-full shrink-0">
                                    {rayonStats.semesterLabel}
                                </span>
                            </div>
                            <p className="text-xs sm:text-sm text-slate-500 max-w-4xl mt-1 font-medium leading-relaxed">
                                Pusat kendali dan monitoring terpadu kehadiran <strong>{totalStudents}</strong> siswa binaan {rayonName} pada seluruh kegiatan ekstrakurikuler dan seni budaya.
                            </p>
                        </div>

                        {/* Top Action Buttons */}
                        <div className="flex flex-wrap items-center gap-2.5 shrink-0">
                            <Link
                                href="/ps/dispensasi"
                                className="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-sky-900/15 active:scale-95"
                            >
                                <i className="bi bi-plus-lg font-black"></i>
                                <span>Ajukan Dispensasi Siswa</span>
                            </Link>

                            <a
                                href="/ps/export"
                                className="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold transition-all shadow-2xs active:scale-95"
                            >
                                <i className="bi bi-download"></i>
                                <span>Unduh Rekap (.xlsx)</span>
                            </a>

                            <button
                                type="button"
                                onClick={() => {
                                    setBroadcastMessage(defaultBroadcastMsg);
                                    setIsBroadcastOpen(true);
                                }}
                                className="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm active:scale-95"
                            >
                                <i className="bi bi-whatsapp"></i>
                                <span>Broadcast Ortu</span>
                            </button>
                        </div>
                    </div>
                </div>

                {/* 2. FOUR KPI STAT CARDS */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    {/* Card 1: Total Siswa Binaan */}
                    <div className="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
                        <div className="flex items-start justify-between">
                            <div className="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                TOTAL SISWA BINAAN
                            </div>
                            <div className="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg shrink-0">
                                <i className="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <div>
                            <div className="text-3xl font-black text-slate-900 leading-none">
                                {totalStudents} <span className="text-xs font-bold text-slate-400 font-sans">Siswa Aktif</span>
                            </div>
                            <div className="text-xs font-bold text-emerald-600 mt-2 flex items-center gap-1.5">
                                <span className="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span>100% Terdaftar Eskul/Senbud</span>
                            </div>
                        </div>
                    </div>

                    {/* Card 2: Rata-Rata Kehadiran Rayon */}
                    <div className="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
                        <div className="flex items-start justify-between">
                            <div className="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                RATA-RATA KEHADIRAN RAYON
                            </div>
                            <div className="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                                <i className="bi bi-graph-up-arrow"></i>
                            </div>
                        </div>
                        <div>
                            <div className="text-3xl font-black text-slate-900 leading-none flex items-baseline gap-2">
                                <span>{attendanceRate}%</span>
                                {rayonStats.recentWeekDelta !== null && (
                                    <span className={`text-xs font-bold ${rayonStats.recentWeekDelta >= 0 ? 'text-emerald-600' : 'text-rose-600'}`}>
                                        {rayonStats.recentWeekDelta >= 0 ? `+${rayonStats.recentWeekDelta}%` : `${rayonStats.recentWeekDelta}%`} vs pekan lalu
                                    </span>
                                )}
                            </div>
                            <div className="text-xs font-semibold text-slate-400 mt-2">
                                Kategori: <strong className={`${rateCategory.color} font-bold`}>{rateCategory.label}</strong> • Target: ≥ 90%
                            </div>
                        </div>
                    </div>

                    {/* Card 3: Siswa Nir-Alpa (Disiplin Penuh) */}
                    <div className="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
                        <div className="flex items-start justify-between">
                            <div className="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                SISWA NIR-ALPA (DISIPLIN PENUH)
                            </div>
                            <div className="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg shrink-0">
                                <i className="bi bi-shield-check"></i>
                            </div>
                        </div>
                        <div>
                            <div className="text-3xl font-black text-slate-900 leading-none">
                                {zeroAlpaCount} <span className="text-sm font-bold text-slate-400 font-sans">/ {totalStudents} Siswa</span>
                            </div>
                            <div className="flex items-center justify-between text-xs font-semibold text-slate-500 mt-2">
                                <span>{totalStudents > 0 ? Math.round((zeroAlpaCount / totalStudents) * 100) : 0}% Disiplin Sempurna</span>
                                <span className="px-2 py-0.5 bg-sky-100 text-sky-800 rounded-md font-bold text-[10px]">Zero Alpa</span>
                            </div>
                        </div>
                    </div>

                    {/* Card 4: Perlu Tindak Lanjut */}
                    <div className="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
                        <div className="flex items-start justify-between">
                            <div className="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                PERLU TINDAK LANJUT
                            </div>
                            <div className="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0">
                                <i className="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div>
                            <div className="text-3xl font-black text-rose-600 leading-none">
                                {actionNeededCount} <span className="text-xs font-bold text-slate-400 font-sans">Kasus Alpa Terdata</span>
                            </div>
                            <div className="flex items-center justify-between text-xs font-bold text-slate-500 mt-2">
                                <span>{rayonStats.totalIzinSakitDispen} Izin / Dispen Tercatat</span>
                                <Link href="/ps/rayon" className="text-rose-600 hover:text-rose-800 underline">
                                    Buka Detail →
                                </Link>
                            </div>
                        </div>
                    </div>

                </div>

                {/* 3. TWO COLUMNS LAYOUT: LEFT (60%) & RIGHT (40%) */}
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    
                    {/* ========================================================= */}
                    {/* LEFT COLUMN: KASUS ALPA & TREN KEHADIRAN (7 Cols)         */}
                    {/* ========================================================= */}
                    <div className="lg:col-span-7 space-y-6">

                        {/* Card 1: Peringatan Cepat Kasus Alpa & Butuh Bimbingan */}
                        <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-2">
                                    <div className="w-2 h-5 bg-rose-500 rounded-full"></div>
                                    <h3 className="text-sm font-black text-slate-900">
                                        Peringatan Cepat Kasus Alpa & Butuh Bimbingan
                                    </h3>
                                </div>
                                <span className="px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-[10px] font-extrabold">
                                    {actionNeededCount} Kasus Terdata
                                </span>
                            </div>
                            <p className="text-xs text-slate-400 font-medium -mt-2">
                                Siswa rayon yang tercatat absen tanpa keterangan pada kegiatan ekstrakurikuler &amp; seni budaya
                            </p>

                            {/* Cases List */}
                            <div className="space-y-3.5 pt-1">
                                {alpaCases.length === 0 ? (
                                    <div className="py-8 text-center">
                                        <i className="bi bi-check-circle-fill text-emerald-500 text-2xl"></i>
                                        <p className="text-xs font-bold text-slate-500 mt-2">Tidak ada kasus alpa saat ini. Semua siswa rayon hadir dengan keterangan.</p>
                                    </div>
                                ) : (
                                    alpaCases.map((atd, idx) => {
                                        const student = atd.student;
                                        const initials = (student?.name || '??').split(' ').slice(0,2).map(w=>w[0]).join('');
                                        return (
                                            <div key={idx} className="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 space-y-3 hover:bg-slate-50 transition-colors">
                                                <div className="flex items-start justify-between gap-3">
                                                    <div className="flex items-center gap-3">
                                                        <div className="w-10 h-10 rounded-full bg-[#0077b6] text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                                            {initials}
                                                        </div>
                                                        <div>
                                                            <div className="flex items-center gap-2">
                                                                <span className="font-extrabold text-xs text-slate-900">{student?.name || '—'}</span>
                                                                <span className="text-[10px] font-semibold text-slate-400">• {student?.rayon?.name || '—'}</span>
                                                            </div>
                                                            <div className="inline-flex items-center gap-1 text-[10px] font-extrabold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md mt-0.5">
                                                                Alpa {atd.schedule?.eskul?.name || ''}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <span className="text-[10px] font-extrabold text-slate-400">{atd.created_at?.split('T')[0] || ''}</span>
                                                </div>
                                            </div>
                                        );
                                    })
                                )}
                            </div>
                        </div>

                        {/* Card 2: Tren Kehadiran Rayon (9 Pekan Berjalan) */}
                        <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <h3 className="text-sm font-black text-slate-900">
                                        Tren Kehadiran Rayon (9 Pekan Berjalan)
                                    </h3>
                                    <p className="text-xs text-slate-400 font-medium">
                                        Monitoring stabilitas partisipasi ekstrakurikuler & sangga pramuka
                                    </p>
                                </div>
                                <div className="flex items-center gap-3 text-[11px] font-bold">
                                    <span className="flex items-center gap-1.5"><span className="w-2.5 h-2.5 rounded-sm bg-[#0077b6]"></span> % Hadir</span>
                                    <span className="flex items-center gap-1.5"><span className="w-2.5 h-2.5 rounded-sm bg-amber-500"></span> Izin/Sakit</span>
                                    <span className="flex items-center gap-1.5"><span className="w-2.5 h-2.5 rounded-sm bg-rose-500"></span> Alpa</span>
                                </div>
                            </div>

                            {/* 9 Weeks Bar Chart Display */}
                            <div className="bg-slate-50/60 rounded-2xl p-5 border border-slate-100">
                                <div className="grid grid-cols-9 gap-2 items-end h-44 pb-2 border-b border-slate-200">
                                    {activeTrend.map((item, idx) => (
                                        <div key={idx} className="flex flex-col items-center gap-1.5 h-full justify-end group" title={item.date ? `${item.date}: ${item.rate}% hadir` : 'Belum terlaksana'}>
                                            {!item.pending && (
                                                <span className="text-[10px] font-extrabold text-slate-700">
                                                    {item.rate}%
                                                </span>
                                            )}
                                            <div
                                                className={`w-full rounded-t-lg transition-all duration-300 ${
                                                    item.pending
                                                        ? 'h-2 bg-slate-200/60 border border-dashed border-slate-300'
                                                        : `${item.active ? 'bg-emerald-600' : 'bg-[#0077b6]'} shadow-sm group-hover:opacity-90`
                                                }`}
                                                style={{ height: !item.pending ? `${Math.max((item.rate / 100) * 110, 8)}px` : '8px' }}
                                            ></div>
                                            <span className={`text-[10px] font-extrabold ${item.active ? 'text-emerald-700' : 'text-slate-500'}`}>
                                                {item.week}{item.active ? '*' : ''}
                                            </span>
                                        </div>
                                    ))}
                                </div>

                                {/* 4 Bottom Sub-Stats */}
                                <div className="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-center">
                                    <div className="p-2.5 rounded-xl bg-white border border-slate-100">
                                        <div className="text-[10px] font-bold text-slate-400 uppercase">Sesi Terlaksana</div>
                                        <div className="text-sm font-black text-slate-900 mt-0.5">{rayonStats.recordedWeeks} dari {rayonStats.totalWeeks} Pekan</div>
                                    </div>
                                    <div className="p-2.5 rounded-xl bg-white border border-slate-100">
                                        <div className="text-[10px] font-bold text-slate-400 uppercase">Kehadiran Kumulatif</div>
                                        <div className="text-sm font-black text-emerald-600 mt-0.5">{rayonStats.cumulativeHadir} Siswa-Sesi</div>
                                    </div>
                                    <div className="p-2.5 rounded-xl bg-white border border-slate-100">
                                        <div className="text-[10px] font-bold text-slate-400 uppercase">Total Izin / Disp.</div>
                                        <div className="text-sm font-black text-amber-600 mt-0.5">{rayonStats.totalIzinSakitDispen} Berkas Sah</div>
                                    </div>
                                    <div className="p-2.5 rounded-xl bg-white border border-slate-100">
                                        <div className="text-[10px] font-bold text-slate-400 uppercase">Total Alpa Rayon</div>
                                        <div className="text-sm font-black text-rose-600 mt-0.5">{rayonStats.totalAlpa} Pelanggaran</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    {/* ========================================================= */}
                    {/* RIGHT COLUMN: JADWAL ANAK RAYON & AGENDA PS (5 Cols)      */}
                    {/* ========================================================= */}
                    <div className="lg:col-span-5 space-y-6">

                        {/* Card 1: Jadwal Anak Rayon */}
                        <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-2">
                                    <i className="bi bi-calendar3-event-fill text-[#0077b6]"></i>
                                    <h3 className="text-sm font-black text-slate-900">Jadwal Anak Rayon</h3>
                                </div>
                                <span className="px-3 py-1 bg-sky-100/70 text-sky-800 rounded-full text-[10px] font-extrabold">
                                    {todayStr}
                                </span>
                            </div>

                            {/* Schedule Items List */}
                            <div className="space-y-3">
                                {rayonSchedules.length === 0 ? (
                                    <div className="py-8 text-center">
                                        <i className="bi bi-calendar2-x text-slate-300 text-2xl"></i>
                                        <p className="text-xs font-bold text-slate-400 mt-2">Belum ada jadwal kegiatan untuk siswa rayon ini.</p>
                                    </div>
                                ) : (
                                    rayonSchedules.map(sch => (
                                        <div key={sch.id} className="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1 hover:border-sky-300 transition-colors">
                                            <div className="flex items-center justify-between text-xs font-black">
                                                <span className="text-[#0077b6]">{sch.activity_date}</span>
                                                <span className="text-slate-500 font-bold">{sch.eskul?.type || ''}</span>
                                            </div>
                                            <div className="font-extrabold text-sm text-slate-900">{sch.eskul?.name || '—'}</div>
                                            <div className="text-[11px] text-slate-400 font-medium flex items-center justify-between">
                                                <span>{sch.location || 'Lokasi belum ditentukan'}</span>
                                                <span>{sch.eskul?.instruktur?.name || 'Instruktur belum ditentukan'}</span>
                                            </div>
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>

                        {/* Card 2: Ringkasan Kasus Alpa */}
                        <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-2">
                                    <i className="bi bi-exclamation-circle-fill text-rose-500 text-lg"></i>
                                    <h3 className="text-sm font-black text-slate-900">Ringkasan Kasus Alpa</h3>
                                </div>
                            </div>

                            <div className="space-y-3 pt-1">
                                <div className="flex items-center justify-between px-4 py-3 bg-rose-50 rounded-2xl border border-rose-200">
                                    <span className="text-xs font-bold text-rose-800">Total Kasus Alpa</span>
                                    <span className="text-lg font-black text-rose-700">{actionNeededCount}</span>
                                </div>
                                <div className="flex items-center justify-between px-4 py-3 bg-emerald-50 rounded-2xl border border-emerald-200">
                                    <span className="text-xs font-bold text-emerald-800">Siswa Nir-Alpa</span>
                                    <span className="text-lg font-black text-emerald-700">{zeroAlpaCount}</span>
                                </div>
                                <div className="flex items-center justify-between px-4 py-3 bg-sky-50 rounded-2xl border border-sky-200">
                                    <span className="text-xs font-bold text-sky-800">Total Siswa Rayon</span>
                                    <span className="text-lg font-black text-sky-700">{totalStudents}</span>
                                </div>
                                <Link href="/ps/dispensasi" className="block text-center text-xs font-bold text-sky-600 hover:text-sky-800 pt-2">
                                    Ajukan Dispensasi / Izin →
                                </Link>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {/* MODAL BROADCAST WHATSAPP ORANG TUA */}
            {isBroadcastOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-2.5">
                                <div className="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">
                                    <i className="bi bi-whatsapp"></i>
                                </div>
                                <div>
                                    <h3 className="text-base font-black text-slate-900">Kirim Pemberitahuan Orang Tua</h3>
                                    <p className="text-[11px] text-slate-500">Rayon {rayonName}</p>
                                </div>
                            </div>
                            <button
                                type="button"
                                onClick={() => setIsBroadcastOpen(false)}
                                className="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div className="space-y-3 text-xs">
                            <div>
                                <label className="block font-bold text-slate-700 mb-1">Pilih Siswa Binaan</label>
                                <select
                                    value={selectedStudentId}
                                    onChange={(e) => handleSelectStudent(e.target.value)}
                                    className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:outline-none focus:border-[#0077b6]"
                                >
                                    {studentsList.length === 0 ? (
                                        <option value="">Belum ada data siswa di rayon ini</option>
                                    ) : (
                                        studentsList.map((st) => (
                                            <option key={st.id} value={st.id}>
                                                {st.name} ({st.nis}) — {st.rayon}
                                            </option>
                                        ))
                                    )}
                                </select>
                            </div>

                            <div>
                                <label className="block font-bold text-slate-700 mb-1">Nomor WhatsApp Orang Tua / Wali</label>
                                <input
                                    type="tel"
                                    value={parentPhone}
                                    onChange={(e) => setParentPhone(e.target.value)}
                                    placeholder="Contoh: 081234567890"
                                    className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:outline-none focus:border-[#0077b6]"
                                />
                            </div>

                            <div>
                                <label className="block font-bold text-slate-700 mb-1">Isi Pesan Laporan</label>
                                <textarea
                                    rows="5"
                                    value={broadcastMessage}
                                    onChange={(e) => setBroadcastMessage(e.target.value)}
                                    className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-medium text-slate-700 focus:outline-none focus:border-[#0077b6]"
                                />
                            </div>
                        </div>

                        <div className="flex flex-wrap items-center justify-end gap-2 pt-2">
                            <button
                                type="button"
                                onClick={handleCopyMessage}
                                className="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all"
                            >
                                <i className="bi bi-clipboard mr-1.5"></i>
                                {copiedMsg ? 'Tersalin!' : 'Salin Pesan'}
                            </button>
                            <a
                                href={`https://wa.me/${normalizePhone(parentPhone)}?text=${encodeURIComponent(broadcastMessage)}`}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all inline-flex items-center gap-1.5 shadow-sm"
                            >
                                <i className="bi bi-whatsapp"></i>
                                <span>Buka WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
