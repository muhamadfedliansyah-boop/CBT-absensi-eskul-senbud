@extends('layouts.app')

@section('title', 'Galeri Foto Kegiatan - SIBAS')

@section('content')
@php
    $items = method_exists($schedules, 'items') ? $schedules->items() : $schedules;
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 flex items-center gap-2">
                <i class="bi bi-images text-sky-600"></i>Galeri &amp; Pemantauan Dokumentasi Kegiatan
            </h2>
            <p class="text-xs text-slate-500">Pantau foto dokumentasi yang diunggah instruktur/pembina. Klik card untuk melihat detail &amp; rekap absensi.</p>
        </div>
        <div class="relative">
            <input type="text" id="admin-galeri-search" placeholder="Cari eskul / instruktur / materi..." class="pl-8 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20 w-64" />
            <i class="bi bi-search absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2" id="admin-galeri-filters">
        @foreach(['ALL' => 'Semua Kategori', 'PRAMUKA' => 'Pramuka', 'ESKUL' => 'Eskul Umum', 'SENBUD' => 'Seni Budaya', 'PRODUKTIF' => 'Produktif'] as $k => $lbl)
            <button type="button" data-type="{{ $k }}" class="gal-cat-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ $k === 'ALL' ? 'bg-[#0077b6] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $lbl }}
            </button>
        @endforeach
    </div>

    @if(($totalPendingPhotos ?? 0) > 0)
        <div class="bg-amber-50/80 border border-amber-200 rounded-3xl p-5 shadow-xs space-y-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm shrink-0"><i class="bi bi-exclamation-circle-fill"></i></div>
                <div>
                    <h3 class="text-xs font-black text-amber-950 uppercase tracking-wider">Pemantauan: {{ $totalPendingPhotos }} Sesi Belum Ada Foto Dokumentasi</h3>
                    <p class="text-[11px] text-amber-800 font-medium">Instruktur belum mengunggah foto kegiatan pada jadwal berikut.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                @foreach(collect($pendingSchedules)->take(6) as $sch)
                    <div class="p-3 bg-white rounded-2xl border border-amber-200/80 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <div class="font-extrabold text-slate-800 truncate">{{ $sch->eskul?->name }}</div>
                            <div class="text-[10px] text-slate-500 truncate">{{ $sch->activity_date }} • {{ $sch->eskul?->instruktur?->name ?? 'Belum ada instruktur' }}</div>
                        </div>
                        @if(auth()->user()?->isAdmin())
                            <a href="/instruktur/jadwal/materi/{{ $sch->id }}" class="px-2.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-[10px] font-bold shrink-0 transition-colors">Unggah</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(count($items) === 0)
        <div class="bg-white rounded-3xl p-12 border border-slate-200/80 shadow-xs text-center">
            <i class="bi bi-camera text-4xl text-slate-300"></i>
            <p class="text-sm font-bold text-slate-400 mt-3">Belum ada foto kegiatan yang diunggah.</p>
            <p class="text-xs text-slate-400 mt-1">Instruktur dapat mengunggah foto melalui halaman Materi &amp; Dokumentasi.</p>
        </div>
    @else
        <div id="admin-galeri-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($items as $schedule)
                @php
                    $summary = $schedule->attendance_summary ?? ['total' => 0, 'hadir' => 0, 'tidak_hadir' => 0, 'percentage' => 0];
                    $pct = $summary['percentage'];
                    $pctColor = $pct >= 90 ? 'text-emerald-600 bg-emerald-50 border-emerald-200' : ($pct >= 75 ? 'text-amber-600 bg-amber-50 border-amber-200' : 'text-rose-600 bg-rose-50 border-rose-200');
                    $searchHay = strtolower(($schedule->eskul?->name ?? '') . ' ' . ($schedule->eskul?->instruktur?->name ?? '') . ' ' . ($schedule->material_text ?? '') . ' ' . ($schedule->location ?? ''));
                @endphp
                <a href="/admin/galeri/{{ $schedule->id }}" data-type="{{ $schedule->eskul?->type ?? 'ESKUL' }}" data-search="{{ $searchHay }}" class="gal-card group bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden hover:shadow-lg hover:border-sky-200 transition-all duration-300 hover:-translate-y-1">
                    <div class="relative h-44 bg-slate-100 overflow-hidden">
                        <img src="{{ $schedule->photo_url }}" alt="{{ $schedule->eskul?->name ?? 'Kegiatan' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                        <div class="hidden w-full h-full items-center justify-center bg-gradient-to-br from-sky-50 to-slate-100 absolute inset-0"><i class="bi bi-camera text-3xl text-slate-300"></i></div>
                        <span class="absolute top-3 left-3 px-2.5 py-1 bg-[#0077b6]/90 backdrop-blur-sm text-white text-[10px] font-bold rounded-lg uppercase tracking-wider">{{ $schedule->eskul?->type ?? 'ESKUL' }}</span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 text-[10px] font-bold rounded-lg border {{ $pctColor }}">{{ $pct }}% Hadir</span>
                    </div>
                    <div class="p-4 space-y-2.5">
                        <h3 class="font-black text-sm text-slate-900 leading-tight group-hover:text-sky-700 transition-colors">{{ $schedule->eskul?->name ?? 'Kegiatan Eskul' }}</h3>
                        <div class="text-[11px] text-sky-700 font-bold flex items-center gap-1"><i class="bi bi-person-badge"></i><span>{{ $schedule->eskul?->instruktur?->name ?? 'Instruktur' }}</span></div>
                        <p class="text-[11px] text-slate-500 font-medium line-clamp-2">{{ $schedule->material_text ?? 'Dokumentasi kegiatan' }}</p>
                        <div class="flex items-center gap-3 pt-1">
                            <div class="flex items-center gap-1 text-[10px] font-bold text-emerald-600"><i class="bi bi-person-check-fill"></i><span>{{ $summary['hadir'] }} Hadir</span></div>
                            <div class="flex items-center gap-1 text-[10px] font-bold text-rose-500"><i class="bi bi-person-x-fill"></i><span>{{ $summary['tidak_hadir'] }} Absen</span></div>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <div class="flex items-center gap-1.5 text-[10px] text-slate-400 font-semibold"><i class="bi bi-calendar3"></i><span>{{ $schedule->activity_date ? \Carbon\Carbon::parse($schedule->activity_date)->locale('id')->translatedFormat('d M Y') : '-' }}</span></div>
                            <div class="flex items-center gap-1.5 text-[10px] text-slate-400 font-semibold"><i class="bi bi-geo-alt-fill"></i><span class="truncate max-w-[120px]">{{ $schedule->location ?? '-' }}</span></div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        @if(method_exists($schedules, 'hasPages') && $schedules->hasPages())
            <div class="pt-4">{{ $schedules->links() }}</div>
        @endif
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let activeType = 'ALL';
    const searchEl = document.getElementById('admin-galeri-search');
    function filterCards() {
        const q = (searchEl?.value || '').toLowerCase();
        document.querySelectorAll('.gal-card').forEach(c => {
            const okType = activeType === 'ALL' || c.dataset.type === activeType;
            const okSearch = !q || (c.dataset.search || '').includes(q);
            c.classList.toggle('hidden', !(okType && okSearch));
        });
    }
    document.querySelectorAll('.gal-cat-btn').forEach(btn => btn.addEventListener('click', () => {
        activeType = btn.dataset.type;
        document.querySelectorAll('.gal-cat-btn').forEach(b => {
            b.className = b === btn
                ? 'gal-cat-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all bg-[#0077b6] text-white shadow-xs'
                : 'gal-cat-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all bg-white text-slate-600 border border-slate-200 hover:bg-slate-50';
        });
        filterCards();
    }));
    searchEl?.addEventListener('input', filterCards);
});
</script>
@endpush
