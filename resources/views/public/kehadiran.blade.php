@extends('layouts.guest')

@section('title', 'Portal Publik Kehadiran Eskul & Senbud - SIBAS')

@section('content')
@php
    $items = method_exists($attendances, 'items') ? $attendances->items() : $attendances;
    $statusBadge = [
        'HADIR' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'SAKIT' => 'bg-sky-50 text-sky-700 border-sky-200',
        'IZIN' => 'bg-amber-50 text-amber-700 border-amber-200',
        'ALPA' => 'bg-rose-50 text-rose-700 border-rose-200',
        'DISPEN' => 'bg-purple-50 text-purple-700 border-purple-200',
    ];
@endphp
<div class="min-h-screen bg-[#fafbfc] text-slate-800 flex flex-col">
    <!-- Public Top Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/70 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2.5 shrink-0">
                <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-black text-xs shadow-sm">
                    <i class="bi bi-shield-check"></i>
                </div>
                <span class="font-extrabold text-base tracking-tight text-slate-900">sibas<span class="text-sky-500">.</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-2 text-xs font-bold">
                <a href="/" class="px-3.5 py-1.5 rounded-full text-slate-600 hover:bg-slate-100">Beranda Portal</a>
                <a href="/kehadiran" class="px-4 py-1.5 rounded-full bg-[#1a73e8] text-white shadow-xs">Kehadiran Eskul &amp; Senbud</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="/dashboard" class="px-4 py-2 rounded-full bg-[#1a73e8] hover:bg-[#1557b0] text-white text-xs font-bold flex items-center gap-1.5">
                        <span>Dashboard</span><i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <a href="/login" class="px-4 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-1.5">
                        <span>Login Staf</span><i class="bi bi-box-arrow-in-right"></i>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Title -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-[#0077b6] text-[11px] font-extrabold mb-2">
                    <i class="bi bi-broadcast"></i> PORTAL PUBLIK KEHADIRAN TERBUKA
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Daftar Kehadiran Siswa Eskul &amp; Senbud</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Transparansi kehadiran siswa per cabang Ekstrakurikuler, Seni Budaya, Produktif, Pramuka, dan Rayon Pembimbing Siswa (PS) tanpa perlu login.</p>
            </div>
            <div class="text-xs font-bold text-slate-500 shrink-0">
                Tingkat Hadir: <span class="text-lg font-black text-emerald-700">{{ $stats['pct'] }}%</span>
            </div>
        </div>

        <!-- KPI Summary -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Tercatat</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-emerald-200/70 shadow-xs">
                <div class="text-[10px] font-extrabold uppercase text-emerald-600">Hadir</div>
                <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['hadir'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-sky-200/70 shadow-xs">
                <div class="text-[10px] font-extrabold uppercase text-sky-600">Sakit</div>
                <div class="text-2xl font-black text-sky-700 mt-1">{{ $stats['sakit'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-amber-200/70 shadow-xs">
                <div class="text-[10px] font-extrabold uppercase text-amber-600">Izin</div>
                <div class="text-2xl font-black text-amber-700 mt-1">{{ $stats['izin'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-rose-200/70 shadow-xs">
                <div class="text-[10px] font-extrabold uppercase text-rose-600">Alpa</div>
                <div class="text-2xl font-black text-rose-600 mt-1">{{ $stats['alpa'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-purple-200/70 shadow-xs">
                <div class="text-[10px] font-extrabold uppercase text-purple-600">Dispensasi</div>
                <div class="text-2xl font-black text-purple-700 mt-1">{{ $stats['dispen'] }}</div>
            </div>
        </div>

        <!-- Category Tabs + Filter Bar -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                @foreach(['ALL' => 'Semua Kategori', 'ESKUL' => 'Ekstrakurikuler', 'SENBUD' => 'Seni Budaya', 'PRODUKTIF' => 'Eskul Produktif', 'PRAMUKA' => 'Pramuka'] as $tKey => $tLabel)
                    <a href="{{ request()->fullUrlWithQuery(['type' => $tKey, 'page' => null]) }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-extrabold transition-colors {{ $typeFilter === $tKey ? 'bg-[#0077b6] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $tLabel }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="/kehadiran" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs items-end">
                <input type="hidden" name="type" value="{{ $typeFilter }}" />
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
                    <label class="font-bold text-slate-700">Rayon &amp; Pembimbing (PS)</label>
                    <select name="rayon_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                        <option value="">Semua Rayon / PS</option>
                        @foreach($rayons as $ry)
                            <option value="{{ $ry->id }}" {{ (string)$rayonFilter === (string)$ry->id ? 'selected' : '' }}>{{ $ry->name }}{{ $ry->pembimbingSiswa ? ' (' . $ry->pembimbingSiswa->name . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700">Tanggal Pertemuan</label>
                    <input type="date" name="date" value="{{ $dateFilter }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
                </div>
                <div>
                    <label class="font-bold text-slate-700">Status Kehadiran</label>
                    <select name="status" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                        <option value="">Semua Status</option>
                        @foreach(['HADIR','SAKIT','IZIN','ALPA','DISPEN'] as $stOpt)
                            <option value="{{ $stOpt }}" {{ $statusFilter === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700">Cari NIS / Nama Siswa</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Ketik NIS atau nama..." class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 bg-slate-900 text-white rounded-xl font-bold">Terapkan</button>
                    <a href="/kehadiran" class="py-2 px-3 bg-slate-100 text-slate-600 rounded-xl font-bold">Reset</a>
                </div>
            </form>
        </div>

        <!-- Ringkasan Pertemuan Terbaru (Klik untuk filter tanggal & cabang) -->
        @if($sessionsSummary->isNotEmpty())
            <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                <div class="text-xs font-black text-slate-900 flex items-center justify-between">
                    <span><i class="bi bi-calendar2-check text-[#0077b6] mr-1.5"></i>Ringkasan Pertemuan Terbaru (Klik untuk filter daftar hadir sesi tsb)</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach($sessionsSummary->take(8) as $ses)
                        <a href="/kehadiran?eskul_id={{ $ses->eskul_id }}&date={{ $ses->activity_date }}" class="p-3.5 rounded-2xl border border-slate-200 hover:border-[#0077b6] hover:bg-sky-50/40 transition-all block">
                            <div class="flex items-center justify-between text-[10px] font-bold text-slate-400">
                                <span>{{ \Carbon\Carbon::parse($ses->activity_date)->locale('id')->translatedFormat('d M Y') }}</span>
                                <span class="text-[#0077b6] uppercase">{{ $ses->eskul->type ?? '' }}</span>
                            </div>
                            <div class="font-extrabold text-xs text-slate-900 mt-0.5 truncate">{{ $ses->eskul->name ?? '-' }}</div>
                            <div class="flex items-center justify-between mt-2 text-[11px] font-semibold">
                                <span class="text-emerald-700">{{ $ses->hadir_count }} Hadir</span>
                                <span class="text-slate-400">dari {{ $ses->attendances_count }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Public Attendance Table -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Cabang &amp; Instruktur</th>
                            <th class="py-3 px-4">NIS &amp; Nama Siswa</th>
                            <th class="py-3 px-4">Rayon &amp; PS</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Sumber &amp; Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($items as $att)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $att->schedule->activity_date ?? '-' }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $att->schedule?->eskul?->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400 font-semibold">{{ $att->schedule?->eskul?->type ?? '' }} • {{ $att->schedule?->eskul?->instruktur?->name ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $att->student->name ?? '-' }}</div>
                                    <div class="text-[10px] font-mono text-slate-400">{{ $att->student->nis ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-700">{{ $att->student?->rayon?->name ?? '-' }}</div>
                                    @if($att->student?->rayon?->pembimbingSiswa)
                                        <div class="text-[10px] text-slate-400">PS: {{ $att->student->rayon->pembimbingSiswa->name }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold border {{ $statusBadge[$att->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $att->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">
                                    <div class="text-[10px] font-extrabold text-slate-600">
                                        {{ $att->source ?? 'INSTRUKTUR' }}
                                        @if($att->initial_status)
                                            <span class="text-sky-700">(Patokan Kesiswaan: {{ $att->initial_status }})</span>
                                        @endif
                                    </div>
                                    @if($att->notes)
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $att->notes }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-12 text-center text-slate-400">Belum ada catatan kehadiran untuk filter yang dipilih.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
                <div class="pt-4 mt-4 border-t border-slate-100">{{ $attendances->links() }}</div>
            @endif
        </div>
    </main>
</div>
@endsection
