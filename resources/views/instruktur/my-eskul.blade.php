@extends('layouts.app')

@section('title', 'Ekstrakurikuler Saya')

@section('content')
@php
    $safeEskuls = collect($myEskuls ?? []);
    $isAdminUser = auth()->user()?->hasRole(['admin']) ?? false;
@endphp

<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Cabang Eskul &amp; Seni Budaya Binaan</h2>
            <p class="text-xs text-slate-500">
                Presensi &amp; kamera foto hanya dibuka sesuai hari dan jam kegiatan (+30 menit toleransi). Untuk melihat daftar hadir tanggal sebelumnya, buka Riwayat Pertemuan.
            </p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <a href="/riwayat-pertemuan" class="px-3.5 py-2 bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Pertemuan</span>
            </a>
            <a href="/instruktur/galeri" class="px-3.5 py-2 bg-purple-50 text-purple-700 hover:bg-purple-100 border border-purple-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-images"></i>
                <span>Buka Lib Foto</span>
            </a>
            <a href="/instruktur/rekap" class="px-3.5 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Rekap Nilai &amp; Kehadiran</span>
            </a>
        </div>
    </div>

    @if($safeEskuls->isEmpty())
        <div class="bg-white rounded-3xl p-12 border border-slate-200/80 shadow-xs text-center space-y-3">
            <div class="w-16 h-16 bg-sky-50 text-sky-700 rounded-2xl flex items-center justify-center mx-auto text-3xl">
                <i class="bi bi-award"></i>
            </div>
            <h3 class="text-base font-black text-slate-900">Belum Ada Eskul yang Ditugaskan</h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Akun Anda belum ditetapkan oleh Administrator Kesiswaan untuk mengampu cabang eskul atau seni budaya. Silakan hubungi admin kesiswaan.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($safeEskuls as $eskul)
                @php
                    $studentCount = $eskul->students ? $eskul->students->count() : 0;
                    $scheduleCount = $eskul->schedules ? $eskul->schedules->count() : 0;
                    $isEskulActiveNow = $eskul->isWithinActiveWindow();
                @endphp
                <div class="bg-white rounded-3xl p-6 border-t-4 border-t-[#0077b6] border border-slate-200/80 shadow-xs space-y-5 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            @if($eskul->type === 'SENBUD')
                                <span class="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-full text-[10px] font-extrabold flex items-center gap-1">
                                    <i class="bi bi-palette-fill text-purple-500"></i>
                                    <span>Seni Budaya</span>
                                </span>
                            @elseif($eskul->type === 'PRODUKTIF' || $eskul->type === 'ESKUL_PRODUKTIF')
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold flex items-center gap-1">
                                    <i class="bi bi-laptop text-emerald-500"></i>
                                    <span>Produktif</span>
                                </span>
                            @elseif($eskul->type === 'PRAMUKA')
                                <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-[10px] font-extrabold flex items-center gap-1">
                                    <i class="bi bi-compass-fill text-amber-500"></i>
                                    <span>Pramuka</span>
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200 rounded-full text-[10px] font-extrabold flex items-center gap-1">
                                    <i class="bi bi-award-fill text-sky-500"></i>
                                    <span>Ekstrakurikuler</span>
                                </span>
                            @endif
                            <span class="text-xs font-bold text-slate-500">{{ $studentCount }} Siswa Terdaftar</span>
                        </div>

                        <div>
                            <h3 class="text-lg font-black text-slate-900">{{ $eskul->name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5 font-medium">
                                @if($eskul->day_of_week)
                                    Jadwal Rutin: <strong class="text-[#0077b6]">Setiap {{ $eskul->day_name }}</strong>
                                    ({{ substr((string)$eskul->start_time, 0, 5) }} - {{ substr((string)$eskul->end_time, 0, 5) }} WIB • {{ $eskul->location ?: 'Ruang Reguler' }})
                                @else
                                    Jadwal mingguan belum diatur Admin • {{ $scheduleCount }} Pertemuan Tercatat
                                @endif
                            </p>
                            @if($isEskulActiveNow)
                                <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-[11px] font-extrabold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Sesi Sedang Berlangsung — Presensi &amp; Foto Dibuka
                                </div>
                            @elseif($eskul->day_of_week && !$isAdminUser)
                                <div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-semibold">
                                    <i class="bi bi-lock-fill text-slate-400"></i> Presensi &amp; foto terkunci di luar {{ $eskul->activeWindowLabel() }}
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100">
                            <a href="/riwayat-pertemuan?eskul_id={{ $eskul->id }}" class="px-3 py-1.5 bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1">
                                <i class="bi bi-clock-history"></i>
                                <span>Riwayat Pertemuan</span>
                            </a>
                            <a href="/instruktur/rekap?eskul_id={{ $eskul->id }}" class="px-3 py-1.5 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1">
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                                <span>Rekap Kehadiran</span>
                            </a>
                            <a href="/instruktur/galeri?eskul_id={{ $eskul->id }}" class="px-3 py-1.5 bg-purple-50 text-purple-800 hover:bg-purple-100 border border-purple-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1">
                                <i class="bi bi-images"></i>
                                <span>Lib Foto</span>
                            </a>
                            @if($eskul->type === 'PRAMUKA')
                                <a href="/instruktur/sangga/{{ $eskul->id }}" class="px-3 py-1.5 bg-sky-50 text-sky-800 hover:bg-sky-100 border border-sky-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1">
                                    <i class="bi bi-diagram-3"></i>
                                    <span>Sangga</span>
                                </a>
                            @endif
                        </div>

                        <div class="space-y-2">
                            <div class="text-xs font-bold text-slate-700 flex items-center justify-between">
                                <span>Daftar Sesi Pertemuan:</span>
                                <span class="text-[11px] text-slate-400 font-normal">{{ $scheduleCount }} Sesi</span>
                            </div>
                            <div class="space-y-2 max-h-56 overflow-y-auto custom-scrollbar pr-1">
                                @forelse($eskul->schedules ?? [] as $sch)
                                    @php
                                        $canInputSession = $isAdminUser || $sch->isActiveForInstructor();
                                    @endphp
                                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-between text-xs hover:bg-slate-100/80 transition-colors">
                                        <div class="overflow-hidden pr-2">
                                            <div class="font-extrabold text-slate-800 flex items-center gap-2">
                                                <span>{{ \Carbon\Carbon::parse($sch->activity_date)->locale('id')->translatedFormat('l, d M Y') }}</span>
                                                @if($sch->photo_url)
                                                    <span class="text-purple-600 text-[10px]" title="Foto terunggah">
                                                        <i class="bi bi-image-fill"></i>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-slate-500 truncate">
                                                {{ substr((string)$sch->start_time, 0, 5) }} - {{ substr((string)$sch->end_time, 0, 5) }} WIB • {{ $sch->location ?: ($eskul->location ?: 'Ruang Reguler') }}
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            @if($canInputSession)
                                                <a href="/instruktur/presensi/{{ $sch->id }}" class="px-3 py-1.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-xs active:scale-95">
                                                    Absen
                                                </a>
                                                <a href="/instruktur/jadwal/materi/{{ $sch->id }}" class="p-1.5 bg-white hover:bg-slate-200 text-slate-600 border border-slate-200 rounded-xl text-xs transition-all" title="Materi &amp; Dokumentasi">
                                                    <i class="bi bi-camera"></i>
                                                </a>
                                            @else
                                                <a href="/riwayat-pertemuan/{{ $sch->id }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-[11px] font-bold transition-all flex items-center gap-1">
                                                    <i class="bi bi-eye"></i><span>Lihat Hadir</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-xs text-slate-400 py-4 text-center bg-slate-50 rounded-2xl">
                                        Belum ada sesi pertemuan tercatat untuk cabang ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
