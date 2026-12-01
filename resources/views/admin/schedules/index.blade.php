@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
@php
    $safeSchedules = $schedules instanceof \Illuminate\Pagination\AbstractPaginator ? collect($schedules->items()) : collect($schedules ?? []);
    $safeEskuls = collect($eskuls ?? []);
    $totalSchedules = $totalSchedules ?? $safeSchedules->count();
    $eskulCount = $eskulCount ?? $safeSchedules->filter(fn($s) => ($s->eskul->type ?? '') === 'ESKUL')->count();
    $senbudCount = $senbudCount ?? $safeSchedules->filter(fn($s) => ($s->eskul->type ?? '') === 'SENBUD')->count();
@endphp

<div class="space-y-6">
    <!-- Hero Banner -->
    <div class="bg-linear-to-br from-[#0077b6] via-[#005f93] to-[#023e8a] rounded-3xl p-6 sm:p-7 text-white shadow-xl shadow-sky-900/15 relative overflow-hidden">
        <div class="flex flex-col gap-5 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/15 backdrop-blur-xs rounded-full text-[11px] font-bold mb-2.5">
                    <i class="bi bi-calendar2-week"></i> Administrasi Jadwal &amp; Alokasi Ruangan
                </span>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Jadwal Pertemuan Ekskul &amp; Senbud</h1>
                <p class="text-xs sm:text-sm text-sky-100/90 mt-1.5 leading-relaxed">
                    Atur jadwal kegiatan mingguan untuk setiap cabang eskul atau seni budaya. Jadwal yang ditambahkan di sini akan <strong>otomatis masuk ke Dashboard akun Instruktur pengampu</strong> agar dapat diabsenkan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="openHelpModal()" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-bold backdrop-blur-xs transition-all flex items-center gap-1.5">
                    <i class="bi bi-info-circle"></i>
                    <span>Format Excel</span>
                </button>

                <form id="importSchedulesForm" method="POST" action="/admin/import/schedules" enctype="multipart/form-data" class="inline">
                    @csrf
                    <input type="file" id="importScheduleFile" name="file" accept=".xlsx,.xls,.csv" class="hidden" onchange="if(this.files.length) document.getElementById('importSchedulesForm').submit();" />
                    <button type="button" onclick="document.getElementById('importScheduleFile').click()" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-xs font-extrabold shadow-md shadow-emerald-950/20 transition-all flex items-center gap-1.5">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                        <span>Import Excel / Spreadsheet</span>
                    </button>
                </form>

                <button type="button" onclick="exportSchedules()" class="px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-xl text-xs font-bold backdrop-blur-xs transition-all flex items-center gap-1.5">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>Export Excel</span>
                </button>

                <button type="button" onclick="openCreateScheduleModal()" class="px-4 py-2.5 bg-white hover:bg-sky-50 text-[#0077b6] rounded-xl text-xs font-black shadow-md transition-all flex items-center gap-1.5">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Tambah Jadwal</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 3 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-11 h-11 rounded-2xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-xl">
                <i class="bi bi-calendar-event-fill"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Sesi Terjadwal</p>
                <p class="text-2xl font-black text-slate-900">{{ $totalSchedules }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="bi bi-trophy-fill"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Jadwal Ekskul</p>
                <p class="text-2xl font-black text-slate-900">{{ $eskulCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                <i class="bi bi-palette-fill"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Jadwal Seni Budaya</p>
                <p class="text-2xl font-black text-slate-900">{{ $senbudCount }}</p>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5" id="typeFilterBtns">
            <button type="button" onclick="setFilterType('ALL')" data-type="ALL" class="filter-type-btn px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-slate-900 text-white transition-all">Semua</button>
            <button type="button" onclick="setFilterType('ESKUL')" data-type="ESKUL" class="filter-type-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">Ekstrakurikuler</button>
            <button type="button" onclick="setFilterType('SENBUD')" data-type="SENBUD" class="filter-type-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">Seni Budaya</button>
            <button type="button" onclick="setFilterType('PRAMUKA')" data-type="PRAMUKA" class="filter-type-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">Pramuka</button>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <select id="filterEskulSelect" onchange="applyScheduleFilters()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none">
                <option value="">Semua Cabang</option>
                @foreach($safeEskuls as $es)
                    <option value="{{ $es->id }}">{{ $es->name }}</option>
                @endforeach
            </select>
            <div class="relative">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="scheduleSearchInput" oninput="applyScheduleFilters()" placeholder="Cari cabang, instruktur, lokasi..." class="pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none w-full sm:w-60" />
            </div>
        </div>
    </div>

    <!-- Schedules Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-black text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Waktu</th>
                        <th class="px-4 py-3.5">Cabang Kegiatan</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Instruktur</th>
                        <th class="px-4 py-3.5">Lokasi / Ruangan</th>
                        <th class="px-4 py-3.5">Materi</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="schedulesTableBody" class="divide-y divide-slate-100 text-xs">
                    @forelse($safeSchedules as $sch)
                        @php
                            $eskulType = $sch->eskul->type ?? 'ESKUL';
                            $eskulName = $sch->eskul->name ?? '-';
                            $instName = $sch->eskul->instruktur->name ?? 'Belum ada';
                            $start = $sch->start_time ? substr($sch->start_time, 0, 5) : '15:00';
                            $end = $sch->end_time ? substr($sch->end_time, 0, 5) : '17:00';
                            $schPayload = [
                                'id' => $sch->id,
                                'eskul_id' => $sch->eskul_id,
                                'activity_date' => $sch->activity_date,
                                'start_time' => $start,
                                'end_time' => $end,
                                'location' => $sch->location ?? '',
                                'material_text' => $sch->material_text ?? '',
                            ];
                        @endphp
                        <tr
                            class="schedule-row hover:bg-slate-50/70 transition-colors"
                            data-eskul-id="{{ $sch->eskul_id }}"
                            data-type="{{ $eskulType }}"
                            data-search="{{ strtolower($eskulName . ' ' . $instName . ' ' . ($sch->location ?? '') . ' ' . ($sch->material_text ?? '') . ' ' . $sch->activity_date) }}"
                        >
                            <td class="px-4 py-3.5 font-bold text-slate-800 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($sch->activity_date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-slate-600 whitespace-nowrap">{{ $start }} - {{ $end }}</td>
                            <td class="px-4 py-3.5 font-black text-slate-900">{{ $eskulName }}</td>
                            <td class="px-4 py-3.5">
                                @if($eskulType === 'SENBUD')
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-700 rounded-md font-bold text-[10px]">SENBUD</span>
                                @elseif($eskulType === 'PRAMUKA')
                                    <span class="px-2 py-0.5 bg-amber-50 text-amber-700 rounded-md font-bold text-[10px]">PRAMUKA</span>
                                @else
                                    <span class="px-2 py-0.5 bg-sky-50 text-sky-700 rounded-md font-bold text-[10px]">ESKUL</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-slate-700 font-semibold">{{ $instName }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $sch->location ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-slate-500 max-w-[200px] truncate">{{ $sch->material_text ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick='openEditScheduleModal(@json($schPayload))' class="p-2 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg transition-all" title="Ubah Jadwal">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form method="POST" action="/admin/schedules/{{ $sch->id }}" onsubmit="return confirm('Yakin ingin menghapus jadwal &quot;{{ addslashes($eskulName) }}&quot; pada tanggal {{ $sch->activity_date }}? Data presensi terkait juga akan dihapus.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition-all" title="Hapus Jadwal">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-slate-400">
                                <i class="bi bi-calendar-x text-3xl block mb-2"></i>
                                <span class="text-xs font-bold">Belum ada jadwal kegiatan tercatat.</span>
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
            <h3 class="text-base font-black text-slate-900">Format Import Excel Jadwal</h3>
            <button type="button" onclick="closeHelpModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
            <p>Siapkan file Excel/CSV dengan header kolom pada baris pertama:</p>
            <ul class="list-disc pl-5 space-y-1 font-medium">
                <li><strong>eskul</strong> : Nama cabang Ekstrakurikuler / Seni Budaya (harus sesuai Master Eskul).</li>
                <li><strong>tanggal</strong> : Format YYYY-MM-DD (contoh: 2026-11-15).</li>
                <li><strong>jam_mulai</strong> : Format HH:MM (contoh: 15:00).</li>
                <li><strong>jam_selesai</strong> : Format HH:MM (contoh: 17:00).</li>
                <li><strong>lokasi</strong> : Nama ruangan atau lapangan.</li>
            </ul>
        </div>
        <button type="button" onclick="closeHelpModal()" class="w-full py-2.5 bg-slate-900 text-white rounded-xl text-xs font-bold">Mengerti</button>
    </div>
</div>

<!-- CREATE SCHEDULE MODAL -->
<div id="createScheduleModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-black text-slate-900">Tambah Jadwal Pertemuan</h3>
                <p class="text-[11px] text-slate-400">Buat sesi baru untuk kegiatan ekstrakurikuler / seni budaya.</p>
            </div>
            <button type="button" onclick="closeCreateScheduleModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" action="/admin/schedules" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700">Cabang Ekstrakurikuler / Seni Budaya</label>
                <select name="eskul_id" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    @foreach($safeEskuls as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} ({{ $es->type }}) — Pengampu: {{ $es->instruktur->name ?? 'Belum ada' }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="font-bold text-slate-700">Tanggal Kegiatan Pertemuan</label>
                <input type="date" name="activity_date" required value="{{ date('Y-m-d') }}" class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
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
                <button type="submit" class="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#004e7c] text-white rounded-xl font-extrabold shadow-md shadow-sky-900/20 transition-all">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT SCHEDULE MODAL -->
<div id="editScheduleModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-black text-slate-900">Ubah Sesi Jadwal Pertemuan</h3>
                <p class="text-[11px] text-slate-400">Edit tanggal, jam, atau ruangan sesi.</p>
            </div>
            <button type="button" onclick="closeEditScheduleModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="editScheduleForm" method="POST" action="" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="font-bold text-slate-700">Cabang Ekstrakurikuler / Seni Budaya</label>
                <select id="edit_sch_eskul_id" name="eskul_id" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                    @foreach($safeEskuls as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} ({{ $es->type }}) — Pengampu: {{ $es->instruktur->name ?? 'Belum ada' }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="font-bold text-slate-700">Tanggal Kegiatan Pertemuan</label>
                <input type="date" id="edit_sch_date" name="activity_date" required class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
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
    let currentFilterType = 'ALL';

    function setFilterType(type) {
        currentFilterType = type;
        document.querySelectorAll('.filter-type-btn').forEach(btn => {
            if (btn.dataset.type === type) {
                btn.className = 'filter-type-btn px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-slate-900 text-white transition-all';
            } else {
                btn.className = 'filter-type-btn px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all';
            }
        });
        applyScheduleFilters();
    }

    function applyScheduleFilters() {
        const eskulId = document.getElementById('filterEskulSelect').value;
        const q = document.getElementById('scheduleSearchInput').value.toLowerCase().trim();
        document.querySelectorAll('.schedule-row').forEach(row => {
            const matchType = currentFilterType === 'ALL' || row.dataset.type === currentFilterType;
            const matchEskul = !eskulId || row.dataset.eskulId === eskulId;
            const matchSearch = !q || row.dataset.search.includes(q);
            row.classList.toggle('hidden', !(matchType && matchEskul && matchSearch));
        });
    }

    function exportSchedules() {
        const eskulId = document.getElementById('filterEskulSelect').value;
        let url = '/admin/export/schedules';
        if (eskulId) url += '?eskul_id=' + encodeURIComponent(eskulId);
        window.location.href = url;
    }

    function openHelpModal() { document.getElementById('helpScheduleModal').classList.remove('hidden'); }
    function closeHelpModal() { document.getElementById('helpScheduleModal').classList.add('hidden'); }
    function openCreateScheduleModal() { document.getElementById('createScheduleModal').classList.remove('hidden'); }
    function closeCreateScheduleModal() { document.getElementById('createScheduleModal').classList.add('hidden'); }
    function openEditScheduleModal(sch) {
        document.getElementById('editScheduleForm').action = '/admin/schedules/' + sch.id;
        document.getElementById('edit_sch_eskul_id').value = sch.eskul_id || '';
        document.getElementById('edit_sch_date').value = sch.activity_date || '';
        document.getElementById('edit_sch_start').value = sch.start_time || '15:00';
        document.getElementById('edit_sch_end').value = sch.end_time || '17:00';
        document.getElementById('edit_sch_location').value = sch.location || '';
        document.getElementById('editScheduleModal').classList.remove('hidden');
    }
    function closeEditScheduleModal() { document.getElementById('editScheduleModal').classList.add('hidden'); }
</script>
@endsection
