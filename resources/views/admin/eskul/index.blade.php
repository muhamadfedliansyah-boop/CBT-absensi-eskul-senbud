@extends('layouts.app')

@section('title', 'Kelola Ekstrakurikuler - SIBAS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Kelola Ekstrakurikuler &amp; Seni Budaya</h2>
            <p class="text-xs text-slate-500">Daftar cabang kegiatan eskul, seni budaya, dan instruktur pengampunya.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <form id="eskul-import-form" method="POST" action="/admin/import/eskuls" enctype="multipart/form-data" class="inline">
                @csrf
                <input type="file" id="eskul-import-file" name="file" accept=".xlsx,.xls,.csv" class="sr-only" onchange="if(this.files.length) document.getElementById('eskul-import-form').submit();" />
                <label for="eskul-import-file" class="cursor-pointer px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                    <i class="bi bi-file-earmark-spreadsheet"></i><span>Import Excel / Spreadsheet</span>
                </label>
            </form>
            <button type="button" onclick="openModal('eskul-create-modal')" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0 active:scale-95">
                <i class="bi bi-plus-circle"></i><span>Tambah Cabang Eskul</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">Nama Ekstrakurikuler</th>
                        <th class="py-3 px-4 whitespace-nowrap">Kategori</th>
                        <th class="py-3 px-4 whitespace-nowrap">Instruktur / Pembina</th>
                        <th class="py-3 px-4 whitespace-nowrap">Jumlah Siswa</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($eskuls as $eskul)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">{{ $eskul->name }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($eskul->type === 'SENBUD')
                                    <span class="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-full text-[10px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap"><i class="bi bi-palette-fill text-purple-500"></i>Seni Budaya</span>
                                @elseif($eskul->type === 'PRODUKTIF')
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap"><i class="bi bi-cpu-fill text-emerald-500"></i>Ekstrakurikuler Produktif</span>
                                @elseif($eskul->type === 'PRAMUKA')
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-[10px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap"><i class="bi bi-compass-fill text-amber-500"></i>Pramuka</span>
                                @else
                                    <span class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200 rounded-full text-[10px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap"><i class="bi bi-award-fill text-sky-500"></i>Ekstrakurikuler</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">{!! $eskul->instruktur?->name ? e($eskul->instruktur->name) : '<span class="text-amber-600 font-bold">Belum Ditentukan</span>' !!}</td>
                            <td class="py-3.5 px-4 font-semibold whitespace-nowrap">{{ $eskul->students_count ?? $eskul->students?->count() ?? 0 }} Siswa</td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openEskulEdit(@json($eskul))' class="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50"><i class="bi bi-pencil-square"></i></button>
                                    <form method="POST" action="/admin/eskul/{{ $eskul->id }}" onsubmit="return confirm('Hapus cabang eskul &quot;{{ addslashes($eskul->name) }}&quot;?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-4 text-center text-slate-400">Belum ada data ekstrakurikuler.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($eskuls instanceof \Illuminate\Pagination\AbstractPaginator && $eskuls->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/40">
                {{ $eskuls->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- CREATE MODAL -->
<div id="eskul-create-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Tambah Ekstrakurikuler / Seni Budaya Baru</h3>
        <form method="POST" action="/admin/eskul" class="space-y-3 text-xs">
            @csrf
            <div><label class="font-bold text-slate-700">Nama Eskul / Cabang</label><input type="text" name="name" required placeholder="contoh: Seni Tari Tradisional / Robotika" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Jenis / Kategori</label>
                <select name="type" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="ESKUL">Ekstrakurikuler</option>
                    <option value="SENBUD">Seni Budaya</option>
                    <option value="PRODUKTIF">Ekstrakurikuler Produktif</option>
                    <option value="PRAMUKA">Pramuka Wajib</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Instruktur Pembina</label>
                <select name="instruktur_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">-- Pilih Instruktur Pengampu --</option>
                    @foreach($instructors as $ins)
                        <option value="{{ $ins->id }}">{{ $ins->name }} ({{ $ins->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeModal('eskul-create-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="eskul-edit-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Edit Ekstrakurikuler / Seni Budaya</h3>
        <form id="eskul-edit-form" method="POST" action="" class="space-y-3 text-xs">
            @csrf @method('PUT')
            <div><label class="font-bold text-slate-700">Nama Eskul / Cabang</label><input type="text" name="name" id="eskul-edit-name" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Jenis / Kategori</label>
                <select name="type" id="eskul-edit-type" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="ESKUL">Ekstrakurikuler</option>
                    <option value="SENBUD">Seni Budaya</option>
                    <option value="PRODUKTIF">Ekstrakurikuler Produktif</option>
                    <option value="PRAMUKA">Pramuka Wajib</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Instruktur Pembina</label>
                <select name="instruktur_id" id="eskul-edit-inst" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">-- Pilih Instruktur Pengampu --</option>
                    @foreach($instructors as $ins)
                        <option value="{{ $ins->id }}">{{ $ins->name }} ({{ $ins->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeModal('eskul-edit-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }
function openEskulEdit(e) {
    document.getElementById('eskul-edit-form').action = '/admin/eskul/' + e.id;
    document.getElementById('eskul-edit-name').value = e.name || '';
    document.getElementById('eskul-edit-type').value = e.type || 'ESKUL';
    document.getElementById('eskul-edit-inst').value = e.instruktur_id || '';
    openModal('eskul-edit-modal');
}
</script>
@endpush
