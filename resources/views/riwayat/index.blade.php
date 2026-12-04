@extends('layouts.app')

@section('title', 'Riwayat Pertemuan per Tanggal - SIBAS')

@section('content')
@php
    $safeRows = $schedules instanceof \Illuminate\Pagination\AbstractPaginator ? collect($schedules->items()) : collect($schedules ?? []);
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Riwayat Pertemuan Eskul per Tanggal</h2>
            <p class="text-xs text-slate-500 mt-0.5">Klik baris pertemuan pada tabel untuk langsung melihat daftar hadir siswa pada tanggal tersebut. {{ ($canEditAnytime ?? false) ? 'Sebagai Admin, Anda dapat mengubah presensi kapan saja.' : 'Mode lihat saja (perubahan hanya dibuka oleh Admin atau saat jam kegiatan berlangsung).' }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="/riwayat-pertemuan" class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 flex-1">
            <select name="eskul_id" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none">
                <option value="">Semua Cabang Eskul / Senbud</option>
                @foreach($eskuls as $es)
                    <option value="{{ $es->id }}" @selected((string)($eskulId ?? '') === (string)$es->id)>{{ $es->name }} ({{ $es->type }})</option>
                @endforeach
            </select>

            <input type="date" name="date" value="{{ $dateFilter ?? '' }}" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none" />

            <div class="relative flex-1 max-w-xs">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari eskul, tanggal, materi..." class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none" />
            </div>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold whitespace-nowrap">Filter</button>
            @if(!empty($eskulId) || !empty($dateFilter) || !empty($search))
                <a href="/riwayat-pertemuan" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold text-center whitespace-nowrap">Reset</a>
            @endif
        </div>
    </form>

    <!-- Clickable History Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-black text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-3.5">Tanggal Pertemuan</th>
                        <th class="px-4 py-3.5">Cabang Eskul / Senbud</th>
                        <th class="px-4 py-3.5">Jam &amp; Lokasi</th>
                        <th class="px-4 py-3.5">Instruktur</th>
                        <th class="px-4 py-3.5">Kehadiran</th>
                        <th class="px-4 py-3.5">Dokumentasi</th>
                        <th class="px-4 py-3.5 text-right">Daftar Hadir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($safeRows as $sch)
                        @php
                            $dayName = \Carbon\Carbon::parse($sch->activity_date)->locale('id')->translatedFormat('l');
                            $formattedDate = \Carbon\Carbon::parse($sch->activity_date)->locale('id')->translatedFormat('d M Y');
                            $totalAtt = (int)($sch->attendances_count ?? 0);
                            $hadir = (int)($sch->hadir_count ?? 0);
                            $rowUrl = '/riwayat-pertemuan/' . $sch->id;
                        @endphp
                        <tr
                            onclick="window.location='{{ $rowUrl }}'"
                            class="cursor-pointer hover:bg-sky-50/60 transition-colors group"
                        >
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="font-black text-slate-900 group-hover:text-[#0077b6]">{{ $formattedDate }}</div>
                                <div class="text-[10px] font-bold text-slate-400">{{ $dayName }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-extrabold text-slate-900">{{ $sch->eskul->name ?? '-' }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[9px] font-bold uppercase">{{ $sch->eskul->type ?? 'ESKUL' }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">
                                <div class="font-mono text-[11px]">{{ substr((string)$sch->start_time, 0, 5) }} - {{ substr((string)$sch->end_time, 0, 5) }} WIB</div>
                                <div class="text-[10px] text-slate-400">{{ $sch->location ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-slate-700">{{ $sch->eskul->instruktur->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($totalAtt > 0)
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold">
                                        {{ $hadir }} / {{ $totalAtt }} Hadir
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-full text-[10px] font-bold">Belum Diabsen</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($sch->photo_url)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-full text-[10px] font-bold">
                                        <i class="bi bi-image-fill"></i> Ada Foto
                                    </span>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap" onclick="event.stopPropagation()">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ $rowUrl }}" class="px-3 py-1.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-[11px] font-bold transition-all">
                                        Lihat Siswa <i class="bi bi-arrow-right ml-0.5"></i>
                                    </a>
                                    @if($canEditAnytime ?? false)
                                        <a href="/instruktur/presensi/{{ $sch->id }}" class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-xl text-[11px] font-bold transition-all" title="Ubah Presensi (Admin)">
                                            <i class="bi bi-pencil-square"></i> Ubah
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                <i class="bi bi-calendar-x text-3xl block mb-2"></i>
                                <span class="text-xs font-bold">Belum ada riwayat tanggal pertemuan yang sesuai filter.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($schedules instanceof \Illuminate\Pagination\AbstractPaginator && $schedules->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/40">
                {{ $schedules->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
