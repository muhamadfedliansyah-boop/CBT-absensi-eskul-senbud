@extends('layouts.app')

@section('title', 'Input Presensi - ' . ($schedule->eskul->name ?? 'Eskul'))

@section('content')
@php
    $safeStudents = collect($students ?? []);
    $safeAttendances = $attendances ?? [];
    $totalStudents = $safeStudents->count();
    $statusOptions = ['HADIR', 'SAKIT', 'IZIN', 'ALPA', 'DISPEN'];
@endphp

<div class="space-y-6">
    <!-- Header Information -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="/instruktur/my-eskul" class="text-xs font-bold text-sky-600 hover:underline flex items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Kembali ke Cabang Eskul
                </a>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 mt-1.5">
                <span class="px-2.5 py-0.5 bg-sky-50 text-sky-700 text-[10px] font-extrabold rounded-md uppercase">
                    {{ $schedule->eskul->type ?? 'ESKUL' }}
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900">
                    Lembar Presensi: {{ $schedule->eskul->name ?? '-' }}
                </h2>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Tanggal: <strong class="text-slate-800 font-bold">{{ $schedule->activity_date }}</strong> • Jam: {{ $schedule->start_time }} - {{ $schedule->end_time }} • Lokasi: {{ $schedule->location ?? $schedule->room_number ?? 'Ruang Standar' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="markAllHadir()" class="px-4 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                <i class="bi bi-check2-all"></i>
                <span>Tandai Semua Hadir</span>
            </button>
            <button type="button" id="toggleDocBtn" onclick="toggleDocSection()" class="px-4 py-2 border rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ $schedule->photo_url ? 'bg-purple-50 text-purple-700 border-purple-200 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                <i class="bi bi-camera-fill text-purple-600"></i>
                <span id="toggleDocLabel">{{ $schedule->photo_url ? 'Foto Terlampir' : 'Lampirkan Foto & Materi' }}</span>
            </button>
        </div>
    </div>

    <!-- Real-time Attendance Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Persentase</div>
            <div id="statRate" class="text-2xl font-black text-emerald-600 mt-0.5">0%</div>
            <div class="text-[10px] text-slate-400 mt-0.5">Tingkat Kehadiran</div>
        </div>
        <div class="bg-emerald-50/70 p-3.5 rounded-2xl border border-emerald-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Hadir (H)</div>
            <div id="statHadir" class="text-2xl font-black text-emerald-800 mt-0.5">0</div>
            <div class="text-[10px] text-emerald-600 mt-0.5">dari {{ $totalStudents }} Siswa</div>
        </div>
        <div class="bg-sky-50/70 p-3.5 rounded-2xl border border-sky-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-sky-700 uppercase tracking-wider">Sakit (S)</div>
            <div id="statSakit" class="text-2xl font-black text-sky-800 mt-0.5">0</div>
            <div class="text-[10px] text-sky-600 mt-0.5">Izin Sakit</div>
        </div>
        <div class="bg-amber-50/70 p-3.5 rounded-2xl border border-amber-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">Izin (I)</div>
            <div id="statIzin" class="text-2xl font-black text-amber-800 mt-0.5">0</div>
            <div class="text-[10px] text-amber-600 mt-0.5">Izin Keperluan</div>
        </div>
        <div class="bg-rose-50/70 p-3.5 rounded-2xl border border-rose-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-rose-700 uppercase tracking-wider">Alpa (A)</div>
            <div id="statAlpa" class="text-2xl font-black text-rose-800 mt-0.5">0</div>
            <div class="text-[10px] text-rose-600 mt-0.5">Tanpa Keterangan</div>
        </div>
        <div class="bg-purple-50/70 p-3.5 rounded-2xl border border-purple-200/70 shadow-xs">
            <div class="text-[10px] font-bold text-purple-700 uppercase tracking-wider">Dispen (D)</div>
            <div id="statDispen" class="text-2xl font-black text-purple-800 mt-0.5">0</div>
            <div class="text-[10px] text-purple-600 mt-0.5">Dispensasi Sekolah</div>
        </div>
    </div>

    <!-- Form Main -->
    <form method="POST" action="/instruktur/presensi/{{ $schedule->id }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Integrated Photo & Documentation Drawer -->
        <div id="documentationDrawer" class="{{ $schedule->photo_url ? '' : 'hidden' }} bg-white rounded-3xl p-6 border border-purple-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
                        <i class="bi bi-camera-fill"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Dokumentasi Foto &amp; Materi Kegiatan</h4>
                        <p class="text-[11px] text-slate-400">Foto ini akan langsung masuk ke Lib Foto Instruktur dan Galeri Kesiswaan.</p>
                    </div>
                </div>
                <button type="button" onclick="toggleDocSection(false)" class="text-slate-400 hover:text-slate-600 text-xs">
                    <i class="bi bi-chevron-up"></i> Sembunyikan
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
                <div class="space-y-3">
                    <div>
                        <label class="font-bold text-slate-700">Lokasi Kegiatan / Ruang</label>
                        <input type="text" name="location" value="{{ old('location', $schedule->location) }}" placeholder="Contoh: Lapangan Utama, Lab Komputer, Aula..." class="w-full mt-1.5 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                    </div>
                    <div>
                        <label class="font-bold text-slate-700">Materi / Topik Pembelajaran</label>
                        <textarea name="material_text" rows="3" placeholder="Tuliskan materi yang dipelajari pada sesi ini..." class="w-full mt-1.5 p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20">{{ old('material_text', $schedule->material_text) }}</textarea>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="font-bold text-slate-700">Foto Bukti Pelaksanaan (Lib Foto)</label>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <button type="button" onclick="launchPresensiCamera()" class="px-3.5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-xs shrink-0">
                            <i class="bi bi-camera-fill text-sm"></i>
                            <span>Ambil via Kamera (Depan/Belakang)</span>
                        </button>
                        <div class="text-[10px] text-slate-400 font-semibold text-center sm:text-left">atau upload dari galeri</div>
                    </div>
                    <input type="file" id="presensiPhotoInput" name="photo" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewPresensiFile(this)" class="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" />
                    <div id="presensiPreviewWrap" class="{{ $schedule->photo_url ? '' : 'hidden' }} pt-2">
                        <div class="text-[11px] font-bold text-slate-500 mb-1">Pratinjau Foto:</div>
                        <img id="presensiPreviewImg" src="{{ $schedule->photo_url ?? '' }}" alt="Dokumentasi" class="h-32 w-full object-cover rounded-2xl border border-purple-200" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Table Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-xs font-bold text-slate-400 mr-1">Filter:</span>
                    <button type="button" onclick="setPresensiFilter('ALL')" data-filter="ALL" class="presensi-filter-btn px-3 py-1 rounded-xl text-xs font-bold bg-slate-800 text-white transition-colors">
                        Semua ({{ $totalStudents }})
                    </button>
                    @foreach($statusOptions as $st)
                        <button type="button" onclick="setPresensiFilter('{{ $st }}')" data-filter="{{ $st }}" class="presensi-filter-btn px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">
                            {{ $st }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-64">
                    <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="presensiSearchInput" oninput="applyPresensiFilters()" placeholder="Cari siswa / NIS..." class="w-full pl-9 pr-3.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                            <th class="pb-3 w-12">No</th>
                            <th class="pb-3">NIS &amp; Nama Siswa</th>
                            <th class="pb-3">Rayon</th>
                            <th class="pb-3">Status Kehadiran</th>
                            <th class="pb-3">Catatan / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @forelse($safeStudents as $idx => $st)
                            @php
                                $existing = $safeAttendances[$st->id] ?? ($safeAttendances[(string)$st->id] ?? null);
                                $curStatus = is_array($existing) ? ($existing['status'] ?? 'HADIR') : ($existing->status ?? 'HADIR');
                                $curNotes = is_array($existing) ? ($existing['notes'] ?? '') : ($existing->notes ?? '');
                            @endphp
                            <tr
                                class="presensi-row hover:bg-slate-50/80 transition-colors"
                                data-student-id="{{ $st->id }}"
                                data-status="{{ $curStatus }}"
                                data-search="{{ strtolower($st->name . ' ' . $st->nis . ' ' . ($st->rayon->name ?? '')) }}"
                            >
                                <td class="py-3 font-bold text-slate-400">{{ $idx + 1 }}</td>
                                <td class="py-3">
                                    <div class="font-extrabold text-slate-900">{{ $st->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">NIS: {{ $st->nis }}</div>
                                    @if(!empty($existing?->initial_status))
                                        <div class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[9px] font-extrabold {{ $existing->is_overridden ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                                            <i class="bi bi-shield-check"></i>
                                            <span>
                                                Patokan Kesiswaan: {{ $existing->initial_status }}
                                                @if($existing->is_overridden && $curStatus !== $existing->initial_status)
                                                    → Diganti {{ $curStatus }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 text-slate-600 font-medium">{{ $st->rayon->name ?? '-' }}</td>
                                <td class="py-3">
                                    <input type="hidden" name="attendance[{{ $st->id }}][status]" id="status_input_{{ $st->id }}" value="{{ $curStatus }}" />
                                    <div class="flex items-center gap-1.5">
                                        @foreach($statusOptions as $opt)
                                            <button
                                                type="button"
                                                onclick="selectStudentStatus({{ $st->id }}, '{{ $opt }}')"
                                                data-student-btn="{{ $st->id }}"
                                                data-opt="{{ $opt }}"
                                                class="status-btn px-3 py-1.5 rounded-xl text-[10px] font-extrabold transition-all"
                                            >
                                                {{ $opt }}
                                            </button>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3">
                                    <input type="text" name="attendance[{{ $st->id }}][notes]" value="{{ $curNotes }}" placeholder="Keterangan opsional..." class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">Tidak ada siswa terdaftar pada eskul ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Submit Action -->
        <div class="flex items-center justify-between bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
            <div class="text-xs text-slate-500">
                Total Hadir: <strong id="bottomHadir" class="text-emerald-700 font-bold">0</strong> dari {{ $totalStudents }} Siswa (<span id="bottomRate">0%</span>)
            </div>
            <div class="flex items-center gap-3">
                <a href="/instruktur/my-eskul" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" class="px-7 py-3 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-black text-xs uppercase tracking-wider shadow-md shadow-sky-900/20 hover:shadow-lg transition-all flex items-center gap-2 active:scale-95">
                    <i class="bi bi-cloud-arrow-up-fill text-sm"></i>
                    <span>SIMPAN PRESENSI KEGIATAN</span>
                </button>
            </div>
        </div>
    </form>
</div>

@include('components.camera-modal')

<script>
    const totalStudentsCount = {{ $totalStudents }};
    let activeStatusFilter = 'ALL';

    function getActiveStatusClass(opt) {
        if (opt === 'HADIR') return 'bg-emerald-600 text-white shadow-xs font-black';
        if (opt === 'SAKIT') return 'bg-sky-600 text-white shadow-xs font-black';
        if (opt === 'IZIN') return 'bg-amber-500 text-white shadow-xs font-black';
        if (opt === 'DISPEN') return 'bg-purple-600 text-white shadow-xs font-black';
        return 'bg-rose-600 text-white shadow-xs font-black';
    }

    function refreshAllRows() {
        let h = 0, s = 0, i = 0, a = 0, d = 0;
        document.querySelectorAll('.presensi-row').forEach(row => {
            const id = row.dataset.studentId;
            const st = row.dataset.status;
            if (st === 'HADIR') h++;
            else if (st === 'SAKIT') s++;
            else if (st === 'IZIN') i++;
            else if (st === 'ALPA') a++;
            else if (st === 'DISPEN') d++;

            row.querySelectorAll('.status-btn').forEach(btn => {
                const opt = btn.dataset.opt;
                btn.className = 'status-btn px-3 py-1.5 rounded-xl text-[10px] font-extrabold transition-all ' +
                    (opt === st ? getActiveStatusClass(opt) : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
            });
        });

        const rate = totalStudentsCount > 0 ? Math.round((h / totalStudentsCount) * 100) : 0;
        document.getElementById('statRate').textContent = rate + '%';
        document.getElementById('statHadir').textContent = h;
        document.getElementById('statSakit').textContent = s;
        document.getElementById('statIzin').textContent = i;
        document.getElementById('statAlpa').textContent = a;
        document.getElementById('statDispen').textContent = d;
        document.getElementById('bottomHadir').textContent = h;
        document.getElementById('bottomRate').textContent = rate + '%';
    }

    function selectStudentStatus(studentId, status) {
        const row = document.querySelector(`.presensi-row[data-student-id="${studentId}"]`);
        if (row) row.dataset.status = status;
        const input = document.getElementById('status_input_' + studentId);
        if (input) input.value = status;
        refreshAllRows();
        applyPresensiFilters();
    }

    function markAllHadir() {
        document.querySelectorAll('.presensi-row').forEach(row => {
            const id = row.dataset.studentId;
            row.dataset.status = 'HADIR';
            const input = document.getElementById('status_input_' + id);
            if (input) input.value = 'HADIR';
        });
        refreshAllRows();
        applyPresensiFilters();
    }

    function setPresensiFilter(filter) {
        activeStatusFilter = filter;
        document.querySelectorAll('.presensi-filter-btn').forEach(btn => {
            if (btn.dataset.filter === filter) {
                btn.className = 'presensi-filter-btn px-3 py-1 rounded-xl text-xs font-bold transition-colors ' + (filter === 'ALL' ? 'bg-slate-800 text-white' : 'bg-[#0077b6] text-white shadow-xs');
            } else {
                btn.className = 'presensi-filter-btn px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors';
            }
        });
        applyPresensiFilters();
    }

    function applyPresensiFilters() {
        const q = document.getElementById('presensiSearchInput').value.toLowerCase().trim();
        document.querySelectorAll('.presensi-row').forEach(row => {
            const matchQ = !q || row.dataset.search.includes(q);
            const matchStatus = activeStatusFilter === 'ALL' || row.dataset.status === activeStatusFilter;
            row.classList.toggle('hidden', !(matchQ && matchStatus));
        });
    }

    function toggleDocSection(forceShow) {
        const drawer = document.getElementById('documentationDrawer');
        if (typeof forceShow === 'boolean') {
            drawer.classList.toggle('hidden', !forceShow);
        } else {
            drawer.classList.toggle('hidden');
        }
    }

    function previewPresensiFile(input) {
        if (input.files && input.files[0]) {
            const url = URL.createObjectURL(input.files[0]);
            document.getElementById('presensiPreviewImg').src = url;
            document.getElementById('presensiPreviewWrap').classList.remove('hidden');
            document.getElementById('toggleDocLabel').textContent = 'Foto Terlampir';
        }
    }

    function launchPresensiCamera() {
        if (typeof window.openCameraModal === 'function') {
            window.openCameraModal(function(file, previewUrl) {
                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById('presensiPhotoInput').files = dt.files;
                document.getElementById('presensiPreviewImg').src = previewUrl;
                document.getElementById('presensiPreviewWrap').classList.remove('hidden');
                document.getElementById('toggleDocLabel').textContent = 'Foto Terlampir';
                toggleDocSection(true);
            });
        }
    }

    document.addEventListener('DOMContentLoaded', refreshAllRows);
</script>
@endsection
