@extends('layouts.app')

@section('title', 'Jadwal Rutin Mingguan')

@section('content')
@php
    $safeSchedules = $schedules instanceof \Illuminate\Pagination\AbstractPaginator ? collect($schedules->items()) : collect($schedules ?? []);
    $safeEskuls = collect($eskuls ?? []);
    $daysMap = \App\Models\Eskul::DAY_NAMES;
    $typeFilter = $typeFilter ?? 'ALL';
    $dayFilter = $dayFilter ?? '';
    $search = $search ?? '';
@endphp

<div class="space-y-6">
    <!-- Hero Banner -->
    <div class="bg-linear-to-br from-[#0077b6] via-[#005f93] to-[#023e8a] rounded-3xl p-6 sm:p-7 text-white shadow-xl shadow-sky-900/15 relative overflow-hidden">
        <div class="flex flex-col gap-5 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/15 backdrop-blur-xs rounded-full text-[11px] font-bold mb-2.5">
                    <i class="bi bi-calendar2-week"></i> Jadwal Rutin Mingguan (Otomatis Berulang Tiap Minggu)
                </span>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Jadwal Hari Ekskul, Senbud &amp; Produktif</h1>
                <p class="text-xs sm:text-sm text-sky-100/90 mt-1.5 leading-relaxed">
                    Cukup atur <strong>1 hari rutin per minggu</strong> untuk setiap cabang. Presensi &amp; kamera foto otomatis terbuka untuk Instruktur hanya pada hari &amp; jam tersebut (+30 menit toleransi).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="openHelpModal()" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-bold backdrop-blur-xs transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-info-circle"></i>
                    <span>Format Excel</span>
                </button>

                <form id="importSchedulesForm" method="POST" action="/admin/import/schedules" enctype="multipart/form-data" class="inline">
                    @csrf
                    <input type="file" id="importScheduleFile" name="file" accept=".xlsx,.xls,.csv" class="sr-only" onchange="if(this.files.length) document.getElementById('importSchedulesForm').submit();" />
                    <label for="importScheduleFile" class="cursor-pointer px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-extrabold shadow-md shadow-emerald-950/20 transition-all flex items-center gap-1.5 whitespace-nowrap">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                        <span>Import Excel / Spreadsheet</span>
                    </label>
                </form>

                <a href="/admin/export/schedules" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-bold backdrop-blur-xs transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>Export Excel</span>
                </a>

                <a href="/riwayat-pertemuan" class="px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-slate-900 rounded-xl text-xs font-black shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Pertemuan</span>
                </a>

                <button type="button" onclick="openCreateScheduleModal()" class="px-4 py-2.5 bg-white hover:bg-sky-50 text-[#0077b6] rounded-xl text-xs font-black shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Atur Jadwal Hari</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-11 h-11 rounded-2xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-calendar-check-fill"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Cabang Terjadwal</p>
                <p class="text-2xl font-black text-slate-900">{{ $totalScheduled ?? 0 }} <span class="text-xs font-semibold text-slate-400">/ {{ $totalEskuls ?? 0 }}</span></p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-trophy-fill"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Eskul / Pramuka / Prod.</p>
                <p class="text-2xl font-black text-slate-900">{{ $eskulCount ?? 0 }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-palette-fill"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Cabang Seni Budaya</p>
                <p class="text-2xl font-black text-slate-900">{{ $senbudCount ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="/admin/schedules" class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach(['ALL' => 'Semua', 'ESKUL' => 'Ekstrakurikuler', 'SENBUD' => 'Seni Budaya', 'PRODUKTIF' => 'Produktif', 'PRAMUKA' => 'Pramuka'] as $tKey => $tLabel)
                <button type="submit" name="type" value="{{ $tKey }}" class="px-3.5 py-1.5 rounded-xl text-xs transition-all {{ $typeFilter === $tKey ? 'font-extrabold bg-slate-900 text-white' : 'font-bold bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $tLabel }}
                </button>
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <select name="day" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none">
                <option value="">Semua Hari</option>
                @foreach($daysMap as $dNum => $dName)
                    <option value="{{ $dNum }}" @selected((string)$dayFilter === (string)$dNum)>Setiap {{ $dName }}</option>
                @endforeach
            </select>
            <div class="relative flex items-center gap-1.5">
                <div class="relative flex-1">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari cabang, instruktur, lokasi..." class="pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none w-full sm:w-56" />
                </div>
                <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">Cari</button>
            </div>
        </div>
    </form>

    <!-- Weekly Schedules Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-black text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-3.5">Hari Rutin</th>
                        <th class="px-4 py-3.5">Jam Kegiatan</th>
                        <th class="px-4 py-3.5">Cabang Kegiatan</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Instruktur</th>
                        <th class="px-4 py-3.5">Lokasi / Ruangan</th>
                        <th class="px-4 py-3.5">Status Hari Ini</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($safeSchedules as $eskul)
                        @php
                            $start = $eskul->start_time ? substr((string)$eskul->start_time, 0, 5) : '-';
                            $end = $eskul->end_time ? substr((string)$eskul->end_time, 0, 5) : '-';
                            $isLiveNow = $eskul->isWithinActiveWindow();
                            $payload = [
                                'id' => $eskul->id,
                                'name' => $eskul->name,
                                'day_of_week' => $eskul->day_of_week ?? '',
                                'start_time' => $start !== '-' ? $start : '15:00',
                                'end_time' => $end !== '-' ? $end : '17:00',
                                'location' => $eskul->location ?? '',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($eskul->day_of_week)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-sky-50 text-[#0077b6] border border-sky-200/80 rounded-lg font-extrabold text-[11px]">
                                        <i class="bi bi-arrow-repeat"></i> Setiap {{ $eskul->day_name }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-lg font-semibold text-[11px]">Belum diatur</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-mono text-slate-700 whitespace-nowrap">
                                {{ ($start !== '-' && $end !== '-') ? ($start . ' - ' . $end . ' WIB') : '-' }}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-black text-slate-900">{{ $eskul->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $eskul->students_count ?? 0 }} Siswa • {{ $eskul->schedules_count ?? 0 }} Pertemuan</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($eskul->type === 'SENBUD')
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-700 rounded-md font-bold text-[10px]">SENBUD</span>
                                @elseif($eskul->type === 'PRAMUKA')
                                    <span class="px-2 py-0.5 bg-amber-50 text-amber-700 rounded-md font-bold text-[10px]">PRAMUKA</span>
                                @elseif($eskul->type === 'PRODUKTIF')
                                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded-md font-bold text-[10px]">PRODUKTIF</span>
                                @else
                                    <span class="px-2 py-0.5 bg-sky-50 text-sky-700 rounded-md font-bold text-[10px]">ESKUL</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-slate-700 font-semibold">{{ $eskul->instruktur->name ?? 'Belum ada' }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $eskul->location ?: '-' }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($isLiveNow)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-black">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span> Presensi Dibuka
                                    </span>
                                @elseif($eskul->day_of_week)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 text-slate-600 rounded-full text-[10px] font-bold">
                                        <i class="bi bi-lock-fill"></i> Terjadwal
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="/riwayat-pertemuan?eskul_id={{ $eskul->id }}" class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 rounded-lg text-[11px] font-bold transition-all" title="Lihat Riwayat Tanggal">
                                        <i class="bi bi-clock-history"></i> Riwayat
                                    </a>
                                    <button type="button" onclick='openEditScheduleModal(@json($payload))' class="p-2 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg transition-all" title="Atur / Ubah Hari & Jam">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    @if($eskul->day_of_week)
                                        <form method="POST" action="/admin/schedules/{{ $eskul->id }}" onsubmit="return confirm('Kosongkan jadwal mingguan &quot;{{ addslashes($eskul->name) }}&quot;? Riwayat presensi lama tetap tersimpan.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition-all" title="Kosongkan Jadwal Rutin">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-slate-400">
                                <i class="bi bi-calendar-x text-3xl block mb-2"></i>
                                <span class="text-xs font-bold">Belum ada cabang kegiatan ditemukan.</span>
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

<!-- HELP MODAL -->
<div id="helpScheduleModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-black text-slate-900">Format Import Excel Jadwal Rutin</h3>
            <button type="button" onclick="closeHelpModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
            <p>Siapkan file Excel/CSV dengan header kolom pada baris pertama:</p>
            <ul class="list-disc pl-5 space-y-1 font-medium">
                <li><strong>eskul</strong> : Nama cabang Ekstrakurikuler / Senbud / Produktif / Pramuka.</li>
                <li><strong>hari</strong> : Nama hari rutin (Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu).</li>
                <li><strong>jam_mulai</strong> : Format HH:MM (contoh: 15:00).</li>
                <li><strong>jam_selesai</strong> : Format HH:MM (contoh: 17:00).</li>
                <li><strong>lokasi</strong> : Nama ruangan atau lapangan.</li>
            </ul>
        </div>
        <button type="button" onclick="closeHelpModal()" class="w-full py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold">Mengerti</button>
    </div>
</div>

<!-- CREATE / SET WEEKLY SCHEDULE MODAL -->
<div id="createScheduleModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-black text-slate-900">Atur Jadwal Rutin Mingguan</h3>
                <p class="text-[11px] text-slate-400">Sekali diatur, sesi akan aktif otomatis tiap minggu pada hari yang dipilih.</p>
            </div>
            <button type="button" onclick="closeCreateScheduleModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" action="/admin/schedules" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700">Cabang Eskul / Senbud / Produktif</label>
                <select name="eskul_id" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    @foreach($safeEskuls as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} ({{ $es->type }}) — {{ $es->instruktur->name ?? 'Belum ada' }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="font-bold text-slate-700">Hari Rutin Setiap Minggu</label>
                <select name="day_of_week" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    @foreach($daysMap as $dNum => $dName)
                        <option value="{{ $dNum }}">Setiap Hari {{ $dName }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700">Jam Mulai</label>
                    <input type="time" name="start_time" required value="15:00" class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div>
                    <label class="font-bold text-slate-700">Jam Selesai</label>
                    <input type="time" name="end_time" required value="17:00" class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>
            </div>

            <div>
                <label class="font-bold text-slate-700">Ruangan / Lokasi Pertemuan</label>
                <input type="text" name="location" required placeholder="Contoh: Lab Komputer 2, Aula Barat, Lapangan Basket..." class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
            </div>

            <div class="flex gap-2.5 pt-3">
                <button type="button" onclick="closeCreateScheduleModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-slate-600 transition-colors">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#004e7c] text-white rounded-xl font-extrabold shadow-md shadow-sky-900/20 transition-all">Simpan Jadwal Rutin</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT WEEKLY SCHEDULE MODAL -->
<div id="editScheduleModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-black text-slate-900">Ubah Jadwal Rutin Mingguan</h3>
                <p id="edit_sch_subtitle" class="text-[11px] text-slate-500 font-semibold"></p>
            </div>
            <button type="button" onclick="closeEditScheduleModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="editScheduleForm" method="POST" action="" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_sch_eskul_id" name="eskul_id" value="" />

            <div>
                <label class="font-bold text-slate-700">Hari Rutin Setiap Minggu</label>
                <select id="edit_sch_day" name="day_of_week" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    @foreach($daysMap as $dNum => $dName)
                        <option value="{{ $dNum }}">Setiap Hari {{ $dName }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700">Jam Mulai</label>
                    <input type="time" id="edit_sch_start" name="start_time" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div>
                    <label class="font-bold text-slate-700">Jam Selesai</label>
                    <input type="time" id="edit_sch_end" name="end_time" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>
            </div>

            <div>
                <label class="font-bold text-slate-700">Ruangan / Lokasi Pertemuan</label>
                <input type="text" id="edit_sch_location" name="location" required placeholder="Contoh: Lab Komputer 2, Aula Barat, Lapangan Basket..." class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
            </div>

            <div class="flex gap-2.5 pt-3">
                <button type="button" onclick="closeEditScheduleModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-slate-600 transition-colors">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#004e7c] text-white rounded-xl font-extrabold shadow-md shadow-sky-900/20 transition-all">Perbarui Jadwal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openHelpModal() { document.getElementById('helpScheduleModal').classList.remove('hidden'); }
    function closeHelpModal() { document.getElementById('helpScheduleModal').classList.add('hidden'); }
    function openCreateScheduleModal() { document.getElementById('createScheduleModal').classList.remove('hidden'); }
    function closeCreateScheduleModal() { document.getElementById('createScheduleModal').classList.add('hidden'); }
    function openEditScheduleModal(item) {
        document.getElementById('editScheduleForm').action = '/admin/schedules/' + item.id;
        document.getElementById('edit_sch_eskul_id').value = item.id;
        document.getElementById('edit_sch_subtitle').textContent = 'Cabang: ' + item.name;
        document.getElementById('edit_sch_day').value = item.day_of_week || '5';
        document.getElementById('edit_sch_start').value = item.start_time || '15:00';
        document.getElementById('edit_sch_end').value = item.end_time || '17:00';
        document.getElementById('edit_sch_location').value = item.location || '';
        document.getElementById('editScheduleModal').classList.remove('hidden');
    }
    function closeEditScheduleModal() { document.getElementById('editScheduleModal').classList.add('hidden'); }
</script>
@endsection
