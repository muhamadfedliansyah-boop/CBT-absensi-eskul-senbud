@extends('layouts.app')

@section('title', 'Rekapitulasi Presensi - SIBAS')

@section('content')
@php
    $rate = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100) : 0;
    $month = (int) date('n');
    $year = (int) date('Y');
    $semesterLabel = $month <= 6 ? 'Semester Genap' : 'Semester Ganjil';
    $startYear = $month <= 6 ? $year - 1 : $year;
@endphp
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Rekapitulasi Kehadiran &amp; Laporan Global</h2>
            <p class="text-xs text-slate-500">Statistik transparansi absensi eskul {{ $semesterLabel }} {{ $startYear }}/{{ $startYear + 1 }}.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <a href="/admin/export/attendance" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                <i class="bi bi-file-earmark-spreadsheet"></i><span>Export ke Excel</span>
            </a>
            <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                <i class="bi bi-printer-fill"></i><span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-2xl font-black text-slate-900">{{ $totalPresensi }}</div>
            <div class="text-xs font-semibold text-slate-500 mt-1">Total Record Presensi</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-2xl font-black text-emerald-600">{{ $hadirCount }}</div>
            <div class="text-xs font-semibold text-slate-500 mt-1">Total Kehadiran Hadir</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-2xl font-black text-[#0077b6]">{{ $rate }}%</div>
            <div class="text-xs font-semibold text-slate-500 mt-1">Rata-rata Tingkat Kehadiran</div>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <h3 class="text-base font-bold text-slate-900">Ringkasan per Cabang Ekstrakurikuler</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($eskuls as $eskul)
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                    <div class="flex items-center justify-between">
                        <h4 class="font-extrabold text-sm text-slate-900">{{ $eskul->name }}</h4>
                        <span class="px-2.5 py-0.5 bg-white border border-slate-200 rounded-md text-[10px] font-bold">{{ $eskul->type }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-600">
                        <span>Instruktur: {{ $eskul->instruktur?->name ?? '-' }}</span>
                        <span class="font-bold">{{ $eskul->students_count ?? $eskul->students?->count() ?? 0 }} Peserta</span>
                    </div>
                </div>
            @endforeach
        </div>
        @if($eskuls instanceof \Illuminate\Pagination\AbstractPaginator && $eskuls->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $eskuls->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
