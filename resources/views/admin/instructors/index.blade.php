@extends('layouts.app')

@section('title', 'Seluruh Data Instruktur - SIBAS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Seluruh Data Instruktur &amp; Pembina</h2>
            <p class="text-xs text-slate-500">Kelola akun staf instruktur pengampu kegiatan ekstrakurikuler &amp; seni budaya.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <form id="inst-import-form" method="POST" action="/admin/import/users" enctype="multipart/form-data" class="inline">
                @csrf
                <input type="file" id="inst-import-file" name="file" accept=".xlsx,.xls,.csv" class="sr-only" onchange="if(this.files.length) document.getElementById('inst-import-form').submit();" />
                <label for="inst-import-file" class="cursor-pointer px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                    <i class="bi bi-file-earmark-spreadsheet"></i><span>Import Excel / Spreadsheet</span>
                </label>
            </form>
            <button type="button" onclick="openInstCreate()" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                <i class="bi bi-person-plus-fill"></i><span>Tambah Akun Instruktur</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">Nama Instruktur</th>
                        <th class="py-3 px-4 whitespace-nowrap">Email Akun</th>
                        <th class="py-3 px-4 whitespace-nowrap">Role Status</th>
                        <th class="py-3 px-4 whitespace-nowrap">Eskul Yang Diampu</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($instructors as $inst)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-sky-100 text-[#0077b6] flex items-center justify-center font-bold text-xs shrink-0">{{ strtoupper(substr($inst->name, 0, 1)) }}</div>
                                    <span class="whitespace-nowrap">{{ $inst->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">{{ $inst->email }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-full text-[10px] font-extrabold">{{ $inst->role?->name ?? 'Instruktur' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($inst->eskuls && $inst->eskuls->count() > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($inst->eskuls as $e)
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-bold whitespace-nowrap">{{ $e->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-amber-600 font-bold text-[11px] whitespace-nowrap">Belum Mengampu Eskul</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openInstEdit(@json($inst))' class="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50" title="Edit akun instruktur"><i class="bi bi-pencil-square"></i></button>
                                    <form method="POST" action="/admin/instructors/{{ $inst->id }}" onsubmit="return confirm('Hapus akun instruktur &quot;{{ addslashes($inst->name) }}&quot;?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus akun instruktur"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-4 text-center text-slate-400">Belum ada data instruktur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($instructors instanceof \Illuminate\Pagination\AbstractPaginator && $instructors->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/40">
                {{ $instructors->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- CREATE MODAL -->
<div id="inst-create-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Tambah Akun Instruktur Baru</h3>
        <form method="POST" action="/admin/instructors" class="space-y-3 text-xs">
            @csrf
            <div><label class="font-bold text-slate-700">Nama Lengkap &amp; Gelar</label><input type="text" name="name" required placeholder="Contoh: Drs. Ahmad Subarjo" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email Login</label><input type="email" name="email" required placeholder="contoh@sekolah.sch.id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Password</label><input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeInstCreate()" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="inst-edit-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Edit Akun Instruktur</h3>
        <form id="inst-edit-form" method="POST" action="" class="space-y-3 text-xs">
            @csrf @method('PUT')
            <div><label class="font-bold text-slate-700">Nama Lengkap</label><input type="text" name="name" id="inst-edit-name" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email Login</label><input type="email" name="email" id="inst-edit-email" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Password Baru (Opsional)</label><input type="password" name="password" placeholder="Kosongkan jika tidak ubah password" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeInstEdit()" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openInstCreate() { const m = document.getElementById('inst-create-modal'); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeInstCreate() { const m = document.getElementById('inst-create-modal'); m.classList.add('hidden'); m.classList.remove('flex'); }
function openInstEdit(inst) {
    document.getElementById('inst-edit-form').action = '/admin/instructors/' + inst.id;
    document.getElementById('inst-edit-name').value = inst.name || '';
    document.getElementById('inst-edit-email').value = inst.email || '';
    const m = document.getElementById('inst-edit-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
function closeInstEdit() { const m = document.getElementById('inst-edit-modal'); m.classList.add('hidden'); m.classList.remove('flex'); }
</script>
@endpush
