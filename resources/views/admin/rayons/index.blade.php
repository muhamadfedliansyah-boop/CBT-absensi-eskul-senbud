@extends('layouts.app')

@section('title', 'Kelola Rayon & Pembimbing - SIBAS')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Kelola Rayon &amp; Guru Pembimbing Siswa (PS)</h2>
            <p class="text-xs text-slate-500">Daftar kelompok rayon siswa beserta guru pembimbing yang bertanggung jawab.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <button type="button" onclick="openRayonModal('rayon-create-ps-modal')" class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                <i class="bi bi-person-plus-fill"></i><span>Buat Akun PS Baru</span>
            </button>
            <button type="button" onclick="openRayonModal('rayon-create-modal')" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0 active:scale-95">
                <i class="bi bi-geo-alt-fill"></i><span>Tambah Rayon</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">Nama Rayon</th>
                        <th class="py-3 px-4 whitespace-nowrap">Guru Pembimbing Siswa (PS)</th>
                        <th class="py-3 px-4 whitespace-nowrap">Total Anggota Siswa</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($rayons as $r)
                        @php $psUser = $r->pembimbingSiswa; @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">{{ $r->name }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                @if($psUser?->name)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-sky-50 text-sky-800 border border-sky-200 rounded-lg text-[11px] font-bold">
                                        <i class="bi bi-person-check-fill text-sky-600"></i>{{ $psUser->name }}
                                    </span>
                                @else
                                    <span class="text-amber-600 font-bold">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">{{ $r->students?->count() ?? 0 }} Siswa</td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openRayonEdit(@json($r))' class="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50"><i class="bi bi-pencil-square"></i></button>
                                    <form method="POST" action="/admin/rayons/{{ $r->id }}" onsubmit="return confirm('Hapus rayon &quot;{{ addslashes($r->name) }}&quot;?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 px-4 text-center text-slate-400">Belum ada data rayon.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rayons instanceof \Illuminate\Pagination\AbstractPaginator && $rayons->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/40">
                {{ $rayons->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- CREATE RAYON MODAL -->
<div id="rayon-create-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Tambah Rayon Baru</h3>
        <form method="POST" action="/admin/rayons" class="space-y-3 text-xs">
            @csrf
            <div><label class="font-bold text-slate-700">Nama Rayon</label><input type="text" name="name" required placeholder="contoh: Ciawi 1, Wikrama 3" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Guru Pembimbing Siswa (PS)</label>
                <select name="ps_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($psUsers as $ps)
                        <option value="{{ $ps->id }}">{{ $ps->name }} ({{ $ps->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeRayonModal('rayon-create-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan Rayon</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT RAYON MODAL -->
<div id="rayon-edit-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Edit Rayon</h3>
        <form id="rayon-edit-form" method="POST" action="" class="space-y-3 text-xs">
            @csrf @method('PUT')
            <div><label class="font-bold text-slate-700">Nama Rayon</label><input type="text" name="name" id="rayon-edit-name" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Guru Pembimbing Siswa (PS)</label>
                <select name="ps_id" id="rayon-edit-ps" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($psUsers as $ps)
                        <option value="{{ $ps->id }}">{{ $ps->name }} ({{ $ps->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeRayonModal('rayon-edit-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<!-- CREATE PS USER MODAL -->
<div id="rayon-create-ps-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <div>
                <h3 class="text-base font-black text-slate-900">Buat Akun PS Baru</h3>
                <p class="text-[11px] text-slate-400">Membuat akun Guru Pembimbing Siswa (PS).</p>
            </div>
            <button type="button" onclick="closeRayonModal('rayon-create-ps-modal')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" action="/admin/rayons/create-ps" class="space-y-3.5 text-xs">
            @csrf
            <div><label class="font-bold text-slate-700">Nama Lengkap Guru PS</label><input type="text" name="name" required placeholder="Contoh: Ibu Ani Rahmawati, S.Pd." class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email Akun (Login)</label><input type="email" name="email" required placeholder="ps.ani@sekolah.sch.id" class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Kata Sandi (Password)</label><input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter..." class="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeRayonModal('rayon-create-ps-modal')" class="flex-1 py-2.5 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold shadow-xs">Simpan Akun PS</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openRayonModal(id) { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeRayonModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }
function openRayonEdit(r) {
    document.getElementById('rayon-edit-form').action = '/admin/rayons/' + r.id;
    document.getElementById('rayon-edit-name').value = r.name || '';
    document.getElementById('rayon-edit-ps').value = r.ps_id || '';
    openRayonModal('rayon-edit-modal');
}
</script>
@endpush
