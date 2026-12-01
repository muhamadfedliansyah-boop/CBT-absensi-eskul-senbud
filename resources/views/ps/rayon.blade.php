@extends('layouts.app')

@section('title', 'Monitoring Siswa Rayon - SIBAS')

@section('content')
@php
    $studentList = method_exists($students, 'items') ? $students->items() : $students;
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Monitoring Siswa Rayon Bimbingan</h2>
            <p class="text-xs text-slate-500">Pantau keaktifan siswa rayon Anda dalam mengikuti ekstrakurikuler dan seni budaya.</p>
        </div>

        <form method="GET" action="/ps/monitoring-rayon" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau NIS siswa..." class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs w-full sm:w-64 focus:outline-none focus:border-sky-500" />
            <button type="submit" class="px-4 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-xs">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">NIS</th>
                        <th class="py-3 px-4 whitespace-nowrap">Nama Siswa</th>
                        <th class="py-3 px-4 whitespace-nowrap">Rayon</th>
                        <th class="py-3 px-4 whitespace-nowrap">Cabang Eskul</th>
                        <th class="py-3 px-4 whitespace-nowrap">Total Record Absen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($studentList as $st)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">{{ $st->nis }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800 min-w-[180px]">{{ $st->name }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 bg-slate-100 rounded-md font-bold text-[10px] text-slate-700 whitespace-nowrap">{{ $st->rayon?->name ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($st->eskuls ?? [] as $es)
                                        <span class="px-2.5 py-0.5 bg-sky-50 text-sky-700 rounded-md text-[10px] font-bold whitespace-nowrap">{{ $es->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">{{ $st->attendances?->count() ?? 0 }} Pertemuan Terdata</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-4 text-center text-slate-400">Belum ada data siswa pada rayon ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($students, 'hasPages') && $students->hasPages())
            <div class="pt-4 border-t border-slate-100 mt-4">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
