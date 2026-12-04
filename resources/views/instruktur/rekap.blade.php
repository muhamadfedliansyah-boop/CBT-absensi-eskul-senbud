@extends('layouts.app')

@section('title', 'Rekap Kehadiran - ' . ($activeEskul->name ?? 'Instruktur'))

@section('content')
@php
    $safeEskuls = collect($myEskuls ?? []);
    $safeSchedules = collect($schedules ?? []);
    $safeRekap = collect($rekapData ?? []);
    $stats = $summaryStats ?? [
        'total_students' => 0,
        'total_sessions' => 0,
        'total_presensi' => 0,
        'hadir' => 0,
        'sakit' => 0,
        'izin' => 0,
        'alpa' => 0,
        'dispen' => 0,
        'attendance_percentage' => 0,
    ];
    $year = (int)date('Y');
    $month = (int)date('n');
    $academicYear = $month <= 6 ? ($year - 1) . '/' . $year : $year . '/' . ($year + 1);
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner -->
    <div class="bg-linear-to-r from-[#0077b6] via-[#005f9e] to-[#004e7c] rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-sky-950/10 relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6 print:hidden">
        <div class="space-y-2 relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/15 rounded-lg text-xs font-bold text-sky-100 backdrop-blur-md">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                <span>Rekapitulasi Presensi &amp; Evaluasi Keaktifan</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">Rekap &amp; Persentase Kehadiran Siswa</h2>
            <p class="text-xs sm:text-sm text-sky-100/90 leading-relaxed font-medium">
                Rekap absensi murid pada cabang yang Anda ampu beserta persentase kehadiran otomatis.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0 relative z-10">
            <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-white hover:bg-slate-100 text-slate-800 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-md shadow-sky-950/20">
                <i class="bi bi-printer-fill text-sky-700"></i>
                <span>Cetak Laporan / PDF</span>
            </button>
        </div>
    </div>

    <!-- Printable Header -->
    <div class="hidden print:block text-center space-y-1 pb-4 border-b border-slate-300">
        <h1 class="text-xl font-bold text-slate-900">REKAPITULASI PRESENSI EKSTRAKURIKULER &amp; SENI BUDAYA</h1>
        <h2 class="text-base font-bold text-slate-700">{{ $activeEskul->name ?? '-' }} ({{ $activeEskul->type ?? '-' }})</h2>
        <p class="text-xs text-slate-500">
            Tahun Ajaran {{ $academicYear }} • Total Siswa: {{ $stats['total_students'] }} • Total Sesi: {{ $stats['total_sessions'] }}
        </p>
    </div>

    <!-- 2. Eskul Selector & Tabs -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4 print:hidden">
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <span class="text-xs font-bold text-slate-400 mr-1">Pilih Cabang:</span>
            @foreach($safeEskuls as $eskul)
                <a href="/instruktur/rekap?eskul_id={{ $eskul->id }}" class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ (string)($activeEskul->id ?? '') === (string)$eskul->id ? 'bg-[#0077b6] text-white shadow-md shadow-sky-900/20' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <i class="{{ $eskul->type === 'SENBUD' ? 'bi bi-palette' : 'bi bi-award' }}"></i>
                    <span>{{ $eskul->name }}</span>
                </a>
            @endforeach
        </div>

        <div class="bg-slate-100 p-1 rounded-2xl flex items-center gap-1 shrink-0">
            <button type="button" onclick="switchRekapTab('summary')" id="rekapTabBtnSummary" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 bg-white text-slate-900 shadow-xs">
                <i class="bi bi-people-fill"></i>
                <span>Rekap Siswa</span>
            </button>
            <button type="button" onclick="switchRekapTab('matrix')" id="rekapTabBtnMatrix" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 text-slate-500 hover:text-slate-800">
                <i class="bi bi-grid-3x3"></i>
                <span>Matriks Pertemuan</span>
            </button>
            <button type="button" onclick="switchRekapTab('sessions')" id="rekapTabBtnSessions" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 text-slate-500 hover:text-slate-800">
                <i class="bi bi-calendar-event"></i>
                <span>Daftar Sesi</span>
            </button>
        </div>
    </div>

    <!-- 3. Overall Statistics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs col-span-2 sm:col-span-1">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Rata-Rata Kehadiran</div>
            <div class="text-2xl font-black text-emerald-600 mt-1 flex items-baseline gap-1.5">
                <span>{{ $stats['attendance_percentage'] }}%</span>
                <span class="text-[11px] font-semibold text-slate-400">Hadir</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-emerald-500 h-1.5 rounded-full transition-all" style="width: {{ min(100, $stats['attendance_percentage']) }}%"></div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Murid</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_students'] }} <span class="text-xs font-semibold text-slate-400">Siswa</span></div>
            <div class="text-[11px] text-slate-500 mt-1">{{ $stats['total_sessions'] }} Sesi Pertemuan</div>
        </div>

        <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-200/70 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Hadir (H)</div>
            <div class="text-2xl font-black text-emerald-800 mt-1">{{ $stats['hadir'] }}</div>
            <div class="text-[11px] font-semibold text-emerald-600 mt-1">
                {{ $stats['total_presensi'] > 0 ? round(($stats['hadir'] / $stats['total_presensi']) * 100) : 0 }}% dari presensi
            </div>
        </div>

        <div class="bg-sky-50/60 p-4 rounded-2xl border border-sky-200/70 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700">Sakit (S)</div>
            <div class="text-2xl font-black text-sky-800 mt-1">{{ $stats['sakit'] }}</div>
            <div class="text-[11px] font-semibold text-sky-600 mt-1">Surat Dokter</div>
        </div>

        <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200/70 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Izin / Dispen</div>
            <div class="text-2xl font-black text-amber-800 mt-1">{{ $stats['izin'] + $stats['dispen'] }}</div>
            <div class="text-[11px] font-semibold text-amber-600 mt-1">I: {{ $stats['izin'] }} • D: {{ $stats['dispen'] }}</div>
        </div>

        <div class="bg-rose-50/60 p-4 rounded-2xl border border-rose-200/70 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-rose-700">Tanpa Ket (A)</div>
            <div class="text-2xl font-black text-rose-800 mt-1">{{ $stats['alpa'] }}</div>
            <div class="text-[11px] font-semibold text-rose-600 mt-1">Perlu Tindak Lanjut</div>
        </div>
    </div>

    <!-- TAB 1: SUMMARY -->
    <div id="rekapPanelSummary" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-slate-400">Filter Kehadiran:</span>
                <button type="button" onclick="setRekapCat('all')" data-cat="all" class="rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold bg-slate-800 text-white">Semua ({{ $safeRekap->count() }})</button>
                <button type="button" onclick="setRekapCat('high')" data-cat="high" class="rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100">≥85% (Sangat Baik)</button>
                <button type="button" onclick="setRekapCat('medium')" data-cat="medium" class="rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold bg-sky-50 text-sky-700 hover:bg-sky-100">70% - 84% (Baik)</button>
                <button type="button" onclick="setRekapCat('low')" data-cat="low" class="rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 hover:bg-rose-100">&lt;70% (Perhatian)</button>
            </div>

            <div class="relative w-full sm:w-64">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="rekapSearchInput" oninput="applyRekapFilters()" placeholder="Cari siswa / NIS / rayon..." class="w-full pl-9 pr-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                        <th class="pb-3 w-10">No</th>
                        <th class="pb-3">NIS &amp; Nama Siswa</th>
                        <th class="pb-3">Rayon</th>
                        <th class="pb-3 text-center w-12 text-emerald-700">H</th>
                        <th class="pb-3 text-center w-12 text-sky-700">S</th>
                        <th class="pb-3 text-center w-12 text-amber-700">I</th>
                        <th class="pb-3 text-center w-12 text-rose-700">A</th>
                        <th class="pb-3 text-center w-12 text-purple-700">D</th>
                        <th class="pb-3 text-center">Persentase Kehadiran</th>
                        <th class="pb-3 text-center">Kategori Evaluasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($safeRekap as $idx => $row)
                        @php
                            $pct = $row['percentage'] ?? 0;
                            $cat = $pct >= 85 ? 'high' : ($pct >= 70 ? 'medium' : 'low');
                            $badgeLabel = $pct >= 85 ? 'Sangat Baik' : ($pct >= 70 ? 'Baik' : ($pct >= 50 ? 'Cukup' : 'Kurang / Perlu Bimbingan'));
                            $badgeBg = $pct >= 85 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($pct >= 70 ? 'bg-sky-50 text-sky-700 border-sky-200' : ($pct >= 50 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200'));
                            $barBg = $pct >= 85 ? 'bg-emerald-500' : ($pct >= 70 ? 'bg-sky-500' : ($pct >= 50 ? 'bg-amber-500' : 'bg-rose-500'));
                        @endphp
                        <tr class="rekap-row hover:bg-slate-50/80 transition-colors" data-cat="{{ $cat }}" data-search="{{ strtolower(($row['name'] ?? '') . ' ' . ($row['nis'] ?? '') . ' ' . ($row['rayon'] ?? '')) }}">
                            <td class="py-3 font-bold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3">
                                <div class="font-extrabold text-slate-900">{{ $row['name'] }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">NIS: {{ $row['nis'] }}</div>
                            </td>
                            <td class="py-3 text-slate-600 font-medium">{{ $row['rayon'] }}</td>
                            <td class="py-3 text-center font-bold text-emerald-700 bg-emerald-50/40 rounded-lg">{{ $row['hadir'] }}</td>
                            <td class="py-3 text-center font-bold text-sky-700 bg-sky-50/40 rounded-lg">{{ $row['sakit'] }}</td>
                            <td class="py-3 text-center font-bold text-amber-700 bg-amber-50/40 rounded-lg">{{ $row['izin'] }}</td>
                            <td class="py-3 text-center font-bold text-rose-700 bg-rose-50/40 rounded-lg">{{ $row['alpa'] }}</td>
                            <td class="py-3 text-center font-bold text-purple-700 bg-purple-50/40 rounded-lg">{{ $row['dispen'] }}</td>
                            <td class="py-3 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <div class="w-20 bg-slate-100 rounded-full h-2 overflow-hidden hidden sm:block">
                                        <div class="h-2 rounded-full {{ $barBg }}" style="width: {{ min(100, $pct) }}%"></div>
                                    </div>
                                    <span class="font-black text-slate-900 font-mono">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold border {{ $badgeBg }}">{{ $badgeLabel }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-400">Belum ada data siswa pada cabang ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: MATRIX -->
    <div id="rekapPanelMatrix" class="hidden bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Matriks Presensi per Pertemuan ({{ $safeSchedules->count() }} Sesi)</h3>
                <p class="text-xs text-slate-400">Keterangan: H (Hadir), S (Sakit), I (Izin), A (Alpa), D (Dispensasi)</p>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-bold">
                <span class="px-2 py-0.5 bg-emerald-500 text-white rounded">H = Hadir</span>
                <span class="px-2 py-0.5 bg-sky-500 text-white rounded">S = Sakit</span>
                <span class="px-2 py-0.5 bg-amber-500 text-white rounded">I = Izin</span>
                <span class="px-2 py-0.5 bg-rose-500 text-white rounded">A = Alpa</span>
                <span class="px-2 py-0.5 bg-purple-500 text-white rounded">D = Dispen</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                        <th class="pb-3 w-8 sticky left-0 bg-white">No</th>
                        <th class="pb-3 min-w-44 sticky left-8 bg-white">Siswa</th>
                        <th class="pb-3 min-w-24">Rayon</th>
                        @foreach($safeSchedules as $i => $sch)
                            <th class="pb-3 text-center min-w-16 px-1">
                                <div class="font-mono text-slate-700">P-{{ $i + 1 }}</div>
                                <div class="text-[9px] text-slate-400 font-normal">{{ substr($sch->activity_date ?? '', 5) }}</div>
                            </th>
                        @endforeach
                        <th class="pb-3 text-center min-w-20">% Hadir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($safeRekap as $idx => $row)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-2.5 font-bold text-slate-400 sticky left-0 bg-white">{{ $idx + 1 }}</td>
                            <td class="py-2.5 font-extrabold text-slate-900 sticky left-8 bg-white truncate">{{ $row['name'] }}</td>
                            <td class="py-2.5 text-slate-500 text-[11px]">{{ $row['rayon'] }}</td>
                            @foreach($safeSchedules as $sch)
                                @php
                                    $st = $row['session_statuses'][$sch->id] ?? '-';
                                    $initial = $st !== '-' ? substr($st, 0, 1) : '-';
                                    $stColor = match($st) {
                                        'HADIR' => 'bg-emerald-500 text-white',
                                        'SAKIT' => 'bg-sky-500 text-white',
                                        'IZIN' => 'bg-amber-500 text-white',
                                        'ALPA' => 'bg-rose-500 text-white',
                                        'DISPEN' => 'bg-purple-500 text-white',
                                        default => 'bg-slate-200 text-slate-400',
                                    };
                                @endphp
                                <td class="py-2.5 text-center px-1">
                                    <span class="inline-block w-6 h-6 rounded-md text-[10px] font-black leading-6 text-center {{ $stColor }}" title="Pertemuan {{ $sch->activity_date }}: {{ $st }}">{{ $initial }}</span>
                                </td>
                            @endforeach
                            <td class="py-2.5 text-center font-black text-slate-900 font-mono">{{ $row['percentage'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: SESSIONS -->
    <div id="rekapPanelSessions" class="hidden bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-extrabold text-slate-900">Riwayat Sesi &amp; Presensi Pertemuan</h3>
            <span class="text-xs font-bold text-sky-700 bg-sky-50 px-3 py-1 rounded-full">{{ $safeSchedules->count() }} Sesi Terjadwal</span>
        </div>

        <div class="space-y-3">
            @foreach($safeSchedules as $i => $sch)
                @php
                    $att = $sch->attendances ?? collect();
                    $hadir = $att->where('status', 'HADIR')->count();
                    $sakit = $att->where('status', 'SAKIT')->count();
                    $izin = $att->where('status', 'IZIN')->count();
                    $alpa = $att->where('status', 'ALPA')->count();
                    $dispen = $att->where('status', 'DISPEN')->count();
                    $total = $att->count();
                    $pct = $total > 0 ? round(($hadir / $total) * 100) : 0;
                    $isActiveSession = auth()->user()?->hasRole(['admin']) || $sch->isActiveForInstructor();
                @endphp
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-[#0077b6] text-white flex flex-col items-center justify-center font-black shrink-0 shadow-xs">
                            <span class="text-[9px] uppercase opacity-75">Sesi</span>
                            <span class="text-sm">{{ $i + 1 }}</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 font-extrabold text-sm text-slate-900">
                                <span>{{ $sch->activity_date }}</span>
                                <span class="text-slate-400 font-normal">•</span>
                                <span class="text-slate-600 font-semibold text-xs">{{ $sch->start_time }} - {{ $sch->end_time }} ({{ $sch->location ?? $sch->room_number ?? 'Ruang Standar' }})</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $sch->material_text ?: 'Topik / materi belum dicantumkan' }}</p>
                            <div class="flex items-center gap-2 mt-1.5 text-[11px] text-slate-600 font-medium">
                                <span class="text-emerald-700 font-bold">Hadir: {{ $hadir }}</span> •
                                <span class="text-sky-700">Sakit: {{ $sakit }}</span> •
                                <span class="text-amber-700">Izin: {{ $izin }}</span> •
                                <span class="text-rose-700 font-bold">Alpa: {{ $alpa }}</span> •
                                <span class="text-purple-700">Dispen: {{ $dispen }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between md:justify-end gap-3 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-200">
                        <div class="text-right">
                            <div class="text-base font-black text-emerald-700 font-mono">{{ $pct }}%</div>
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Kehadiran Sesi</div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            @if($isActiveSession)
                                <a href="/instruktur/presensi/{{ $sch->id }}" class="px-3 py-1.5 bg-[#0077b6] hover:bg-[#005f93] text-white font-bold rounded-xl text-xs transition-colors shadow-xs">Presensi</a>
                                <a href="/instruktur/jadwal/materi/{{ $sch->id }}" class="p-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs transition-colors" title="Materi &amp; Foto">
                                    <i class="bi bi-file-earmark-image"></i>
                                </a>
                            @else
                                <a href="/riwayat-pertemuan/{{ $sch->id }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold rounded-xl text-xs transition-colors flex items-center gap-1">
                                    <i class="bi bi-eye"></i> Lihat Riwayat
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    let currentRekapCat = 'all';

    function switchRekapTab(tab) {
        ['summary', 'matrix', 'sessions'].forEach(t => {
            const panel = document.getElementById('rekapPanel' + t.charAt(0).toUpperCase() + t.slice(1));
            const btn = document.getElementById('rekapTabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
            if (t === tab) {
                panel.classList.remove('hidden');
                btn.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 bg-white text-slate-900 shadow-xs';
            } else {
                panel.classList.add('hidden');
                btn.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 text-slate-500 hover:text-slate-800';
            }
        });
    }

    function setRekapCat(cat) {
        currentRekapCat = cat;
        document.querySelectorAll('.rekap-cat-btn').forEach(btn => {
            const c = btn.dataset.cat;
            const active = c === cat;
            if (c === 'all') btn.className = 'rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold ' + (active ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
            if (c === 'high') btn.className = 'rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold ' + (active ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100');
            if (c === 'medium') btn.className = 'rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold ' + (active ? 'bg-sky-600 text-white' : 'bg-sky-50 text-sky-700 hover:bg-sky-100');
            if (c === 'low') btn.className = 'rekap-cat-btn px-3 py-1 rounded-xl text-xs font-bold ' + (active ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100');
        });
        applyRekapFilters();
    }

    function applyRekapFilters() {
        const q = document.getElementById('rekapSearchInput').value.toLowerCase().trim();
        document.querySelectorAll('.rekap-row').forEach(row => {
            const matchCat = currentRekapCat === 'all' || row.dataset.cat === currentRekapCat;
            const matchQ = !q || row.dataset.search.includes(q);
            row.classList.toggle('hidden', !(matchCat && matchQ));
        });
    }
</script>
@endsection
