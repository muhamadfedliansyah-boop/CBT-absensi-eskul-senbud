@extends('layouts.app')

@section('title', 'Kelola Sangga - ' . ($eskul->name ?? 'Pramuka'))

@section('content')
@php
    $students = collect($eskul->students ?? []);
    $sanggas = collect($eskul->sanggas ?? []);
    $schedules = collect($eskul->schedules ?? []);
    $firstSchedule = $schedules->first();
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="/instruktur/my-eskul" class="text-xs font-bold text-[#0077b6] hover:underline">← Kembali ke Eskul Saya</a>
            <h2 class="text-xl font-black text-slate-900 mt-1">Kelola Pembagian Sangga &amp; Alokasi Ruangan</h2>
            <p class="text-xs text-slate-500">Cabang: <strong>{{ $eskul->name }}</strong> ({{ $eskul->type }}) • {{ $students->count() }} Siswa Terdaftar</p>
        </div>

        <button
            type="button"
            onclick="openCreateSanggaModal()"
            @disabled($students->isEmpty())
            class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] disabled:opacity-50 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 shrink-0"
        >
            <i class="bi bi-plus-lg"></i>
            <span>Buat Sangga Baru</span>
        </button>
    </div>

    <!-- Daftar Kartu Sangga -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($sanggas as $sangga)
            @php
                $members = collect($sangga->members ?? []);
                $picName = $sangga->picStudent->name ?? $sangga->pic_student->name ?? 'Belum ditentukan';
            @endphp
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-3 flex flex-col justify-between">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-black text-sm text-slate-900 truncate">{{ $sangga->name }}</h4>
                        <span class="px-2.5 py-0.5 bg-sky-50 text-[#0077b6] border border-sky-200 rounded-full text-[10px] font-extrabold shrink-0">
                            {{ $members->count() }} Anggota
                        </span>
                    </div>

                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs flex items-center gap-2">
                        <i class="bi bi-person-badge-fill text-[#0077b6]"></i>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ketua / PIC</div>
                            <div class="font-bold text-slate-800 truncate">{{ $picName }}</div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Daftar Anggota</div>
                        @if($members->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($members->take(6) as $m)
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-semibold">{{ $m->name }}</span>
                                @endforeach
                                @if($members->count() > 6)
                                    <span class="px-2 py-0.5 bg-sky-50 text-[#0077b6] rounded-md text-[10px] font-bold">+{{ $members->count() - 6 }} lainnya</span>
                                @endif
                            </div>
                        @else
                            <p class="text-[11px] text-slate-400">Belum ada anggota tertaut.</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-3xl border border-slate-200/80 text-slate-400 text-xs space-y-2">
                <i class="bi bi-diagram-3 text-2xl text-slate-300 block"></i>
                <p class="font-semibold text-slate-500">
                    {{ $students->isEmpty() ? 'Belum ada siswa terdaftar di eskul ini. Tambahkan siswa terlebih dahulu sebelum membentuk sangga.' : 'Belum ada sangga / kelompok yang dibuat.' }}
                </p>
            </div>
        @endforelse
    </div>

    <!-- Section Alokasi Ruangan Sangga per Pertemuan -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <i class="bi bi-door-open-fill text-[#0077b6]"></i>
                    <span>Alokasi Ruangan Sangga per Jadwal Pertemuan</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tetapkan ruang atau pos latihan masing-masing sangga untuk setiap sesi pertemuan terjadwal.</p>
            </div>

            @if($schedules->isNotEmpty())
                <div class="w-full md:w-72">
                    <select id="sanggaScheduleSelect" onchange="onSanggaScheduleChange()" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:border-[#0077b6]">
                        @foreach($schedules as $idx => $sch)
                            <option value="{{ $sch->id }}">
                                Sesi {{ $idx + 1 }}: {{ $sch->activity_date }} ({{ substr($sch->start_time ?? '', 0, 5) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        @if($schedules->isEmpty())
            <div class="py-8 text-center text-xs text-slate-400">Belum ada jadwal pertemuan yang dibuat untuk cabang ini.</div>
        @elseif($sanggas->isEmpty())
            <div class="py-8 text-center text-xs text-slate-400">Buat minimal satu sangga terlebih dahulu untuk mengatur alokasi ruangannya.</div>
        @else
            <form id="sanggaRoomForm" method="POST" action="/instruktur/sangga/room/{{ $firstSchedule->id }}" class="space-y-4">
                @csrf
                <div class="p-3.5 rounded-2xl bg-sky-50/70 border border-sky-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div id="activeScheduleInfo" class="font-bold text-[#0077b6]">
                        <i class="bi bi-calendar-event mr-1.5"></i>
                        Jadwal Terpilih: {{ $firstSchedule->activity_date }} ({{ substr($firstSchedule->start_time ?? '', 0, 5) }} - {{ substr($firstSchedule->end_time ?? '', 0, 5) }} WIB)
                    </div>
                    <div class="text-slate-600 font-medium">
                        Lokasi Utama: <strong id="activeScheduleLoc">{{ $firstSchedule->location ?? '-' }}</strong>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    @foreach($sanggas as $i => $sg)
                        @php
                            $existingRoom = collect($firstSchedule->sanggaRooms ?? $firstSchedule->sangga_rooms ?? [])->firstWhere('sangga_id', $sg->id);
                        @endphp
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">{{ $sg->name }}</span>
                                <span class="text-[10px] font-bold text-slate-500">PIC: {{ $sg->picStudent->name ?? $sg->pic_student->name ?? '-' }}</span>
                            </div>
                            <input type="hidden" name="allocations[{{ $i }}][sangga_id]" value="{{ $sg->id }}" />
                            <input
                                type="text"
                                name="allocations[{{ $i }}][room_name]"
                                data-sangga-room="{{ $sg->id }}"
                                value="{{ $existingRoom->room_name ?? '' }}"
                                placeholder="Contoh: Ruang R.201 / Lapangan Timur"
                                class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#0077b6]"
                            />
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
                        <i class="bi bi-check2-circle"></i>
                        <span>Simpan Alokasi Ruangan</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

<!-- CREATE SANGGA MODAL -->
<div id="createSanggaModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-black text-slate-900">Buat Sangga / Kelompok Baru</h3>
            <button type="button" onclick="closeCreateSanggaModal()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" action="/instruktur/sangga/{{ $eskul->id }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700 block mb-1">Nama Sangga / Kelompok</label>
                <input type="text" name="name" required placeholder="Contoh: Sangga Perintis 1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:border-[#0077b6]" />
            </div>

            <div>
                <label class="font-bold text-slate-700 block mb-1">Penanggung Jawab (PIC) Sangga</label>
                <select id="picStudentSelect" name="pic_student_id" required onchange="syncPicCheckbox()" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:border-[#0077b6]">
                    <option value="">-- Pilih Siswa PIC --</option>
                    @foreach($students as $st)
                        <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->nis }}) — {{ $st->rayon->name ?? '-' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <label class="font-bold text-slate-700">Pilih Anggota Sangga (<span id="selectedMemberCount">0</span> dipilih)</label>
                    <span class="text-[10px] text-slate-400">PIC otomatis termasuk anggota</span>
                </div>
                <input type="text" id="sanggaMemberSearch" oninput="filterSanggaMembers()" placeholder="Cari nama / NIS / rayon..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#0077b6]" />
                <div class="max-h-44 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                    @foreach($students as $st)
                        <label class="sangga-member-item flex items-center justify-between px-3 py-2 hover:bg-slate-50 cursor-pointer" data-search="{{ strtolower($st->name . ' ' . $st->nis . ' ' . ($st->rayon->name ?? '')) }}">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <input type="checkbox" name="member_ids[]" value="{{ $st->id }}" onchange="updateMemberCount()" class="sangga-member-cb rounded border-slate-300 text-[#0077b6]" />
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 truncate">{{ $st->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $st->nis }} • {{ $st->rayon->name ?? '-' }}</div>
                                </div>
                            </div>
                            <span id="picBadge_{{ $st->id }}" class="hidden px-2 py-0.5 bg-sky-100 text-[#0077b6] rounded text-[10px] font-bold">PIC</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeCreateSanggaModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan Sangga</button>
            </div>
        </form>
    </div>
</div>

<script>
    const sanggaSchedulesData = @json($schedules->values());

    function onSanggaScheduleChange() {
        const schId = document.getElementById('sanggaScheduleSelect').value;
        const form = document.getElementById('sanggaRoomForm');
        if (form) form.action = '/instruktur/sangga/room/' + schId;

        const sch = sanggaSchedulesData.find(s => String(s.id) === String(schId));
        if (!sch) return;

        document.getElementById('activeScheduleInfo').innerHTML =
            '<i class="bi bi-calendar-event mr-1.5"></i>Jadwal Terpilih: ' + sch.activity_date +
            ' (' + String(sch.start_time || '').slice(0, 5) + ' - ' + String(sch.end_time || '').slice(0, 5) + ' WIB)';
        document.getElementById('activeScheduleLoc').textContent = sch.location || '-';

        const rooms = sch.sangga_rooms || sch.sanggaRooms || [];
        document.querySelectorAll('[data-sangga-room]').forEach(inp => {
            const sgId = inp.dataset.sanggaRoom;
            const found = rooms.find(r => String(r.sangga_id) === String(sgId));
            inp.value = found ? found.room_name : '';
        });
    }

    function openCreateSanggaModal() { document.getElementById('createSanggaModal').classList.remove('hidden'); }
    function closeCreateSanggaModal() { document.getElementById('createSanggaModal').classList.add('hidden'); }

    function syncPicCheckbox() {
        const picId = document.getElementById('picStudentSelect').value;
        document.querySelectorAll('.sangga-member-cb').forEach(cb => {
            const badge = document.getElementById('picBadge_' + cb.value);
            if (cb.value === picId) {
                cb.checked = true;
                if (badge) badge.classList.remove('hidden');
            } else {
                if (badge) badge.classList.add('hidden');
            }
        });
        updateMemberCount();
    }

    function updateMemberCount() {
        const count = document.querySelectorAll('.sangga-member-cb:checked').length;
        document.getElementById('selectedMemberCount').textContent = count;
    }

    function filterSanggaMembers() {
        const q = document.getElementById('sanggaMemberSearch').value.toLowerCase().trim();
        document.querySelectorAll('.sangga-member-item').forEach(item => {
            item.classList.toggle('hidden', q && !item.dataset.search.includes(q));
        });
    }
</script>
@endsection
