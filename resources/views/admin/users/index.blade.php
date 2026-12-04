@extends('layouts.app')

@section('title', 'Manajemen Pengguna - SIBAS')

@section('content')
@php
    $userList = method_exists($users, 'items') ? $users->items() : $users;
@endphp
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Manajemen Pengguna &amp; Hak Akses</h2>
            <p class="text-xs text-slate-500">Kelola akun admin, verifikasi instruktur baru, dan pembimbing siswa.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
            <form id="users-import-form" method="POST" action="/admin/import/users" enctype="multipart/form-data" class="inline">
                @csrf
                <input type="file" id="users-import-file" name="file" accept=".xlsx,.xls,.csv" class="sr-only" onchange="if(this.files.length) document.getElementById('users-import-form').submit();" />
                <label for="users-import-file" class="cursor-pointer px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0">
                    <i class="bi bi-file-earmark-spreadsheet"></i><span>Import Excel / Spreadsheet</span>
                </label>
            </form>
            <button type="button" onclick="openUserModal('user-create-modal')" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs whitespace-nowrap shrink-0 active:scale-95">
                <i class="bi bi-person-plus-fill"></i><span>Tambah Pengguna</span>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">Nama &amp; Pegawai</th>
                        <th class="py-3 px-4 whitespace-nowrap">Email / Username</th>
                        <th class="py-3 px-4 whitespace-nowrap">Peran (Role)</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status Akun</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($userList as $u)
                        @php $effectiveRole = $u->getEffectiveRole(); @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                @if($u->pegawai)
                                    <div class="text-[10px] text-slate-400 font-semibold">Pegawai: {{ $u->pegawai->nama }}{{ $u->pegawai->nip ? ' • NIP ' . $u->pegawai->nip : '' }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $u->email }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-800 rounded-lg text-[10px] font-extrabold uppercase whitespace-nowrap">{{ $effectiveRole?->name ?? 'User' }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if(($u->is_active ?? true) !== false)
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold whitespace-nowrap">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-full text-[10px] font-extrabold whitespace-nowrap">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openUserEdit(@json($u))' class="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50"><i class="bi bi-pencil-square"></i></button>
                                    <form method="POST" action="/admin/users/{{ $u->id }}" onsubmit="return confirm('Hapus pengguna &quot;{{ addslashes($u->name) }}&quot;?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-4 text-center text-slate-400">Belum ada data pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($users, 'hasPages') && $users->hasPages())
            <div class="pt-4 mt-4 border-t border-slate-100">{{ $users->links() }}</div>
        @endif
    </div>
</div>

<!-- CREATE MODAL -->
<div id="user-create-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Tambah Akun Pengguna</h3>
        <form method="POST" action="/admin/users" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700">Pilih Data Pegawai (Opsional)</label>
                <select name="pegawai_id" id="user-create-pegawai" onchange="prefillFromPegawai(this)" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">-- Buat otomatis Pegawai baru --</option>
                    @foreach($availablePegawai ?? [] as $ap)
                        <option value="{{ $ap->id }}" data-nama="{{ $ap->nama }}" data-email="{{ $ap->email }}" data-role="{{ $ap->role_id }}">{{ $ap->nama }} ({{ $ap->role?->name ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div><label class="font-bold text-slate-700">Nama Lengkap</label><input type="text" name="name" id="user-create-name" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email Resmi</label><input type="email" name="email" id="user-create-email" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Password</label><input type="password" name="password" required minlength="6" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Hak Akses Role</label>
                <select name="role_id" id="user-create-role" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($roles as $ro)
                        <option value="{{ $ro->id }}">{{ $ro->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeUserModal('user-create-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="user-edit-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Edit Akun Pengguna</h3>
        <form id="user-edit-form" method="POST" action="" class="space-y-3 text-xs">
            @csrf @method('PUT')
            <div>
                <label class="font-bold text-slate-700">Pegawai Terhubung</label>
                <select name="pegawai_id" id="user-edit-pegawai" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">-- Tidak terhubung --</option>
                    @foreach($allPegawai ?? [] as $ap)
                        <option value="{{ $ap->id }}">{{ $ap->nama }} ({{ $ap->role?->name ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div><label class="font-bold text-slate-700">Nama</label><input type="text" name="name" id="user-edit-name" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email</label><input type="email" name="email" id="user-edit-email" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Password Baru (Kosongkan jika tidak diubah)</label><input type="password" name="password" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Hak Akses Role</label>
                <select name="role_id" id="user-edit-role" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($roles as $ro)
                        <option value="{{ $ro->id }}">{{ $ro->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closeUserModal('user-edit-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openUserModal(id) { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeUserModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }
function prefillFromPegawai(select) {
    const opt = select.options[select.selectedIndex];
    if (!opt || !opt.value) return;
    if (opt.dataset.nama) document.getElementById('user-create-name').value = opt.dataset.nama;
    if (opt.dataset.email) document.getElementById('user-create-email').value = opt.dataset.email;
    if (opt.dataset.role) document.getElementById('user-create-role').value = opt.dataset.role;
}
function openUserEdit(u) {
    document.getElementById('user-edit-form').action = '/admin/users/' + u.id;
    document.getElementById('user-edit-pegawai').value = u.pegawai_id || '';
    document.getElementById('user-edit-name').value = u.name || '';
    document.getElementById('user-edit-email').value = u.email || '';
    document.getElementById('user-edit-role').value = (u.pegawai && u.pegawai.role_id) ? u.pegawai.role_id : (u.role_id || '');
    openUserModal('user-edit-modal');
}
</script>
@endpush
