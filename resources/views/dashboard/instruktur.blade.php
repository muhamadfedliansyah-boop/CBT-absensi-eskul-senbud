@extends('layouts.app')

@section('title', 'Dashboard Instruktur - SIBAS')

@section('content')
@php
    $userName = auth()->user()?->name ?? 'Instruktur';
    $today = \Carbon\Carbon::now('Asia/Jakarta')->toDateString();
    $activeTodaySchedule = $mySchedules->first(fn($s) => $s->isActiveForInstructor());
    $eskulNamesList = $myEskuls->pluck('name')->implode(', ') ?: 'Belum ada eskul diampu';
    $eskulCountsStr = $myEskuls->count() > 0 ? $myEskuls->map(fn($e) => ($e->students?->count() ?? 0) . ' ' . $e->name)->implode(' • ') : '0 Siswa';
    $totalStats = (int) ($stats['total'] ?? 0);
@endphp

<div class="space-y-6">
    <!-- 1. TOP BANNER WELCOME -->
    <div class="bg-gradient-to-r from-[#0077b6] via-[#005f9e] to-[#004e7c] rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-sky-950/10 relative overflow-hidden flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="space-y-3 relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/15 rounded-lg text-xs font-bold text-sky-100 backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-sky-300 animate-ping"></span>
                <span>SEMESTER GANJIL • Panel Instruktur Eskul &amp; Senbud</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">Selamat Datang, {{ $userName }}</h2>
            <p class="text-xs sm:text-sm text-sky-100/90 leading-relaxed font-medium">
                Mengampu <strong class="text-white font-bold">{{ $totalEskulsCount }} cabang kegiatan</strong> ({{ $totalStudentsCount }} siswa). Isi presensi &amp; unggah dokumentasi tepat waktu.
            </p>

            <div class="flex flex-wrap items-center gap-2.5 pt-1">
                @if($activeTodaySchedule)
                    <a href="/instruktur/presensi/{{ $activeTodaySchedule->id }}" class="px-4 py-2 bg-white text-slate-900 hover:bg-sky-50 rounded-xl text-xs font-extrabold transition-all shadow-md flex items-center gap-1.5">
                        <i class="bi bi-pencil-square text-sky-700"></i><span>Presensi Sesi Aktif Sekarang</span>
                    </a>
                @else
                    <a href="/riwayat-pertemuan" class="px-4 py-2 bg-white text-slate-900 hover:bg-sky-50 rounded-xl text-xs font-extrabold transition-all shadow-md flex items-center gap-1.5">
                        <i class="bi bi-clock-history text-sky-700"></i><span>Riwayat Pertemuan</span>
                    </a>
                @endif
                <a href="/instruktur/galeri" class="px-4 py-2 bg-white/15 hover:bg-white/25 text-white border border-white/20 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 backdrop-blur-md">
                    <i class="bi bi-images text-purple-300"></i><span>Buka Lib Foto ({{ $totalPhotos }})</span>
                </a>
                <a href="/instruktur/rekap" class="px-4 py-2 bg-white/15 hover:bg-white/25 text-white border border-white/20 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 backdrop-blur-md">
                    <i class="bi bi-file-earmark-spreadsheet text-emerald-300"></i><span>Rekap Kehadiran</span>
                </a>
            </div>
        </div>

        <div class="bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl p-4 sm:p-5 text-white shrink-0 relative z-10 flex items-center gap-4 shadow-inner">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-200">Waktu Server Presensi</div>
                <div class="text-2xl sm:text-3xl font-black tracking-tight mt-0.5 font-mono">
                    <span id="inst-live-time">{{ date('H:i') }}</span> <span class="text-xs font-bold text-sky-200">WIB</span>
                </div>
                <div class="text-[10px] text-sky-200 font-semibold mt-0.5">Presensi Otomatis SIBAS</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl shadow-inner shrink-0"><i class="bi bi-clock-history"></i></div>
        </div>
    </div>

    <!-- 2. FOUR METRIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">ESKUL DIAMPU</div>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-grid-3x3-gap-fill"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none">{{ $totalEskulsCount }} <span class="text-xs font-bold text-slate-400 font-sans">Unit Aktif</span></div>
                <div class="text-xs font-semibold text-slate-500 mt-2 truncate">{{ $eskulNamesList }}</div>
                <div class="text-[11px] font-bold text-sky-600 mt-1 flex items-center gap-1"><i class="bi bi-patch-check-fill"></i><span>SK Instruktur Resmi</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL MURID BINAAN</div>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-people-fill"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none">{{ $totalStudentsCount }} <span class="text-xs font-bold text-slate-400 font-sans">Siswa Terdaftar</span></div>
                <div class="text-xs font-semibold text-slate-500 mt-2 truncate">{{ $eskulCountsStr }}</div>
                <div class="text-[11px] font-bold text-emerald-600 mt-1 flex items-center gap-1"><i class="bi bi-check-circle-fill"></i><span>Terdata di Database</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">RATA-RATA KEHADIRAN</div>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none flex items-baseline gap-2"><span>{{ $averageAttendance }}%</span><span class="text-xs font-bold text-slate-400 font-mono">Hadir</span></div>
                <div class="text-xs font-bold text-emerald-600 mt-2">↗ Tingkat Kehadiran Keseluruhan</div>
                <div class="text-[11px] font-medium text-slate-400 mt-1 flex items-center gap-1"><i class="bi bi-check2-all text-emerald-600"></i><span>Target Sekolah (≥ 80%)</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">LIB FOTO DOKUMENTASI</div>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-images"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none">{{ $totalPhotos }} <span class="text-xs font-bold text-slate-400 font-sans">Foto Terkirim</span></div>
                <div class="text-xs font-semibold text-slate-500 mt-2">{{ $sessionsThisWeek }} Terjadwal</div>
                <div class="text-[11px] font-bold text-purple-700 mt-1 flex items-center gap-1">
                    <a href="/instruktur/galeri" class="hover:underline flex items-center gap-1"><i class="bi bi-arrow-right-circle-fill"></i><span>Buka Galeri Foto</span></a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. ATTENDANCE BREAKDOWN -->
    @if($totalStats > 0)
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-900">Distribusi Presensi Sesi Saya ({{ $totalStats }} Total Rekaman)</h4>
                    <p class="text-[11px] text-slate-400">Persentase rincian status kehadiran seluruh siswa di bawah bimbingan Anda.</p>
                </div>
                <a href="/instruktur/rekap" class="text-xs font-bold text-[#0077b6] hover:underline flex items-center gap-1"><span>Lihat Rekap Lengkap</span><i class="bi bi-chevron-right text-[10px]"></i></a>
            </div>
            <div class="w-full h-3 rounded-full bg-slate-100 flex overflow-hidden">
                <div style="width: {{ ($stats['hadir'] / $totalStats) * 100 }}%" class="bg-emerald-500"></div>
                <div style="width: {{ ($stats['sakit'] / $totalStats) * 100 }}%" class="bg-sky-500"></div>
                <div style="width: {{ ($stats['izin'] / $totalStats) * 100 }}%" class="bg-amber-500"></div>
                <div style="width: {{ ($stats['dispen'] / $totalStats) * 100 }}%" class="bg-purple-500"></div>
                <div style="width: {{ ($stats['alpa'] / $totalStats) * 100 }}%" class="bg-rose-500"></div>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-xs pt-1">
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span><span class="font-semibold text-slate-600">Hadir:</span><strong class="text-slate-900">{{ $stats['hadir'] }}</strong><span class="text-[11px] text-slate-400">({{ round(($stats['hadir'] / $totalStats) * 100) }}%)</span></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span><span class="font-semibold text-slate-600">Sakit:</span><strong class="text-slate-900">{{ $stats['sakit'] }}</strong></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span><span class="font-semibold text-slate-600">Izin:</span><strong class="text-slate-900">{{ $stats['izin'] }}</strong></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span><span class="font-semibold text-slate-600">Dispen:</span><strong class="text-slate-900">{{ $stats['dispen'] }}</strong></div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span><span class="font-semibold text-slate-600">Alpa:</span><strong class="text-slate-900">{{ $stats['alpa'] }}</strong></div>
            </div>
        </div>
    @endif

    <!-- 4. ESKUL YANG DIAMPU -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-lg font-black text-slate-900">Eskul &amp; Seni Budaya yang Anda Ajar</h3>
                <p class="text-xs text-slate-400 font-medium">Cabang kegiatan resmi yang ditugaskan kepada akun Anda oleh Administrator Kesiswaan.</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-400 font-semibold">Total Unit:</span>
                <span class="px-3 py-1 bg-sky-100 text-sky-800 font-bold rounded-full">{{ $myEskuls->count() }} Kegiatan</span>
            </div>
        </div>

        @if($myEskuls->count() === 0)
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-xs text-center space-y-3">
                <div class="w-14 h-14 bg-sky-50 text-sky-700 rounded-2xl flex items-center justify-center mx-auto text-2xl"><i class="bi bi-mortarboard"></i></div>
                <h4 class="text-base font-black text-slate-900">Belum Ada Ekstrakurikuler yang Ditugaskan</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">Akun Anda belum ditetapkan oleh Administrator Kesiswaan sebagai pengampu cabang eskul atau seni budaya.</p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($myEskuls as $eskul)
                    @php
                        $studentCount = $eskul->students?->count() ?? 0;
                        $latestSchedule = $eskul->schedules?->first();
                        $scheduleCount = $eskul->schedules?->count() ?? 0;
                        $stat = collect($eskulStats)->firstWhere('id', $eskul->id);
                        $rate = $stat['attendance_rate'] ?? 0;
                        $photosCount = $stat['photos_count'] ?? 0;
                        $eIcon = $eskul->type === 'SENBUD' ? 'bi-palette-fill' : ($eskul->type === 'PRAMUKA' ? 'bi-compass-fill' : 'bi-award-fill');
                    @endphp
                    <div class="bg-white rounded-3xl p-6 border-t-4 border-t-[#0077b6] border border-slate-200/80 shadow-xs space-y-5 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center text-2xl shrink-0"><i class="bi {{ $eIcon }}"></i></div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-0.5 bg-sky-50 text-sky-700 text-[10px] font-extrabold rounded-md uppercase">{{ $eskul->type }}</span>
                                        @if($latestSchedule)
                                            <span class="px-2.5 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-md"><i class="bi bi-calendar3"></i> {{ $latestSchedule->activity_date }}</span>
                                        @endif
                                    </div>
                                    <h4 class="text-lg font-black text-slate-900 mt-1">{{ $eskul->name }}</h4>
                                    <p class="text-xs font-semibold text-slate-400">{{ $studentCount }} Siswa Aktif Terdaftar • {{ $scheduleCount }} Pertemuan</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-lg font-black text-emerald-600 font-mono leading-none">{{ $rate }}%</div>
                                <div class="text-[10px] font-bold text-slate-400 mt-0.5">Kehadiran</div>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] font-semibold text-slate-500"><span>Tingkat Kehadiran Siswa</span><span class="font-bold text-slate-700">{{ $rate }}%</span></div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden"><div class="bg-[#0077b6] h-2 rounded-full transition-all" style="width: {{ min(100, $rate) }}%"></div></div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3.5">
                            <div class="w-16 h-14 rounded-xl bg-gradient-to-tr from-sky-800 to-sky-600 text-white flex flex-col items-center justify-center shrink-0 shadow-xs">
                                <i class="bi bi-clock-history text-lg"></i><span class="text-[9px] font-black uppercase mt-0.5">Sesi</span>
                            </div>
                            <div class="overflow-hidden flex-1">
                                <div class="flex items-center justify-between">
                                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700">{{ $latestSchedule ? 'Pertemuan: ' . $latestSchedule->activity_date : 'Belum Ada Jadwal' }}</div>
                                    @if($photosCount > 0)
                                        <span class="text-[10px] font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded flex items-center gap-1"><i class="bi bi-image"></i> {{ $photosCount }} Foto</span>
                                    @endif
                                </div>
                                <div class="font-extrabold text-xs text-slate-900 truncate mt-0.5">
                                    {{ $latestSchedule ? (($latestSchedule->start_time ?? '') . ' - ' . ($latestSchedule->end_time ?? '') . ' (' . ($latestSchedule->location ?? 'Ruang Standar') . ')') : 'Jadwal belum ditambahkan Admin' }}
                                </div>
                                <div class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $latestSchedule?->material_text ?? 'Materi pembelajaran belum diisi' }}</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-1">
                            @if($latestSchedule && $latestSchedule->isActiveForInstructor())
                                <a href="/instruktur/presensi/{{ $latestSchedule->id }}" class="flex-1 py-2.5 px-4 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-extrabold transition-all shadow-md shadow-sky-900/15 flex items-center justify-center gap-2"><i class="bi bi-pencil-square"></i><span>Input Presensi</span></a>
                            @else
                                <a href="/riwayat-pertemuan?eskul_id={{ $eskul->id }}" class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-extrabold transition-all flex items-center justify-center gap-2" title="Buka hanya saat {{ $eskul->activeWindowLabel() }}"><i class="bi bi-lock-fill text-slate-400"></i><span>{{ $eskul->day_of_week ? 'Buka ' . $eskul->day_name : 'Lihat Riwayat' }}</span></a>
                            @endif
                            <a href="/instruktur/rekap?eskul_id={{ $eskul->id }}" class="py-2.5 px-3.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5"><i class="bi bi-file-earmark-spreadsheet"></i><span>Rekap</span></a>
                            <a href="/instruktur/galeri?eskul_id={{ $eskul->id }}" class="py-2.5 px-3.5 bg-purple-50 hover:bg-purple-100 text-purple-800 border border-purple-200 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5"><i class="bi bi-images"></i><span>Lib Foto</span></a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 5. BOTTOM: MAKLUMAT & AGENDA -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white rounded-3xl p-6 border-l-4 border-l-amber-500 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-base"><i class="bi bi-megaphone-fill"></i></div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-wider text-slate-400">MAKLUMAT KESISWAAN</div>
                            <h4 class="text-xs font-black text-slate-900">Batas Presensi &amp; Foto Hari Ini</h4>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 bg-amber-500 text-white rounded text-[10px] font-black uppercase">PENTING</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-amber-50/50 border border-amber-200/60 space-y-2">
                    <div class="text-xs font-black text-amber-900 flex items-center gap-1.5"><i class="bi bi-alarm-fill text-amber-700"></i><span>Tenggat Pukul 17.00 WIB</span></div>
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">"Bapak/Ibu Instruktur, mohon pastikan seluruh presensi dan minimal 2 foto bukti fisik kegiatan (suasana kelas &amp; hasil karya) telah diunggah ke sistem sebelum pukul 17.00 WIB untuk rekapitulasi surat pertanggungjawaban honorarium mingguan."</p>
                    <div class="pt-2 border-t border-amber-200/60 flex items-center justify-between text-[11px]"><strong class="text-slate-800">Bu Elvia, M.Pd.</strong><span class="text-slate-500">Waka Kesiswaan SIM-ESKUL</span></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-900 to-indigo-900 text-white rounded-3xl p-6 shadow-md space-y-3">
                <div class="flex items-center justify-between"><span class="px-2.5 py-1 bg-white/15 rounded-lg text-[10px] font-extrabold uppercase text-purple-200">FITUR BARU</span><i class="bi bi-camera-fill text-xl text-purple-300"></i></div>
                <h4 class="text-base font-extrabold">Library Foto Dokumentasi</h4>
                <p class="text-xs text-purple-100/80 leading-relaxed">Seluruh foto bukti kegiatan yang Anda kirim tersimpan rapi dan dapat ditinjau kembali kapan saja di menu Lib Foto.</p>
                <a href="/instruktur/galeri" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white text-purple-950 hover:bg-purple-50 rounded-xl text-xs font-bold transition-all shadow-xs"><span>Buka Library Foto ({{ $totalPhotos }})</span><i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Agenda &amp; Jadwal Sesi Pertemuan</h3>
                        <p class="text-xs text-slate-400 font-medium">Daftar pertemuan eskul binaan Anda di semester berjalan</p>
                    </div>
                    <span class="px-3 py-1 bg-sky-100/70 text-sky-800 rounded-full text-[10px] font-extrabold">{{ $mySchedules->count() }} Jadwal Tersedia</span>
                </div>

                <div class="space-y-3">
                    @forelse($mySchedules->take(6) as $sch)
                        @php
                            $isPast = $sch->activity_date < $today;
                            $isToday = $sch->activity_date === $today;
                            $hasPhoto = !empty($sch->photo_url);
                            $attCount = $sch->attendances?->count() ?? 0;
                        @endphp
                        <div class="p-4 rounded-2xl border space-y-2 {{ $isToday ? 'bg-sky-50/40 border-sky-200/70 shadow-xs' : ($isPast ? 'bg-slate-50 border-slate-100' : 'bg-emerald-50/30 border-emerald-200/50') }}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl text-white flex flex-col items-center justify-center font-black text-xs shrink-0 shadow-xs {{ $isToday ? 'bg-[#0077b6]' : ($isPast ? 'bg-slate-500' : 'bg-emerald-700') }}">
                                        <span class="text-[8px] opacity-75 leading-none uppercase">{{ $sch->eskul?->type ?? 'SKL' }}</span>
                                        <i class="bi bi-calendar3 text-sm leading-none mt-0.5"></i>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-900 flex items-center gap-2">
                                            <span>{{ $sch->activity_date }} • {{ $sch->eskul?->name ?? '-' }}</span>
                                            @if($hasPhoto)<span class="text-purple-600 text-[11px]" title="Foto dokumentasi sudah diunggah"><i class="bi bi-image-fill"></i></span>@endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 font-medium">{{ $sch->start_time ? ($sch->start_time . ' - ' . $sch->end_time) : 'Jam belum ditentukan' }}{{ $sch->location ? ' • ' . $sch->location : '' }}</div>
                                        @if($sch->material_text)<div class="text-[10px] text-slate-400 mt-0.5 line-clamp-1">{{ $sch->material_text }}</div>@endif
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1.5 shrink-0">
                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black {{ $isToday ? 'bg-emerald-100 text-emerald-800' : ($isPast ? 'bg-slate-200 text-slate-600' : 'bg-sky-100 text-sky-800') }}">
                                        {{ $isToday ? 'Hari Ini' : ($isPast ? ($attCount > 0 ? 'Sudah Diabsen' : 'Selesai') : 'Mendatang') }}
                                    </span>
                                    <div class="flex gap-1">
                                        @if($sch->isActiveForInstructor())
                                            <a href="/instruktur/presensi/{{ $sch->id }}" class="px-2.5 py-1 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-lg text-[10px] font-bold transition-all">Presensi</a>
                                            <a href="/instruktur/jadwal/materi/{{ $sch->id }}" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-[10px] font-bold transition-all" title="Materi &amp; Foto"><i class="bi bi-camera"></i></a>
                                        @else
                                            <a href="/riwayat-pertemuan/{{ $sch->id }}" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-bold transition-all flex items-center gap-1"><i class="bi bi-eye"></i> Riwayat</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400 text-xs font-medium"><i class="bi bi-calendar-x text-2xl block mb-2"></i>Belum ada jadwal yang dibuat Admin untuk eskul Anda.</div>
                    @endforelse
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="/instruktur/rekap" class="font-bold text-[#0077b6] hover:text-[#004e7c] flex items-center gap-1.5"><i class="bi bi-file-earmark-spreadsheet-fill text-sm text-emerald-600"></i><span>Buka Rekap Lengkap &amp; Persentase Siswa</span></a>
                    <span class="text-slate-400 font-medium text-[11px]">SIBAS Panel Instruktur</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('inst-live-time');
    function updateClock() {
        const d = new Date();
        if (el) el.textContent = String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0');
    }
    updateClock();
    setInterval(updateClock, 1000);
});
</script>
@endpush
