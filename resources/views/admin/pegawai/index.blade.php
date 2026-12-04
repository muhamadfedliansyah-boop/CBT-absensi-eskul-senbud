@extends('layouts.app')

@section('title', 'Data Pegawai & Penentuan Role - SIBAS')

@section('content')
@php
    $items = method_exists($pegawaiList, 'items') ? $pegawaiList->items() : $pegawaiList;
@endphp
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Master Data Pegawai &amp; Penentuan Role</h2>
            <p class="text-xs text-slate-500">Admin menentukan role dan data pegawai terlebih dahulu, kemudian membuat akun User login untuk pegawai tersebut.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="/admin/users" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs">
                <i class="bi bi-people-fill text-[#0077b6]"></i><span>Lihat Akun User</span>
            </a>
            <button type="button" onclick="openPegawaiModal('pegawai-create-modal')" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs active:scale-95">
                <i class="bi bi-person-plus-fill"></i><span>Tambah Pegawai</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Pegawai</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $totalPegawai }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#0077b6] flex items-center justify-center text-lg"><i class="bi bi-person-vcard-fill"></i></div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Sudah Punya Akun User</div>
                <div class="text-2xl font-black text-emerald-700 mt-1">{{ $withUserCount }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg"><i class="bi bi-person-check-fill"></i></div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Belum Punya Akun User</div>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ $withoutUserCount }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg"><i class="bi bi-person-exclamation"></i></div>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        <form method="GET" action="/admin/pegawai" class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Nama / NIP / Email / Jabatan..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#0077b6]/20" />
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            </div>
            <select name="role_id" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold">
                <option value="">Semua Role</option>
                @foreach($roles as $r)
                    <option value="{{ $r->id }}" {{ (string)$roleFilter === (string)$r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold">Filter</button>
            @if($search !== '' || !empty($roleFilter))
                <a href="/admin/pegawai" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">NIP</th>
                        <th class="py-3 px-4 whitespace-nowrap">Nama Pegawai</th>
                        <th class="py-3 px-4 whitespace-nowrap">Jabatan</th>
                        <th class="py-3 px-4 whitespace-nowrap">Role Hak Akses</th>
                        <th class="py-3 px-4 whitespace-nowrap">Kontak</th>
                        <th class="py-3 px-4 whitespace-nowrap">Akun Login User</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($items as $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap">{{ $p->nip ?: '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $p->nama }}</div>
                                @if($p->email)
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $p->email }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $p->jabatan ?: '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-sky-50 border border-sky-200 text-[#0077b6] rounded-lg text-[10px] font-extrabold uppercase">
                                    {{ $p->role?->name ?? 'Belum Diatur' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap">{{ $p->no_hp ?: '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($p->user)
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>{{ $p->user->email }}</span>
                                    </div>
                                @else
                                    <button type="button" onclick='openCreateAccountModal(@json($p))' class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-[10px] font-extrabold inline-flex items-center gap-1">
                                        <i class="bi bi-key-fill"></i><span>Buat Akun User</span>
                                    </button>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" onclick='openPegawaiEdit(@json($p))' class="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50" title="Edit Pegawai / Role"><i class="bi bi-pencil-square"></i></button>
                                    <form method="POST" action="/admin/pegawai/{{ $p->id }}" onsubmit="return confirm('Hapus pegawai &quot;{{ addslashes($p->nama) }}&quot;?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 px-4 text-center text-slate-400">Belum ada data pegawai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($pegawaiList, 'hasPages') && $pegawaiList->hasPages())
            <div class="pt-4 mt-4 border-t border-slate-100">{{ $pegawaiList->links() }}</div>
        @endif
    </div>
</div>

<!-- CREATE PEGAWAI MODAL -->
<div id="pegawai-create-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Tambah Data Pegawai &amp; Role</h3>
        <form method="POST" action="/admin/pegawai" class="space-y-3 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div><label class="font-bold text-slate-700">NIP (Opsional)</label><input type="text" name="nip" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
                <div><label class="font-bold text-slate-700">No. HP (Opsional)</label><input type="text" name="no_hp" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            </div>
            <div><label class="font-bold text-slate-700">Nama Lengkap Pegawai</label><input type="text" name="nama" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email Pegawai (Opsional)</label><input type="email" name="email" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Jabatan / Unit</label><input type="text" name="jabatan" placeholder="Contoh: Staf Kesiswaan / Pembimbing Rayon" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Role Hak Akses</label>
                <select name="role_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($roles as $ro)
                        <option value="{{ $ro->id }}">{{ $ro->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closePegawaiModal('pegawai-create-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan Pegawai</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT PEGAWAI MODAL -->
<div id="pegawai-edit-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Edit Data Pegawai &amp; Role</h3>
        <form id="pegawai-edit-form" method="POST" action="" class="space-y-3 text-xs">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div><label class="font-bold text-slate-700">NIP</label><input type="text" name="nip" id="peg-edit-nip" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
                <div><label class="font-bold text-slate-700">No. HP</label><input type="text" name="no_hp" id="peg-edit-hp" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            </div>
            <div><label class="font-bold text-slate-700">Nama Lengkap</label><input type="text" name="nama" id="peg-edit-nama" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Email</label><input type="email" name="email" id="peg-edit-email" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Jabatan</label><input type="text" name="jabatan" id="peg-edit-jabatan" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div>
                <label class="font-bold text-slate-700">Role Hak Akses (Otomatis sinkron ke Akun User)</label>
                <select name="role_id" id="peg-edit-role" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($roles as $ro)
                        <option value="{{ $ro->id }}">{{ $ro->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closePegawaiModal('pegawai-edit-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<!-- CREATE USER FROM PEGAWAI MODAL -->
<div id="pegawai-user-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <div>
            <h3 class="text-base font-black text-slate-900">Buat Akun Login User</h3>
            <p id="peg-user-subtitle" class="text-xs text-slate-500 mt-0.5"></p>
        </div>
        <form id="pegawai-user-form" method="POST" action="" class="space-y-3 text-xs">
            @csrf
            <div><label class="font-bold text-slate-700">Email Login</label><input type="email" name="email" id="peg-user-email" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div><label class="font-bold text-slate-700">Password</label><input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl" /></div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="closePegawaiModal('pegawai-user-modal')" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-xs">Buat Akun User</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openPegawaiModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closePegawaiModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }
    function openPegawaiEdit(p) {
        document.getElementById('pegawai-edit-form').action = '/admin/pegawai/' + p.id;
        document.getElementById('peg-edit-nip').value = p.nip || '';
        document.getElementById('peg-edit-hp').value = p.no_hp || '';
        document.getElementById('peg-edit-nama').value = p.nama || '';
        document.getElementById('peg-edit-email').value = p.email || '';
        document.getElementById('peg-edit-jabatan').value = p.jabatan || '';
        document.getElementById('peg-edit-role').value = p.role_id || '';
        openPegawaiModal('pegawai-edit-modal');
    }
    function openCreateAccountModal(p) {
        document.getElementById('pegawai-user-form').action = '/admin/pegawai/' + p.id + '/create-user';
        document.getElementById('peg-user-subtitle').textContent = 'Pegawai: ' + (p.nama || '-') + ' (Role: ' + (p.role?.name || '-') + ')';
        document.getElementById('peg-user-email').value = p.email || '';
        openPegawaiModal('pegawai-user-modal');
    }
</script>
@endpush
