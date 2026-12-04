@extends('layouts.app')

@section('title', 'Deteksi Jadwal Bentrok - SIBAS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900 flex items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill text-amber-500"></i>Deteksi Jadwal Bentrok
            </h2>
            <p class="text-xs text-slate-500">Siswa yang mengikuti lebih dari satu eskul/senbud dengan jadwal pada hari &amp; jam rutin yang bertabrakan.</p>
        </div>
        <div class="relative">
            <input type="text" id="clash-search-input" placeholder="Cari NIS / Nama / Eskul..." class="pl-8 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20 w-64" />
            <i class="bi bi-search absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        </div>
    </div>

    <div class="p-4 rounded-2xl border flex items-center gap-3 {{ $totalClashes > 0 ? 'bg-amber-50 border-amber-200' : 'bg-emerald-50 border-emerald-200' }}">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $totalClashes > 0 ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
            <i class="bi {{ $totalClashes > 0 ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill' }} text-lg"></i>
        </div>
        <div>
            <div class="text-xs font-black text-slate-900">
                {{ $totalClashes > 0 ? "Ditemukan {$totalClashes} bentrokan jadwal pada {$uniqueStudents} siswa" : 'Tidak ada bentrokan jadwal terdeteksi!' }}
            </div>
            <div class="text-[11px] text-slate-500 font-medium">
                {{ $totalClashes > 0 ? 'Siswa-siswa berikut terdaftar pada lebih dari satu eskul/senbud yang jadwalnya bertabrakan.' : 'Semua siswa memiliki jadwal yang tidak saling tumpang tindih.' }}
            </div>
        </div>
    </div>

    @if(count($clashes) > 0)
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">NIS</th>
                            <th class="py-3 px-4">Nama Siswa</th>
                            <th class="py-3 px-4">Rayon</th>
                            <th class="py-3 px-4">Hari Bentrok</th>
                            <th class="py-3 px-4">Eskul yang Bentrok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach($clashes as $idx => $clash)
                            @php
                                $eskulNames = collect($clash['conflicting_eskuls'] ?? [])->pluck('eskul_name')->implode(' ');
                                $hay = strtolower(($clash['student_name'] ?? '') . ' ' . ($clash['student_nis'] ?? '') . ' ' . ($clash['rayon'] ?? '') . ' ' . ($clash['date'] ?? '') . ' ' . $eskulNames);
                            @endphp
                            <tr class="clash-row hover:bg-amber-50/50 transition-colors" data-search="{{ $hay }}">
                                <td class="py-3.5 px-4 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">{{ $clash['student_nis'] }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $clash['student_name'] }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-lg text-[10px] font-bold text-slate-700">{{ $clash['rayon'] }}</span></td>
                                <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-[10px] font-bold"><i class="bi bi-calendar-x mr-1"></i>{{ $clash['date'] }}</span></td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col gap-1">
                                        @foreach($clash['conflicting_eskuls'] ?? [] as $es)
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-md text-[10px] font-bold whitespace-nowrap">{{ $es['eskul_name'] }}</span>
                                                <span class="text-[10px] text-slate-400 font-medium whitespace-nowrap">{{ $es['time'] }} • {{ $es['location'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($clashes instanceof \Illuminate\Pagination\AbstractPaginator && $clashes->hasPages())
                <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/40">
                    {{ $clashes->withQueryString()->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('clash-search-input')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.clash-row').forEach(r => {
        r.classList.toggle('hidden', q && !(r.dataset.search || '').includes(q));
    });
});
</script>
@endpush
