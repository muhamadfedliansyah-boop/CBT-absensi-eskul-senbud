@extends('layouts.app')

@section('title', 'Kelola Dispensasi & Izin - SIBAS')

@section('content')
@php
    $list = method_exists($dispensasiList, 'items') ? $dispensasiList->items() : $dispensasiList;
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-slate-900">Kelola Surat Izin &amp; Dispensasi Siswa</h2>
            <p class="text-xs text-slate-500">Terbitkan surat dispensasi lomba, izin sakit, atau dinas luar untuk siswa bimbingan rayon.</p>
        </div>

        <button type="button" onclick="document.getElementById('ps-dispen-modal').classList.remove('hidden'); document.getElementById('ps-dispen-modal').classList.add('flex');" class="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 shrink-0 active:scale-95">
            <i class="bi bi-file-earmark-plus"></i><span>Terbitkan Dispensasi / Izin</span>
        </button>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 whitespace-nowrap">Siswa &amp; Rayon</th>
                        <th class="py-3 px-4 whitespace-nowrap">Cabang Eskul</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tanggal Pertemuan</th>
                        <th class="py-3 px-4 whitespace-nowrap">Jenis Izin</th>
                        <th class="py-3 px-4 whitespace-nowrap">Alasan / Keterangan</th>
                        <th class="py-3 px-4 whitespace-nowrap">Diterbitkan Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($list as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $item->student?->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $item->student?->nis }} • {{ $item->student?->rayon?->name }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">{{ $item->schedule?->eskul?->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-mono whitespace-nowrap">{{ $item->schedule?->activity_date ?? '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $item->status === 'DISPEN' ? 'bg-purple-50 text-purple-700 border border-purple-200' : ($item->status === 'IZIN' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-700">{{ $item->notes }}</td>
                            <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">{{ $item->dispensasiBy?->name ?? 'PS' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-4 text-center text-slate-400">Belum ada data dispensasi / izin tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($dispensasiList, 'hasPages') && $dispensasiList->hasPages())
            <div class="pt-4 border-t border-slate-100 mt-4">{{ $dispensasiList->links() }}</div>
        @endif
    </div>
</div>

<!-- CREATE MODAL -->
<div id="ps-dispen-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
        <h3 class="text-base font-black text-slate-900">Terbitkan Dispensasi / Surat Izin</h3>
        <form method="POST" action="/ps/dispensasi" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700">Pilih Siswa</label>
                <select name="student_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($students as $st)
                        <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->nis }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Pilih Jadwal Sesi Eskul</label>
                <select name="schedule_id" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($schedules as $sch)
                        <option value="{{ $sch->id }}">{{ $sch->eskul?->name }} • {{ $sch->activity_date }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Status Izin</label>
                <select name="status" required class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="DISPEN">Dispensasi Kegiatan Sekolah / Lomba</option>
                    <option value="IZIN">Izin Keperluan Keluarga</option>
                    <option value="SAKIT">Surat Keterangan Sakit</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Keterangan / Alasan</label>
                <textarea name="notes" required rows="3" placeholder="contoh: Mengikuti Lomba Debat Bahasa Inggris Tingkat Provinsi" class="w-full mt-1 p-2.5 bg-slate-50 border border-slate-200 rounded-xl"></textarea>
            </div>
            <div class="flex gap-2 pt-3">
                <button type="button" onclick="document.getElementById('ps-dispen-modal').classList.add('hidden'); document.getElementById('ps-dispen-modal').classList.remove('flex');" class="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs">Simpan Dispensasi</button>
            </div>
        </form>
    </div>
</div>
@endsection
