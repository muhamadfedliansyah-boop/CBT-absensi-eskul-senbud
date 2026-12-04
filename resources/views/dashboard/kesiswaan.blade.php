@extends('layouts.app')

@section('title', 'Dashboard Bagian Kesiswaan - SIBAS')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-slate-400">Kesiswaan <i class="bi bi-chevron-right text-[10px] mx-1"></i> Dashboard Patokan Awal</div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Portal Bagian Kesiswaan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Input atau import Excel rekap kehadiran awal siswa. Sistem otomatis memetakan ke cabang Eskul/Senbud siswa dan dapat diperbarui kembali oleh Instruktur maupun Admin.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="/kesiswaan/patokan-kehadiran" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-extrabold shadow-md shadow-sky-900/15 flex items-center gap-2">
                <i class="bi bi-clipboard-check-fill"></i><span>Input / Import Patokan Awal</span>
            </a>
            <a href="/kesiswaan/rekap" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold flex items-center gap-2">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Pantau Perubahan Absen</span>
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL SISWA TERDATA</div>
            <div class="text-3xl font-black text-slate-900">{{ $totalStudents }}</div>
            <div class="text-xs text-slate-500 font-semibold">Siap dipetakan ke eskul/senbud</div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">PATOKAN HARI INI ({{ $today }})</div>
            <div class="text-3xl font-black text-[#0077b6]">{{ $todayBaselines->count() }}</div>
            <div class="text-xs text-emerald-600 font-bold">{{ $todayBaselines->where('status', 'HADIR')->count() }} Hadir • {{ $todayBaselines->where('status', 'ALPA')->count() }} Alpa</div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">SESI ESKUL TERISI AWAL</div>
            <div class="text-3xl font-black text-emerald-700">{{ $baselineMappedCount }}</div>
            <div class="text-xs text-slate-500 font-semibold">Otomatis masuk ke lembar absen</div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-2">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">DIABSEN ULANG INSTRUKTUR/PS</div>
            <div class="text-3xl font-black text-amber-600">{{ $overriddenCount }}</div>
            <div class="text-xs text-slate-500 font-semibold">Status disesuaikan ulang di lapangan</div>
        </div>
    </div>

    <!-- Recent Baseline Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-900">10 Input Patokan Awal Kesiswaan Terbaru</h3>
                <p class="text-xs text-slate-500">Data ini menjadi patokan awal sebelum diverifikasi ulang di kelas eskul/senbud.</p>
            </div>
            <a href="/kesiswaan/patokan-kehadiran" class="text-xs font-bold text-[#0077b6] hover:underline">Kelola Semua →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">NIS &amp; Siswa</th>
                        <th class="py-3 px-4">Rayon</th>
                        <th class="py-3 px-4">Cabang Terdeteksi</th>
                        <th class="py-3 px-4">Status Awal</th>
                        <th class="py-3 px-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBaselines as $b)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $b->activity_date }}</td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $b->student->name ?? '-' }}</div>
                                <div class="text-[10px] font-mono text-slate-400">{{ $b->student->nis ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">{{ $b->student?->rayon?->name ?? '-' }}</td>
                            <td class="py-3 px-4">
                                @if($b->eskul)
                                    <span class="px-2 py-0.5 bg-sky-50 text-[#0077b6] border border-sky-200 rounded text-[10px] font-bold">{{ $b->eskul->name }}</span>
                                @else
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($b->student?->eskuls ?? [] as $es)
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-[10px] font-bold">{{ $es->name }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sky-50 text-sky-700 border border-sky-200">{{ $b->status }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-500">{{ $b->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-400">Belum ada input patokan awal Kesiswaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
