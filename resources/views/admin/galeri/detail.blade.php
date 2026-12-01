@extends('layouts.app')

@section('title', 'Detail Kegiatan - ' . ($schedule->eskul?->name ?? 'SIBAS'))

@section('content')
@php
    $statusColors = [
        'HADIR' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'SAKIT' => 'bg-sky-50 text-sky-700 border-sky-200',
        'IZIN' => 'bg-amber-50 text-amber-700 border-amber-200',
        'ALPA' => 'bg-rose-50 text-rose-700 border-rose-200',
        'DISPEN' => 'bg-purple-50 text-purple-700 border-purple-200',
    ];
    $attendances = $schedule->attendances ?? collect();
@endphp
<div class="space-y-6">
    <a href="/admin/galeri" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-sky-600 transition-colors">
        <i class="bi bi-arrow-left"></i> Kembali ke Galeri
    </a>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="flex flex-col md:flex-row">
            @if($schedule->photo_url)
                <div class="md:w-2/5 h-56 md:h-auto bg-slate-100">
                    <img src="{{ $schedule->photo_url }}" alt="{{ $schedule->eskul?->name }}" class="w-full h-full object-cover" />
                </div>
            @endif
            <div class="flex-1 p-6 space-y-4">
                <div>
                    <span class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200 rounded-lg text-[10px] font-bold uppercase">{{ $schedule->eskul?->type ?? 'ESKUL' }}</span>
                    <h2 class="text-xl font-black text-slate-900 mt-2">{{ $schedule->eskul?->name ?? '-' }}</h2>
                    <p class="text-xs text-slate-500 font-medium mt-1">{{ $schedule->material_text ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                    <div class="flex items-center gap-2 text-slate-600"><i class="bi bi-calendar3 text-sky-500"></i><span class="font-semibold">{{ $schedule->activity_date ? \Carbon\Carbon::parse($schedule->activity_date)->locale('id')->translatedFormat('d F Y') : '-' }}</span></div>
                    <div class="flex items-center gap-2 text-slate-600"><i class="bi bi-clock text-sky-500"></i><span class="font-semibold">{{ substr((string)$schedule->start_time, 0, 5) }} - {{ substr((string)$schedule->end_time, 0, 5) }} WIB</span></div>
                    <div class="flex items-center gap-2 text-slate-600"><i class="bi bi-geo-alt-fill text-sky-500"></i><span class="font-semibold">{{ $schedule->location ?? '-' }}</span></div>
                    <div class="flex items-center gap-2 text-slate-600"><i class="bi bi-person-badge text-sky-500"></i><span class="font-semibold">{{ $schedule->eskul?->instruktur?->name ?? '-' }}</span></div>
                </div>

                <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"><i class="bi bi-check-circle-fill text-emerald-600"></i><span>Hadir: {{ $summary['hadir'] ?? 0 }}</span></span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200"><i class="bi bi-bandaid text-sky-600"></i><span>Sakit: {{ $summary['sakit'] ?? 0 }}</span></span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200"><i class="bi bi-card-checklist text-amber-600"></i><span>Izin: {{ $summary['izin'] ?? 0 }}</span></span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200"><i class="bi bi-x-circle-fill text-rose-600"></i><span>Alpa: {{ $summary['alpa'] ?? 0 }}</span></span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200"><i class="bi bi-award text-purple-600"></i><span>Dispen: {{ $summary['dispen'] ?? 0 }}</span></span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-black bg-slate-100 text-slate-700 ml-auto">Tingkat Kehadiran: {{ $summary['percentage'] ?? 0 }}%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="text-sm font-black text-slate-900">Daftar Kehadiran Siswa ({{ $attendances->count() }})</h3>
            <div class="flex flex-wrap items-center gap-2">
                @foreach(['ALL', 'HADIR', 'SAKIT', 'IZIN', 'ALPA', 'DISPEN'] as $st)
                    <button type="button" data-status="{{ $st }}" class="det-status-btn px-2.5 py-1 rounded-lg text-[10px] font-bold border transition-all {{ $st === 'ALL' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                        {{ $st === 'ALL' ? 'Semua' : $st }}
                    </button>
                @endforeach
                <input type="text" id="det-search-input" placeholder="Cari NIS / Nama..." class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none w-48" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">NIS</th>
                        <th class="py-3 px-4">Nama Siswa</th>
                        <th class="py-3 px-4">Rayon</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($attendances as $idx => $att)
                        @php $hay = strtolower(($att->student?->name ?? '') . ' ' . ($att->student?->nis ?? '') . ' ' . ($att->student?->rayon?->name ?? '')); @endphp
                        <tr class="det-row hover:bg-slate-50/80 transition-colors" data-status="{{ $att->status }}" data-search="{{ $hay }}">
                            <td class="py-3 px-4 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">{{ $att->student?->nis ?? '-' }}</td>
                            <td class="py-3 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $att->student?->name ?? '-' }}</td>
                            <td class="py-3 px-4 whitespace-nowrap"><span class="px-2.5 py-1 bg-slate-100 rounded-lg text-[10px] font-bold">{{ $att->student?->rayon?->name ?? '-' }}</span></td>
                            <td class="py-3 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full border text-[10px] font-extrabold {{ $statusColors[$att->status] ?? 'bg-slate-100' }}">{{ $att->status }}</span></td>
                            <td class="py-3 px-4 text-slate-500">{{ $att->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400 font-semibold">Belum ada data presensi pada jadwal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let curStatus = 'ALL';
    const searchEl = document.getElementById('det-search-input');
    function filterRows() {
        const q = (searchEl?.value || '').toLowerCase();
        document.querySelectorAll('.det-row').forEach(r => {
            const okSt = curStatus === 'ALL' || r.dataset.status === curStatus;
            const okQ = !q || (r.dataset.search || '').includes(q);
            r.classList.toggle('hidden', !(okSt && okQ));
        });
    }
    document.querySelectorAll('.det-status-btn').forEach(btn => btn.addEventListener('click', () => {
        curStatus = btn.dataset.status;
        document.querySelectorAll('.det-status-btn').forEach(b => {
            b.className = b === btn
                ? 'det-status-btn px-2.5 py-1 rounded-lg text-[10px] font-bold border transition-all bg-slate-900 text-white border-slate-900'
                : 'det-status-btn px-2.5 py-1 rounded-lg text-[10px] font-bold border transition-all bg-white text-slate-600 border-slate-200 hover:bg-slate-50';
        });
        filterRows();
    }));
    searchEl?.addEventListener('input', filterRows);
});
</script>
@endpush
