@extends('layouts.app')

@section('title', 'Daftar Hadir ' . ($schedule->eskul->name ?? '') . ' - ' . $schedule->activity_date)

@section('content')
@php
    $dayName = \Carbon\Carbon::parse($schedule->activity_date)->locale('id')->translatedFormat('l');
    $formattedDate = \Carbon\Carbon::parse($schedule->activity_date)->locale('id')->translatedFormat('d F Y');
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1 min-w-0">
            <a href="/riwayat-pertemuan" class="text-xs font-bold text-[#0077b6] hover:underline inline-flex items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Tanggal Pertemuan
            </a>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="px-2.5 py-0.5 bg-sky-50 text-sky-700 border border-sky-200 rounded-md text-[10px] font-extrabold uppercase">{{ $schedule->eskul->type ?? 'ESKUL' }}</span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900">{{ $schedule->eskul->name ?? '-' }} — {{ $dayName }}, {{ $formattedDate }}</h2>
            </div>
            <p class="text-xs text-slate-500">
                Jam: <strong>{{ substr((string)$schedule->start_time, 0, 5) }} - {{ substr((string)$schedule->end_time, 0, 5) }} WIB</strong> •
                Lokasi: <strong>{{ $schedule->location ?: '-' }}</strong> •
                Instruktur: <strong>{{ $schedule->eskul->instruktur->name ?? '-' }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($canEdit ?? false)
                <a href="/instruktur/presensi/{{ $schedule->id }}" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-extrabold shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-pencil-square"></i><span>Ubah Presensi (Admin)</span>
                </a>
                <a href="/instruktur/jadwal/materi/{{ $schedule->id }}" class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-extrabold shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-camera-fill"></i><span>Ubah Foto / Materi (Admin)</span>
                </a>
            @else
                <span class="px-3.5 py-2 bg-slate-100 text-slate-600 border border-slate-200 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-eye-fill text-[#0077b6]"></i> Mode Lihat Saja (Read-Only)
                </span>
            @endif
        </div>
    </div>

    <!-- Photo & Material Card (if available) -->
    @if($schedule->photo_url || $schedule->material_text)
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
            @if($schedule->photo_url)
                <div class="md:col-span-4">
                    <a href="{{ $schedule->photo_url }}" target="_blank" rel="noreferrer" class="block rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 aspect-16/10">
                        <img src="{{ $schedule->photo_url }}" alt="Dokumentasi {{ $schedule->eskul->name }}" class="w-full h-full object-cover" />
                    </a>
                </div>
            @endif
            <div class="{{ $schedule->photo_url ? 'md:col-span-8' : 'md:col-span-12' }} space-y-2">
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Materi &amp; Dokumentasi Pertemuan</div>
                <p class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed">
                    {{ $schedule->material_text ?: 'Belum ada catatan materi pada tanggal ini.' }}
                </p>
            </div>
        </div>
    @endif

    <!-- 6 Summary Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase">Persentase</div>
            <div class="text-2xl font-black text-emerald-600 mt-0.5">{{ $summary['percentage'] }}%</div>
            <div class="text-[10px] text-slate-400">Dari {{ $summary['recorded'] }} tercatat</div>
        </div>
        <div class="bg-emerald-50/70 p-3.5 rounded-2xl border border-emerald-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-emerald-700 uppercase">Hadir (H)</div>
            <div class="text-2xl font-black text-emerald-800 mt-0.5">{{ $summary['hadir'] }}</div>
        </div>
        <div class="bg-sky-50/70 p-3.5 rounded-2xl border border-sky-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-sky-700 uppercase">Sakit (S)</div>
            <div class="text-2xl font-black text-sky-800 mt-0.5">{{ $summary['sakit'] }}</div>
        </div>
        <div class="bg-amber-50/70 p-3.5 rounded-2xl border border-amber-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-amber-700 uppercase">Izin (I)</div>
            <div class="text-2xl font-black text-amber-800 mt-0.5">{{ $summary['izin'] }}</div>
        </div>
        <div class="bg-rose-50/70 p-3.5 rounded-2xl border border-rose-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-rose-700 uppercase">Alpa (A)</div>
            <div class="text-2xl font-black text-rose-800 mt-0.5">{{ $summary['alpa'] }}</div>
        </div>
        <div class="bg-purple-50/70 p-3.5 rounded-2xl border border-purple-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-purple-700 uppercase">Dispen (D)</div>
            <div class="text-2xl font-black text-purple-800 mt-0.5">{{ $summary['dispen'] }}</div>
        </div>
    </div>

    <!-- Student Attendance Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" onclick="setRiwayatStatus('ALL')" data-st="ALL" class="rw-filter-btn px-3 py-1 rounded-xl text-xs font-bold bg-slate-900 text-white">Semua ({{ $summary['total'] }})</button>
                @foreach(['HADIR', 'SAKIT', 'IZIN', 'ALPA', 'DISPEN'] as $st)
                    <button type="button" onclick="setRiwayatStatus('{{ $st }}')" data-st="{{ $st }}" class="rw-filter-btn px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">{{ $st }}</button>
                @endforeach
            </div>

            <div class="relative w-full sm:w-64">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="rwSearchInput" oninput="filterRiwayatRows()" placeholder="Cari siswa / NIS / rayon..." class="w-full pl-9 pr-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                        <th class="pb-3 w-10">No</th>
                        <th class="pb-3">NIS</th>
                        <th class="pb-3">Nama Siswa</th>
                        <th class="pb-3">Rayon</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Catatan</th>
                        <th class="pb-3">Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rows as $idx => $r)
                        @php
                            $badgeClass = match($r['status']) {
                                'HADIR' => 'bg-emerald-100 text-emerald-800',
                                'SAKIT' => 'bg-sky-100 text-sky-800',
                                'IZIN' => 'bg-amber-100 text-amber-800',
                                'ALPA' => 'bg-rose-100 text-rose-800',
                                'DISPEN' => 'bg-purple-100 text-purple-800',
                                default => 'bg-slate-100 text-slate-500',
                            };
                        @endphp
                        <tr class="rw-row hover:bg-slate-50/80 transition-colors" data-status="{{ $r['status'] }}" data-search="{{ strtolower($r['name'] . ' ' . $r['nis'] . ' ' . $r['rayon']) }}">
                            <td class="py-3 font-bold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3 font-mono font-semibold text-slate-600">{{ $r['nis'] }}</td>
                            <td class="py-3 font-extrabold text-slate-900">{{ $r['name'] }}</td>
                            <td class="py-3 text-slate-600 font-medium">{{ $r['rayon'] }}</td>
                            <td class="py-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ $badgeClass }}">{{ $r['status'] }}</span>
                            </td>
                            <td class="py-3 text-slate-600">{{ $r['notes'] }}</td>
                            <td class="py-3 text-slate-500 font-medium">{{ $r['recorded_by'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400 font-bold">Belum ada siswa tercatat pada tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    let rwStatus = 'ALL';
    function setRiwayatStatus(st) {
        rwStatus = st;
        document.querySelectorAll('.rw-filter-btn').forEach(btn => {
            btn.className = 'rw-filter-btn px-3 py-1 rounded-xl text-xs font-bold ' +
                (btn.dataset.st === st ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
        });
        filterRiwayatRows();
    }
    function filterRiwayatRows() {
        const q = document.getElementById('rwSearchInput').value.toLowerCase().trim();
        document.querySelectorAll('.rw-row').forEach(row => {
            const matchSt = rwStatus === 'ALL' || row.dataset.status === rwStatus;
            const matchQ = !q || row.dataset.search.includes(q);
            row.classList.toggle('hidden', !(matchSt && matchQ));
        });
    }
</script>
@endsection
