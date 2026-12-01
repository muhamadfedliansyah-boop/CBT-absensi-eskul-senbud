@extends('layouts.app')

@section('title', 'Dashboard Utama - Administrator SIBAS')

@section('content')
@php
    $todayStr = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');
    $plusBadge = $totalEskuls > 3 ? ($totalEskuls - 3) : 1;
@endphp

<div class="space-y-8 max-w-7xl">
    <!-- 1. TOP HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-800">Dashboard Utama</h1>
            <div class="w-9 h-9 rounded-xl bg-[#0077b6] text-white flex items-center justify-center text-lg shadow-sm">
                <i class="bi bi-folder-fill"></i>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-slate-600 text-xs font-bold shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Tahun Ajaran 2026/2027 • Semester Ganjil</span>
            </div>

            <div class="flex items-center gap-1 bg-[#eef2f6] p-1 rounded-xl">
                <button type="button" id="admin-view-toggle" title="Ubah ke Tampilan Daftar Ringkas" class="w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all font-bold bg-white text-[#0077b6] shadow-2xs">
                    <i id="admin-view-icon" class="bi bi-grid-fill"></i>
                </button>
                <button type="button" onclick="document.getElementById('admin-sysinfo-modal').classList.remove('hidden'); document.getElementById('admin-sysinfo-modal').classList.add('flex');" title="Informasi Sistem" class="w-8 h-8 rounded-lg text-slate-500 hover:text-[#0077b6] hover:bg-white flex items-center justify-center text-sm transition-colors">
                    <i class="bi bi-info-circle"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. QUICK ACCESS (4 FOLDER CARDS WITH HOVER SWAP) -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xs sm:text-sm font-extrabold text-slate-800 uppercase tracking-wider">QUICK ACCESS</h2>
            <span class="text-[11px] font-semibold text-slate-400">4 Modul Terpusat</span>
        </div>

        <div id="admin-quick-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @php
                $folderCards = [
                    ['key' => 'eskul', 'href' => '/admin/eskul', 'title' => 'Ekstrakurikuler & Senbud', 'sub' => $totalEskuls . ' Cabang Aktif', 'kicker' => 'FOLDER', 'badges' => ['P1','P2','P3'], 'plus' => '+' . $plusBadge, 'defaultBlue' => true],
                    ['key' => 'siswa', 'href' => '/admin/students', 'title' => 'Data Siswa & Rayon', 'sub' => $totalStudents . ' Siswa Terdaftar', 'kicker' => 'FOLDER', 'badges' => ['PS','SW','RY'], 'plus' => null, 'defaultBlue' => false],
                    ['key' => 'jadwal', 'href' => '/admin/schedules', 'title' => 'Jadwal & Alokasi Ruangan', 'sub' => $totalSchedules . ' Sesi Terjadwal', 'kicker' => 'FOLDER', 'badges' => ['JD','RG'], 'plus' => null, 'defaultBlue' => false],
                    ['key' => 'rekap', 'href' => '/admin/rekapitulasi', 'title' => 'Rekapitulasi Presensi Mingguan', 'sub' => $recordedSessions . ' Sesi Diabsen', 'kicker' => 'TERAKHIR DIPERBARUI', 'dateStr' => $todayStr, 'isRekap' => true, 'defaultBlue' => false],
                ];
            @endphp

            @foreach($folderCards as $fc)
                <div class="admin-folder-card relative pt-4" data-key="{{ $fc['key'] }}" data-default-blue="{{ $fc['defaultBlue'] ? '1' : '0' }}" style="transform: {{ $fc['defaultBlue'] ? 'scale(1.03)' : 'scale(1)' }}; transition: transform 0.3s cubic-bezier(0.4,0,0.2,1); z-index: {{ $fc['defaultBlue'] ? 2 : 1 }};">
                    <div class="folder-tab absolute top-0 left-0 w-32 h-6 rounded-t-2xl z-0 transition-all duration-300" style="background-color: {{ $fc['defaultBlue'] ? '#0077b6' : '#edf1f7' }};"></div>
                    <a href="{{ $fc['href'] }}" class="folder-body relative z-10 block rounded-2xl rounded-tl-none p-5 h-38 flex flex-col justify-between transition-all duration-300" style="background-color: {{ $fc['defaultBlue'] ? '#0077b6' : '#edf1f7' }}; color: {{ $fc['defaultBlue'] ? 'white' : '#1e293b' }}; box-shadow: {{ $fc['defaultBlue'] ? '0 8px 24px rgba(0,119,182,0.30)' : '0 1px 3px rgba(15,23,42,0.06)' }};">
                        @if(empty($fc['isRekap']))
                            <div class="space-y-2">
                                <div class="folder-shared text-[10px] font-black uppercase tracking-wider transition-colors duration-300" style="color: {{ $fc['defaultBlue'] ? '#bae6fd' : '#64748b' }};">SHARED WITH</div>
                                <div class="flex items-center -space-x-1.5">
                                    @foreach($fc['badges'] as $b)
                                        <div class="folder-avatar w-6 h-6 rounded-full border-2 flex items-center justify-center text-[9px] font-bold transition-all duration-300" style="background-color: {{ $fc['defaultBlue'] ? 'rgba(255,255,255,0.25)' : '#dbeafe' }}; color: {{ $fc['defaultBlue'] ? 'white' : '#0077b6' }}; border-color: {{ $fc['defaultBlue'] ? '#0077b6' : '#edf1f7' }};">
                                            @if($fc['key'] === 'eskul')<i class="bi bi-person-fill"></i>@else{{ $b }}@endif
                                        </div>
                                    @endforeach
                                    @if(!empty($fc['plus']))
                                        <div class="folder-plus w-6 h-6 rounded-full border-2 flex items-center justify-center text-[9px] font-black transition-all duration-300" style="background-color: {{ $fc['defaultBlue'] ? 'white' : '#0077b6' }}; color: {{ $fc['defaultBlue'] ? '#0077b6' : 'white' }}; border-color: {{ $fc['defaultBlue'] ? '#0077b6' : '#edf1f7' }};">
                                            {{ $fc['plus'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <div class="folder-kicker text-[10px] font-bold uppercase tracking-wider transition-colors duration-300" style="color: {{ $fc['defaultBlue'] ? '#bae6fd' : '#94a3b8' }};">{{ $fc['kicker'] }}</div>
                                <div class="folder-title text-xs font-black truncate transition-colors duration-300" style="color: {{ $fc['defaultBlue'] ? 'white' : '#0077b6' }};">{{ $fc['title'] }}</div>
                                <div class="folder-sub text-[11px] font-medium mt-0.5 transition-colors duration-300" style="color: {{ $fc['defaultBlue'] ? '#e0f2fe' : '#64748b' }};">{{ $fc['sub'] }}</div>
                            </div>
                        @else
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="folder-rekap-icon bi bi-file-earmark-spreadsheet-fill text-base transition-colors duration-300" style="color: #0077b6;"></i>
                                    <span class="folder-title text-xs font-bold leading-tight transition-colors duration-300" style="color: #1e293b;">{{ $fc['title'] }}</span>
                                </div>
                                <div class="folder-check w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shrink-0 transition-all duration-300" style="background-color: #d1fae5; color: #059669;">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                            </div>
                            <div>
                                <div class="folder-kicker text-[10px] font-bold uppercase tracking-wider transition-colors duration-300" style="color: #94a3b8;">{{ $fc['kicker'] }}</div>
                                <div class="folder-date text-xs font-black truncate transition-colors duration-300" style="color: #1e293b;">{{ $fc['dateStr'] }}</div>
                                <div class="folder-sub text-[11px] font-semibold mt-0.5 transition-colors duration-300" style="color: #059669;">{{ $fc['sub'] }}</div>
                            </div>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. 5 METRIK STATISTIK -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        @foreach([
            ['SISWA AKTIF', $totalStudents, 'Terdaftar di eskul', 'bi-people-fill', ''],
            ['TOTAL ESKUL', $totalEskuls, 'Cabang kegiatan', 'bi-palette-fill', ''],
            ['SESI TERJADWAL', $totalSchedules, 'Pertemuan semester', 'bi-calendar3', ''],
            ['BENTROK JADWAL', $clashWarnings, 'Jadwal ganda', 'bi-exclamation-triangle-fill', ''],
            ['BELUM DIABSEN', $unrecordedSessions, 'Sesi menanti', 'bi-clock-history', 'col-span-2 sm:col-span-1'],
        ] as $st)
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex items-center justify-between {{ $st[4] }}">
                <div>
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">{{ $st[0] }}</div>
                    <div class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{{ $st[1] }}</div>
                    <div class="text-[11px] font-medium text-slate-400">{{ $st[2] }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg shrink-0">
                    <i class="bi {{ $st[3] }}"></i>
                </div>
            </div>
        @endforeach
    </div>

    <!-- 4. ALL FILES • PERTEMUAN & PRESENSI TERBARU -->
    <div class="space-y-4 pt-2">
        <div class="flex items-center justify-between">
            <h2 class="text-xs sm:text-sm font-extrabold text-slate-800 uppercase tracking-wider">ALL FILES • PERTEMUAN &amp; PRESENSI TERBARU</h2>
            <span class="text-[11px] font-semibold text-slate-400">Data Terkini</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3 px-4 font-extrabold">NAME / KEGIATAN</th>
                        <th class="pb-3 px-4 font-extrabold">OWNERS / INSTRUKTUR</th>
                        <th class="pb-3 px-4 font-extrabold">LAST MODIFIED</th>
                        <th class="pb-3 px-4 font-extrabold">STATUS PRESENSI</th>
                        <th class="pb-3 px-4 text-center font-extrabold">LINK</th>
                        <th class="pb-3 px-4 text-right font-extrabold">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/60 text-xs font-medium text-slate-700">
                    @forelse($schedulesList as $idx => $sch)
                        @php
                            $hasAtt = $sch->attendances && $sch->attendances->count() > 0;
                            $hadirCount = $hasAtt ? $sch->attendances->where('status', 'HADIR')->count() : 0;
                            $type = $sch->eskul?->type;
                            $iconBg = $type === 'SENBUD' ? 'bg-[#1a73e8]' : ($type === 'PRAMUKA' ? 'bg-[#0077b6]' : ($hasAtt ? 'bg-[#0284c7]' : 'bg-[#0369a1]'));
                            $fileIcon = $type === 'SENBUD' ? 'bi-palette-fill' : ($type === 'PRAMUKA' ? 'bi-compass-fill' : ($hasAtt ? 'bi-file-earmark-check-fill' : 'bi-file-earmark-text-fill'));
                            $instName = $sch->eskul?->instruktur?->name ?? 'Instruktur Utama';
                        @endphp
                        <tr class="admin-file-row cursor-pointer transition-colors {{ $idx === 0 ? 'bg-[#e8f0fe]' : 'hover:bg-slate-50' }}">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-lg {{ $iconBg }} text-white flex items-center justify-center text-xs shadow-2xs"><i class="bi {{ $fileIcon }}"></i></div>
                                    <div>
                                        <span class="font-bold text-slate-800 block">{{ $sch->eskul?->name ?? 'Kegiatan Eskul' }}</span>
                                        <span class="text-[10px] text-slate-400 block">{{ $sch->location ?? 'Lokasi Sekolah' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] font-bold">{{ strtoupper(substr($instName, 0, 1)) }}</div>
                                    <span class="text-slate-700 truncate max-w-[130px]">{{ $instName }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $sch->activity_date }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $hasAtt ? 'bg-sky-50 text-[#0077b6] border border-sky-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $hasAtt ? 'bg-[#0077b6]' : 'bg-slate-400' }}"></span>
                                    <span>{{ $hasAtt ? $hadirCount . '/' . $sch->attendances->count() . ' Hadir' : 'Belum Diabsen' }}</span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="/instruktur/presensi/{{ $sch->id }}" title="Buka Lembar Presensi" class="text-slate-400 hover:text-[#0077b6] transition-colors"><i class="bi bi-link-45deg text-lg"></i></a>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="/instruktur/presensi/{{ $sch->id }}" class="px-3 py-1 rounded-lg bg-white border border-slate-200 hover:bg-[#0077b6] hover:text-white text-slate-700 text-[11px] font-bold transition-all shadow-2xs inline-flex items-center gap-1">
                                    <span>Input</span><i class="bi bi-chevron-right text-[9px]"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada sesi pertemuan yang terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 5. RINGKASAN PERSENTASE KEHADIRAN & KETUNTASAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div class="space-y-1.5">
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">RATA-RATA KEHADIRAN</div>
                <div class="text-3xl font-black text-slate-900">{{ $averageAttendanceRate }}%</div>
                <div class="text-xs font-bold text-emerald-600 flex items-center gap-1"><i class="bi bi-arrow-up-right"></i><span>Pencapaian Siswa Global</span></div>
            </div>
            <div class="relative w-20 h-20 flex items-center justify-center">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                    <path class="text-slate-100" stroke-width="3.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    <path class="text-[#0077b6]" stroke-dasharray="{{ min($averageAttendanceRate, 100) }}, 100" stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                </svg>
                <span class="absolute text-xs font-black text-slate-800">{{ $averageAttendanceRate }}%</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">KETUNTASAN PRESENSI</div>
                    <div class="text-3xl font-black text-slate-900 mt-1">{{ $completionRate }}%</div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg"><i class="bi bi-check-all"></i></div>
            </div>
            <div class="space-y-1.5">
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden"><div class="bg-emerald-600 h-full rounded-full" style="width: {{ $completionRate }}%"></div></div>
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-500">
                    <span>{{ $recordedSessions }} dari {{ $totalSchedules }} jadwal diabsen</span>
                    <span class="text-slate-400">Target 95%</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">DOKUMENTASI FOTO</div>
                    <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalPhotos }} Foto</div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg"><i class="bi bi-camera-fill"></i></div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-medium text-slate-500">
                <span>Kegiatan terverifikasi pembina</span>
                <a href="/admin/galeri" class="text-[#0077b6] font-bold hover:underline">Buka Galeri →</a>
            </div>
        </div>
    </div>
</div>

<!-- MODAL INFORMASI SISTEM -->
<div id="admin-sysinfo-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-sky-100 text-[#0077b6] flex items-center justify-center text-lg"><i class="bi bi-shield-check"></i></div>
                <div>
                    <h3 class="text-base font-black text-slate-900">Informasi Sistem SIBAS</h3>
                    <p class="text-[11px] text-slate-500">Ringkasan Status Database &amp; Modul</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('admin-sysinfo-modal').classList.add('hidden'); document.getElementById('admin-sysinfo-modal').classList.remove('flex');" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 space-y-2.5 text-xs">
            <div class="flex justify-between"><span class="text-slate-500 font-semibold">Total Akun Pengguna</span><span class="font-bold text-slate-900">{{ $totalUsers }} Akun</span></div>
            <div class="flex justify-between"><span class="text-slate-500 font-semibold">Siswa Belum Punya Rayon</span><span class="font-bold text-slate-900">{{ $incompleteData }} Siswa</span></div>
            <div class="flex justify-between"><span class="text-slate-500 font-semibold">Deteksi Jadwal Bentrok</span><span class="font-bold text-[#0077b6]">{{ $clashWarnings }} Siswa</span></div>
            <div class="flex justify-between"><span class="text-slate-500 font-semibold">Ketuntasan Input Presensi</span><span class="font-bold text-emerald-700">{{ $completionRate }}%</span></div>
        </div>
        <button type="button" onclick="document.getElementById('admin-sysinfo-modal').classList.add('hidden'); document.getElementById('admin-sysinfo-modal').classList.remove('flex');" class="w-full py-2.5 rounded-xl bg-[#0077b6] hover:bg-[#005f93] text-white text-xs font-bold transition-all">Tutup</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Folder Card Hover Swap
    const cards = document.querySelectorAll('.admin-folder-card');
    function applyCardStates(hoveredKey) {
        cards.forEach(card => {
            const key = card.dataset.key;
            const isBlue = hoveredKey === null ? (card.dataset.defaultBlue === '1') : (hoveredKey === key);
            card.style.transform = isBlue ? 'scale(1.03)' : 'scale(1)';
            card.style.zIndex = isBlue ? '2' : '1';
            const tab = card.querySelector('.folder-tab');
            const body = card.querySelector('.folder-body');
            if (tab) tab.style.backgroundColor = isBlue ? '#0077b6' : '#edf1f7';
            if (body) {
                body.style.backgroundColor = isBlue ? '#0077b6' : '#edf1f7';
                body.style.color = isBlue ? 'white' : '#1e293b';
                body.style.boxShadow = isBlue ? '0 8px 24px rgba(0,119,182,0.30)' : '0 1px 3px rgba(15,23,42,0.06)';
            }
            const shared = card.querySelector('.folder-shared');
            if (shared) shared.style.color = isBlue ? '#bae6fd' : '#64748b';
            card.querySelectorAll('.folder-avatar').forEach(av => {
                av.style.backgroundColor = isBlue ? 'rgba(255,255,255,0.25)' : '#dbeafe';
                av.style.color = isBlue ? 'white' : '#0077b6';
                av.style.borderColor = isBlue ? '#0077b6' : '#edf1f7';
            });
            const plus = card.querySelector('.folder-plus');
            if (plus) {
                plus.style.backgroundColor = isBlue ? 'white' : '#0077b6';
                plus.style.color = isBlue ? '#0077b6' : 'white';
                plus.style.borderColor = isBlue ? '#0077b6' : '#edf1f7';
            }
            const kicker = card.querySelector('.folder-kicker');
            if (kicker) kicker.style.color = isBlue ? '#bae6fd' : '#94a3b8';
            const title = card.querySelector('.folder-title');
            if (title) title.style.color = isBlue ? 'white' : (key === 'rekap' ? '#1e293b' : '#0077b6');
            const sub = card.querySelector('.folder-sub');
            if (sub) sub.style.color = isBlue ? (key === 'rekap' ? '#86efac' : '#e0f2fe') : (key === 'rekap' ? '#059669' : '#64748b');
            const rIcon = card.querySelector('.folder-rekap-icon');
            if (rIcon) rIcon.style.color = isBlue ? '#bae6fd' : '#0077b6';
            const chk = card.querySelector('.folder-check');
            if (chk) { chk.style.backgroundColor = isBlue ? 'rgba(255,255,255,0.2)' : '#d1fae5'; chk.style.color = isBlue ? '#86efac' : '#059669'; }
            const dt = card.querySelector('.folder-date');
            if (dt) dt.style.color = isBlue ? 'white' : '#1e293b';
        });
    }
    cards.forEach(c => {
        c.addEventListener('mouseenter', () => applyCardStates(c.dataset.key));
        c.addEventListener('mouseleave', () => applyCardStates(null));
    });

    // 2. Grid / Compact Toggle
    let viewMode = 'grid';
    const toggleBtn = document.getElementById('admin-view-toggle');
    const toggleIcon = document.getElementById('admin-view-icon');
    const gridEl = document.getElementById('admin-quick-grid');
    toggleBtn?.addEventListener('click', () => {
        viewMode = viewMode === 'grid' ? 'compact' : 'grid';
        gridEl.className = viewMode === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5' : 'grid grid-cols-1 sm:grid-cols-2 gap-4';
        toggleIcon.className = viewMode === 'grid' ? 'bi bi-grid-fill' : 'bi bi-list-ul';
        toggleBtn.className = viewMode === 'grid'
            ? 'w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all font-bold bg-white text-[#0077b6] shadow-2xs'
            : 'w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all font-bold bg-[#0077b6] text-white shadow-2xs';
    });

    // 3. Row highlight
    document.querySelectorAll('.admin-file-row').forEach(row => {
        row.addEventListener('click', () => {
            document.querySelectorAll('.admin-file-row').forEach(r => { r.classList.remove('bg-[#e8f0fe]'); r.classList.add('hover:bg-slate-50'); });
            row.classList.add('bg-[#e8f0fe]');
            row.classList.remove('hover:bg-slate-50');
        });
    });
});
</script>
@endpush
