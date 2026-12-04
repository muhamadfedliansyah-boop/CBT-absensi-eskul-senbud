@extends('layouts.app')

@section('title', 'Rekap Patokan Kesiswaan vs Absen Eskul - SIBAS')

@section('content')
@php
    $items = method_exists($attendances, 'items') ? $attendances->items() : $attendances;
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Rekap Patokan Awal Kesiswaan vs Absen Aktual</h2>
            <p class="text-xs text-slate-500">Memantau data awal Kesiswaan dan pembaruan ulang yang dilakukan oleh Instruktur, PS, atau Admin.</p>
        </div>
        <a href="/kesiswaan/patokan-kehadiran" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold shadow-xs inline-flex items-center gap-2 shrink-0">
            <i class="bi bi-plus-circle-fill"></i><span>Input / Import Lagi</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
        <form method="GET" action="/kesiswaan/rekap" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs items-end">
            <div>
                <label class="font-bold text-slate-700">Tanggal</label>
                <input type="date" name="date" value="{{ $activityDate }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" />
            </div>
            <div>
                <label class="font-bold text-slate-700">Cabang Eskul</label>
                <select name="eskul_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="">Semua Cabang</option>
                    @foreach($eskuls as $es)
                        <option value="{{ $es->id }}" {{ (string)$eskulId === (string)$es->id ? 'selected' : '' }}>{{ $es->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Rayon</label>
                <select name="rayon_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="">Semua Rayon</option>
                    @foreach($rayons as $ry)
                        <option value="{{ $ry->id }}" {{ (string)$rayonId === (string)$ry->id ? 'selected' : '' }}>{{ $ry->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Status Aktual</label>
                <select name="status" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                    <option value="">Semua Status</option>
                    @foreach(['HADIR','SAKIT','IZIN','ALPA','DISPEN'] as $stOpt)
                        <option value="{{ $stOpt }}" {{ $statusFilter === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Cari NIS / Nama</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari siswa..." class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" />
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-slate-900 text-white rounded-xl font-bold">Filter</button>
                <a href="/kesiswaan/rekap" class="py-2 px-3 bg-slate-100 text-slate-600 rounded-xl font-bold">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">NIS &amp; Nama Siswa</th>
                        <th class="py-3 px-4">Rayon</th>
                        <th class="py-3 px-4">Cabang Eskul/Senbud</th>
                        <th class="py-3 px-4">Patokan Kesiswaan</th>
                        <th class="py-3 px-4">Status Aktual</th>
                        <th class="py-3 px-4">Sumber Terakhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $att)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $att->schedule->activity_date ?? '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $att->student->name ?? '-' }}</div>
                                <div class="text-[10px] font-mono text-slate-400">{{ $att->student->nis ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">{{ $att->student?->rayon?->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-700 whitespace-nowrap">{{ $att->schedule?->eskul?->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 bg-sky-50 text-sky-700 border border-sky-200 rounded-full text-[10px] font-extrabold">{{ $att->initial_status ?? $att->status }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $att->is_overridden ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $att->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-[11px] font-bold text-slate-600">
                                {{ $att->source ?? 'INSTRUKTUR' }}{{ $att->is_overridden ? ' (Diabsen Ulang)' : ' (Sesuai Patokan)' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-slate-400">Belum ada data patokan Kesiswaan yang dipetakan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
            <div class="pt-4 mt-4 border-t border-slate-100">{{ $attendances->links() }}</div>
        @endif
    </div>
</div>
@endsection
