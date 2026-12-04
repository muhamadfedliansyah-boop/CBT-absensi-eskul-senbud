@extends('layouts.app')

@section('title', 'Portal Kehadiran Khusus PS - SIBAS')

@section('content')
@php
    $items = method_exists($attendances, 'items') ? $attendances->items() : $attendances;
@endphp
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-slate-400">Pembimbing Siswa (PS) <i class="bi bi-chevron-right text-[10px] mx-1"></i> Portal Kehadiran Rayon</div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Halaman Khusus PS — Kehadiran Eskul &amp; Senbud Rayon</h2>
            <p class="text-xs text-slate-500">Pantau dan perbarui kehadiran siswa rayon binaan Anda, termasuk patokan awal dari Kesiswaan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="/ps/dispensasi" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold flex items-center gap-1.5">
                <i class="bi bi-file-earmark-medical text-[#0077b6]"></i><span>Input Dispensasi</span>
            </a>
            <a href="/ps/export" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-xs">
                <i class="bi bi-download"></i><span>Export Rayon (.xlsx)</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Catatan Rayon</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-emerald-600">Hadir</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['hadir'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-sky-600">Sakit / Izin / Dispen</div>
            <div class="text-2xl font-black text-[#0077b6] mt-1">{{ $stats['sakit_izin'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-rose-600">Alpa</div>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $stats['alpa'] }}</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
        <form method="GET" action="/ps/kehadiran" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs items-end">
            <div>
                <label class="font-bold text-slate-700">Rayon Binaan</label>
                <select name="rayon_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">Semua Rayon Saya</option>
                    @foreach($allowedRayons as $ry)
                        <option value="{{ $ry->id }}" {{ (string)$rayonFilter === (string)$ry->id ? 'selected' : '' }}>{{ $ry->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Cabang Eskul / Senbud</label>
                <select name="eskul_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">Semua Cabang</option>
                    @foreach($eskuls as $es)
                        <option value="{{ $es->id }}" {{ (string)$eskulFilter === (string)$es->id ? 'selected' : '' }}>{{ $es->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Tanggal</label>
                <input type="date" name="date" value="{{ $dateFilter }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
            </div>
            <div>
                <label class="font-bold text-slate-700">Status</label>
                <select name="status" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">Semua Status</option>
                    @foreach(['HADIR','SAKIT','IZIN','ALPA','DISPEN'] as $stOpt)
                        <option value="{{ $stOpt }}" {{ $statusFilter === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Cari NIS / Nama</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama/NIS..." class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-slate-900 text-white rounded-xl font-bold">Filter</button>
                <a href="/ps/kehadiran" class="py-2 px-3 bg-slate-100 text-slate-600 rounded-xl font-bold">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Siswa &amp; Rayon</th>
                        <th class="py-3 px-3">Cabang Eskul/Senbud</th>
                        <th class="py-3 px-3">Patokan Kesiswaan</th>
                        <th class="py-3 px-3">Status &amp; Absen Ulang PS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $att)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-3 font-mono text-slate-600 whitespace-nowrap">{{ $att->schedule->activity_date ?? '-' }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $att->student->name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $att->student->nis ?? '-' }} • {{ $att->student?->rayon?->name ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $att->schedule?->eskul?->name ?? '-' }}</div>
                                <span class="text-[10px] font-bold text-[#0077b6] uppercase">{{ $att->schedule?->eskul?->type ?? '' }}</span>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if($att->initial_status)
                                    <span class="px-2 py-0.5 bg-sky-50 text-sky-700 border border-sky-200 rounded-md text-[10px] font-bold">Awal: {{ $att->initial_status }}</span>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3">
                                <form method="POST" action="/ps/kehadiran/{{ $att->id }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    <select name="status" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold">
                                        @foreach(['HADIR','SAKIT','IZIN','ALPA','DISPEN'] as $opt)
                                            <option value="{{ $opt }}" {{ $att->status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="notes" value="{{ $att->notes }}" placeholder="Catatan PS..." class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs w-40" />
                                    <button type="submit" class="px-3 py-1.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-[11px] font-bold shadow-xs">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-400">Belum ada data kehadiran untuk siswa rayon Anda.</td></tr>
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
