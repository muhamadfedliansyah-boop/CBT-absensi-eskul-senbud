@extends('layouts.app')

@section('title', 'Laporan Rayon - SIBAS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Laporan Rekapitulasi Rayon</h2>
            <p class="text-xs text-slate-500">Rekap keaktifan peserta didik per kelompok rayon bimbingan Anda.</p>
        </div>

        <button type="button" onclick="window.print()" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-2 shrink-0">
            <i class="bi bi-printer-fill"></i><span>Cetak Laporan</span>
        </button>
    </div>

    <div class="space-y-6">
        @forelse($rayons as $rayon)
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Rayon: {{ $rayon->name }}</h3>
                        <p class="text-xs text-slate-500">Total {{ $rayon->students?->count() ?? 0 }} Siswa</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                <th class="py-2.5 px-4 whitespace-nowrap">NIS</th>
                                <th class="py-2.5 px-4 whitespace-nowrap">Nama Siswa</th>
                                <th class="py-2.5 px-4 whitespace-nowrap">Cabang Eskul</th>
                                <th class="py-2.5 px-4 whitespace-nowrap">Total Presensi Terdata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($rayon->students ?? [] as $st)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-mono font-bold whitespace-nowrap">{{ $st->nis }}</td>
                                    <td class="py-3 px-4 font-semibold text-slate-900 whitespace-nowrap">{{ $st->name }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($st->eskuls ?? [] as $es)
                                                <span class="px-2 py-0.5 bg-sky-50 text-sky-700 rounded text-[10px] font-bold whitespace-nowrap">{{ $es->name }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $st->attendances?->count() ?? 0 }} Pertemuan</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 border border-slate-200 text-center text-slate-400 text-xs">Belum ada data rayon bimbingan.</div>
        @endforelse
    </div>
</div>
@endsection
