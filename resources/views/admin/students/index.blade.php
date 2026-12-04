@extends('layouts.app')

@section('title', 'Master Siswa')

@section('content')
@php
    $safeRayons = collect($rayons ?? []);
    $safeEskuls = collect($eskuls ?? []);
    $eskulOptions = isset($eskulOptions) ? collect($eskulOptions) : $safeEskuls->whereIn('type', ['ESKUL', 'PRAMUKA'])->values();
    $senbudOptions = isset($senbudOptions) ? collect($senbudOptions) : $safeEskuls->where('type', 'SENBUD')->values();
    $produktifOptions = isset($produktifOptions) ? collect($produktifOptions) : $safeEskuls->where('type', 'PRODUKTIF')->values();
    $safeStudents = $students instanceof \Illuminate\Pagination\AbstractPaginator ? $students->items() : collect($students ?? []);
    $clashedIds = $clashedStudentIds ?? [];
    $clashCount = $clashCount ?? count($clashedIds);
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-xl font-black text-slate-900">Data Induk Siswa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data siswa, pemetaan rayon, serta penempatan ekstrakurikuler dan seni budaya.</p>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <!-- Import GSheet / Webhook Button -->
            <button
                type="button"
                onclick="openGsheetModal()"
                class="px-4 py-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-extrabold rounded-xl flex items-center gap-1.5 whitespace-nowrap transition-all"
            >
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Import Spreadsheet / GForm</span>
            </button>

            <a
                href="/admin/export/students"
                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold rounded-xl flex items-center gap-1.5 whitespace-nowrap transition-all"
            >
                <i class="bi bi-download"></i>
                <span>Export Excel</span>
            </a>

            <button
                type="button"
                onclick="openCreateStudentModal()"
                class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white text-xs font-extrabold rounded-xl shadow-md shadow-sky-900/10 flex items-center gap-1.5 whitespace-nowrap transition-all"
            >
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Siswa</span>
            </button>
        </div>
    </div>

    <!-- Clash Alert Banner -->
    @if($clashCount > 0)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-exclamation-triangle-fill text-lg"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-amber-900">Terdeteksi {{ $clashCount }} Bentrok Jadwal Siswa</h4>
                    <p class="text-[11px] text-amber-700 mt-0.5">Beberapa siswa memiliki jadwal ekstrakurikuler dan seni budaya di hari/jam yang bersamaan.</p>
                </div>
            </div>
            <a
                href="/admin/clash-detection"
                class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shrink-0 transition-all text-center"
            >
                Periksa Bentrok
            </a>
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="/admin/students" class="flex-1 flex items-center gap-2">
            <div class="relative flex-1 max-w-md">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Cari berdasarkan NIS atau Nama Siswa..."
                    class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                />
            </div>
            <button
                type="submit"
                class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-all"
            >
                Cari
            </button>
            @if(request('search'))
                <a
                    href="/admin/students"
                    class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all"
                >
                    Reset
                </a>
            @endif
        </form>

        <div class="text-xs text-slate-500 font-semibold">
            Total: <span class="text-slate-900 font-black">{{ $students instanceof \Illuminate\Pagination\AbstractPaginator ? $students->total() : count($safeStudents) }}</span> Siswa
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-black text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-3.5">NIS</th>
                        <th class="px-4 py-3.5">Nama Siswa</th>
                        <th class="px-4 py-3.5">Rayon</th>
                        <th class="px-4 py-3.5">Ekstrakurikuler</th>
                        <th class="px-4 py-3.5">Seni Budaya</th>
                        <th class="px-4 py-3.5">Eskul Produktif</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($safeStudents as $student)
                        @php
                            $eskulNames = $student->eskuls ? $student->eskuls->whereIn('type', ['ESKUL', 'PRAMUKA'])->pluck('name') : collect();
                            $senbudNames = $student->eskuls ? $student->eskuls->where('type', 'SENBUD')->pluck('name') : collect();
                            $produktifNames = $student->eskuls ? $student->eskuls->where('type', 'PRODUKTIF')->pluck('name') : collect();
                            $hasClash = in_array($student->id, $clashedIds);
                            $studentPayload = [
                                'id' => $student->id,
                                'nis' => $student->nis,
                                'name' => $student->name,
                                'rayon_id' => $student->rayon_id,
                                'primary_eskul_id' => $student->primary_eskul_id ?? ($student->eskuls?->whereIn('type', ['ESKUL', 'PRAMUKA'])->first()?->id ?? ''),
                                'primary_senbud_id' => $student->primary_senbud_id ?? ($student->eskuls?->where('type', 'SENBUD')->first()?->id ?? ''),
                                'primary_produktif_id' => $student->primary_produktif_id ?? ($student->eskuls?->where('type', 'PRODUKTIF')->first()?->id ?? ''),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5 font-mono font-bold text-slate-700">{{ $student->nis }}</td>
                            <td class="px-4 py-3.5 font-bold text-slate-900">{{ $student->name }}</td>
                            <td class="px-4 py-3.5">
                                @if($student->rayon)
                                    <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg font-bold text-[11px]">
                                        {{ $student->rayon->name }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($eskulNames->isNotEmpty())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($eskulNames as $en)
                                            <span class="px-2 py-0.5 bg-sky-50 text-sky-700 border border-sky-200/70 rounded-md font-bold text-[10px]">{{ $en }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($senbudNames->isNotEmpty())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($senbudNames as $sn)
                                            <span class="px-2 py-0.5 bg-purple-50 text-purple-700 border border-purple-200/70 rounded-md font-bold text-[10px]">{{ $sn }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($produktifNames->isNotEmpty())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($produktifNames as $pn)
                                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200/70 rounded-md font-bold text-[10px]">{{ $pn }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($hasClash)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full text-[10px] font-black">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Bentrok
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black">
                                        <i class="bi bi-check-circle-fill"></i> Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        onclick='openEditStudentModal(@json($studentPayload))'
                                        class="p-2 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-lg transition-all"
                                        title="Edit Siswa"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form method="POST" action="/admin/students/{{ $student->id }}" onsubmit="return confirm('Hapus data siswa &quot;{{ addslashes($student->name) }}&quot;? Seluruh rekaman presensi siswa ini akan ikut terhapus.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition-all"
                                            title="Hapus Siswa"
                                        >
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-slate-400">
                                <i class="bi bi-people text-3xl block mb-2"></i>
                                <span class="text-xs font-bold">Belum ada data siswa yang sesuai.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students instanceof \Illuminate\Pagination\AbstractPaginator && $students->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/40">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- GSHEET / SPREADSHEET IMPORT MODAL -->
<div id="gsheetModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-black text-slate-900">Import Data Siswa</h3>
                <p class="text-[11px] text-slate-500">Upload file Excel/CSV atau hubungkan langsung dengan Google Form.</p>
            </div>
            <button type="button" onclick="closeGsheetModal()" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="flex gap-2 p-1 bg-slate-100 rounded-xl text-xs font-bold">
            <button type="button" id="tabBtnUpload" onclick="switchGsheetTab('upload')" class="flex-1 py-2 rounded-lg bg-white text-slate-900 shadow-xs transition-all">
                Upload File Excel/CSV
            </button>
            <button type="button" id="tabBtnWebhook" onclick="switchGsheetTab('webhook')" class="flex-1 py-2 rounded-lg text-slate-500 hover:text-slate-800 transition-all">
                Webhook Google Form
            </button>
        </div>

        <div id="tabPanelUpload" class="space-y-4 text-xs">
            <form method="POST" action="/admin/import/students" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="p-4 bg-sky-50 border border-sky-200 rounded-2xl text-sky-900 space-y-1.5">
                    <p class="font-extrabold flex items-center gap-1.5"><i class="bi bi-info-circle-fill text-sky-600"></i> Format Kolom Excel / CSV:</p>
                    <p class="text-[11px]">Pastikan baris pertama header berisi: <code class="bg-white px-1.5 py-0.5 rounded border border-sky-200 font-mono">nis, nama, rayon, eskul, senbud</code> (atau <code class="bg-white px-1.5 py-0.5 rounded border border-sky-200 font-mono">produktif</code>).</p>
                </div>

                <div>
                    <label class="font-bold text-slate-700 block mb-1.5">Pilih File (.xlsx, .xls, .csv)</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="closeGsheetModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-xs">
                        <i class="bi bi-upload mr-1"></i> Upload & Import
                    </button>
                </div>
            </form>
        </div>

        <div id="tabPanelWebhook" class="hidden space-y-3 text-xs">
            <p class="text-slate-600 leading-relaxed">Salin script Google Apps Script di bawah ini ke Spreadsheet hasil Google Form agar setiap pengisian form otomatis masuk ke SIBAS:</p>
            <div class="relative">
                <pre id="appsScriptCode" class="bg-slate-900 text-emerald-300 p-4 rounded-2xl text-[11px] font-mono overflow-x-auto leading-relaxed">// Pasang di Google Spreadsheet: Extensions &gt; Apps Script
function onFormSubmit(e) {
  var url = "{{ url('/api/gform/webhook') }}";
  var payload = JSON.stringify({
    nis: e.namedValues['NIS'] ? e.namedValues['NIS'][0] : '',
    name: e.namedValues['Nama Lengkap'] ? e.namedValues['Nama Lengkap'][0] : '',
    rayon: e.namedValues['Rayon'] ? e.namedValues['Rayon'][0] : '',
    eskul: e.namedValues['Pilihan Ekstrakurikuler'] ? e.namedValues['Pilihan Ekstrakurikuler'][0] : '',
    senbud: e.namedValues['Pilihan Seni Budaya'] ? e.namedValues['Pilihan Seni Budaya'][0] : ''
  });
  UrlFetchApp.fetch(url, {
    method: "post",
    contentType: "application/json",
    headers: {
      "X-Webhook-Token": "ISI_GFORM_WEBHOOK_SECRET_DISINI"
    },
    payload: payload
  });
}</pre>
                <button type="button" onclick="copyAppsScript()" id="copyScriptBtn" class="mt-2 px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded-lg text-[11px] font-bold">
                    <i class="bi bi-clipboard mr-1"></i> Salin Script
                </button>
            </div>
        </div>
    </div>
</div>

<!-- CREATE STUDENT MODAL -->
<div id="createStudentModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <div>
                <h3 class="text-base font-black text-slate-900">Tambah Siswa Baru</h3>
                <p class="text-[11px] text-slate-500">Pilih Ekstrakurikuler dan Seni Budaya wajib, serta Ekstrakurikuler Produktif (opsional).</p>
            </div>
            <button type="button" onclick="closeCreateStudentModal()" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" action="/admin/students" class="space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700">NIS (Nomor Induk) <span class="text-rose-500">*</span></label>
                    <input type="text" name="nis" required placeholder="Contoh: 12301001" value="{{ old('nis') }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                    @error('nis') <p class="text-rose-600 font-bold mt-1 text-[11px]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="font-bold text-slate-700">Rayon Wilayah <span class="text-rose-500">*</span></label>
                    <select name="rayon_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                        @foreach($safeRayons as $r)
                            <option value="{{ $r->id }}" @selected(old('rayon_id') == $r->id)>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="font-bold text-slate-700">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Ahmad Rizki Pratama" value="{{ old('name') }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                @error('name') <p class="text-rose-600 font-bold mt-1 text-[11px]">{{ $message }}</p> @enderror
            </div>

            <div class="p-3.5 bg-sky-50/60 border border-sky-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-sky-950 flex items-center gap-1.5">
                        <i class="bi bi-award-fill text-sky-600"></i>
                        1. Pilihan Ekstrakurikuler <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                    </span>
                    <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">Opsional</span>
                </div>
                <select name="selected_eskul" class="w-full px-3.5 py-2.5 bg-white border border-sky-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-sky-500/20 text-slate-800">
                    <option value="">-- Pilih Cabang Ekstrakurikuler (Opsional) --</option>
                    @foreach($eskulOptions as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} {{ $es->instruktur ? '(Instruktur: ' . $es->instruktur->name . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="p-3.5 bg-purple-50/60 border border-purple-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-purple-950 flex items-center gap-1.5">
                        <i class="bi bi-palette-fill text-purple-600"></i>
                        2. Pilihan Seni Budaya <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                    </span>
                    <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">Opsional</span>
                </div>
                <select name="selected_senbud" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20 text-slate-800">
                    <option value="">-- Pilih Cabang Seni Budaya (Opsional) --</option>
                    @foreach($senbudOptions as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} {{ $es->instruktur ? '(Instruktur: ' . $es->instruktur->name . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="p-3.5 bg-emerald-50/60 border border-emerald-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-emerald-950 flex items-center gap-1.5">
                        <i class="bi bi-cpu-fill text-emerald-600"></i>
                        3. Pilihan Ekstrakurikuler Produktif <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                    </span>
                    <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">Opsional</span>
                </div>
                <select name="selected_produktif" class="w-full px-3.5 py-2.5 bg-white border border-emerald-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-800">
                    <option value="">-- Tidak Mengambil / Pilih Eskul Produktif --</option>
                    @foreach($produktifOptions as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} {{ $es->instruktur ? '(Instruktur: ' . $es->instruktur->name . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeCreateStudentModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition-all">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs flex items-center justify-center gap-1.5 transition-all">
                    <i class="bi bi-check-lg"></i>
                    <span>Simpan Siswa</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT STUDENT MODAL -->
<div id="editStudentModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <div>
                <h3 class="text-base font-black text-slate-900">Edit Data Siswa</h3>
                <p class="text-[11px] text-slate-500">Pilih Ekstrakurikuler dan Seni Budaya wajib, serta Ekstrakurikuler Produktif (opsional).</p>
            </div>
            <button type="button" onclick="closeEditStudentModal()" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="editStudentForm" method="POST" action="" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700">NIS (Nomor Induk) <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_nis" name="nis" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
                </div>
                <div>
                    <label class="font-bold text-slate-700">Rayon Wilayah <span class="text-rose-500">*</span></label>
                    <select id="edit_rayon_id" name="rayon_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20">
                        @foreach($safeRayons as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="font-bold text-slate-700">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_name" name="name" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
            </div>

            <div class="p-3.5 bg-sky-50/60 border border-sky-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-sky-950 flex items-center gap-1.5">
                        <i class="bi bi-award-fill text-sky-600"></i>
                        1. Pilihan Ekstrakurikuler <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                    </span>
                </div>
                <select id="edit_selected_eskul" name="selected_eskul" class="w-full px-3.5 py-2.5 bg-white border border-sky-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-sky-500/20 text-slate-800">
                    <option value="">-- Pilih Cabang Ekstrakurikuler (Opsional) --</option>
                    @foreach($eskulOptions as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} {{ $es->instruktur ? '(Instruktur: ' . $es->instruktur->name . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="p-3.5 bg-purple-50/60 border border-purple-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-purple-950 flex items-center gap-1.5">
                        <i class="bi bi-palette-fill text-purple-600"></i>
                        2. Pilihan Seni Budaya <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                    </span>
                </div>
                <select id="edit_selected_senbud" name="selected_senbud" class="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20 text-slate-800">
                    <option value="">-- Pilih Cabang Seni Budaya (Opsional) --</option>
                    @foreach($senbudOptions as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} {{ $es->instruktur ? '(Instruktur: ' . $es->instruktur->name . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="p-3.5 bg-emerald-50/60 border border-emerald-200 rounded-2xl space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-emerald-950 flex items-center gap-1.5">
                        <i class="bi bi-cpu-fill text-emerald-600"></i>
                        3. Pilihan Ekstrakurikuler Produktif <span class="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                    </span>
                </div>
                <select id="edit_selected_produktif" name="selected_produktif" class="w-full px-3.5 py-2.5 bg-white border border-emerald-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-800">
                    <option value="">-- Tidak Mengambil / Pilih Eskul Produktif --</option>
                    @foreach($produktifOptions as $es)
                        <option value="{{ $es->id }}">{{ $es->name }} {{ $es->instruktur ? '(Instruktur: ' . $es->instruktur->name . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeEditStudentModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition-all">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs flex items-center justify-center gap-1.5 transition-all">
                    <i class="bi bi-save"></i>
                    <span>Perbarui Siswa</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openGsheetModal() {
        document.getElementById('gsheetModal').classList.remove('hidden');
    }
    function closeGsheetModal() {
        document.getElementById('gsheetModal').classList.add('hidden');
    }
    function switchGsheetTab(tab) {
        const up = document.getElementById('tabPanelUpload');
        const wb = document.getElementById('tabPanelWebhook');
        const btnUp = document.getElementById('tabBtnUpload');
        const btnWb = document.getElementById('tabBtnWebhook');
        if (tab === 'upload') {
            up.classList.remove('hidden'); wb.classList.add('hidden');
            btnUp.className = 'flex-1 py-2 rounded-lg bg-white text-slate-900 shadow-xs transition-all';
            btnWb.className = 'flex-1 py-2 rounded-lg text-slate-500 hover:text-slate-800 transition-all';
        } else {
            wb.classList.remove('hidden'); up.classList.add('hidden');
            btnWb.className = 'flex-1 py-2 rounded-lg bg-white text-slate-900 shadow-xs transition-all';
            btnUp.className = 'flex-1 py-2 rounded-lg text-slate-500 hover:text-slate-800 transition-all';
        }
    }
    function copyAppsScript() {
        const text = document.getElementById('appsScriptCode').innerText;
        navigator.clipboard.writeText(text);
        const btn = document.getElementById('copyScriptBtn');
        btn.innerHTML = '<i class="bi bi-check-lg mr-1"></i> Tersalin!';
        setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard mr-1"></i> Salin Script', 2000);
    }
    function openCreateStudentModal() {
        document.getElementById('createStudentModal').classList.remove('hidden');
    }
    function closeCreateStudentModal() {
        document.getElementById('createStudentModal').classList.add('hidden');
    }
    function openEditStudentModal(s) {
        document.getElementById('editStudentForm').action = '/admin/students/' + s.id;
        document.getElementById('edit_nis').value = s.nis || '';
        document.getElementById('edit_name').value = s.name || '';
        document.getElementById('edit_rayon_id').value = s.rayon_id || '';
        document.getElementById('edit_selected_eskul').value = s.primary_eskul_id || '';
        document.getElementById('edit_selected_senbud').value = s.primary_senbud_id || '';
        document.getElementById('edit_selected_produktif').value = s.primary_produktif_id || '';
        document.getElementById('editStudentModal').classList.remove('hidden');
    }
    function closeEditStudentModal() {
        document.getElementById('editStudentModal').classList.add('hidden');
    }
</script>
@endsection
