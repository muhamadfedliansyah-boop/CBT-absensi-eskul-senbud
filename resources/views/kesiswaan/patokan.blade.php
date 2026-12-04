@extends('layouts.app')

@section('title', 'Patokan Awal Kehadiran Kesiswaan - SIBAS')

@section('content')
@php
    $studentList = method_exists($students, 'items') ? $students->items() : $students;
    $statusOptions = ['HADIR', 'SAKIT', 'IZIN', 'ALPA', 'DISPEN'];
@endphp
<div class="space-y-6">
    <!-- Header & Excel Actions -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-black text-slate-900">Patokan Awal Kehadiran (Kesiswaan)</h2>
            <p class="text-xs text-slate-500">Cukup input atau import data siswa &amp; status tanggal tersebut — sistem otomatis mendeteksi cabang Eskul/Senbud siswa dan mengisinya sebagai patokan awal yang bisa diabsen ulang oleh Instruktur, PS, atau Admin.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="/kesiswaan/template?date={{ $activityDate }}" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-bold flex items-center gap-2 shadow-xs">
                <i class="bi bi-download text-[#0077b6]"></i><span>Download Template Excel</span>
            </a>
            <button type="button" onclick="document.getElementById('kesiswaan-import-modal').classList.remove('hidden'); document.getElementById('kesiswaan-import-modal').classList.add('flex');" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold flex items-center gap-2 shadow-xs">
                <i class="bi bi-file-earmark-spreadsheet"></i><span>Import Excel Kesiswaan</span>
            </button>
        </div>
    </div>

    <!-- Stats for Selected Date -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-slate-400">Terinput ({{ $activityDate }})</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_input'] }} Siswa</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-emerald-600">Patokan HADIR</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['hadir'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-sky-600">SAKIT / IZIN / DISPEN</div>
            <div class="text-2xl font-black text-[#0077b6] mt-1">{{ $stats['sakit_izin'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-extrabold uppercase text-rose-600">Patokan ALPA</div>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $stats['alpa'] }}</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-xs">
        <form method="GET" action="/kesiswaan/patokan-kehadiran" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs items-end">
            <div>
                <label class="font-bold text-slate-700">Tanggal Pertemuan</label>
                <input type="date" name="date" value="{{ $activityDate }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
            </div>
            <div>
                <label class="font-bold text-slate-700">Filter Rayon</label>
                <select name="rayon_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">Semua Rayon</option>
                    @foreach($rayons as $ry)
                        <option value="{{ $ry->id }}" {{ (string)$rayonId === (string)$ry->id ? 'selected' : '' }}>{{ $ry->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Filter Cabang (Opsional)</label>
                <select name="eskul_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">Otomatis Semua Cabang Siswa</option>
                    @foreach($eskuls as $es)
                        <option value="{{ $es->id }}" {{ (string)$eskulId === (string)$es->id ? 'selected' : '' }}>{{ $es->name }} ({{ $es->type }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700">Cari NIS / Nama</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Ketik NIS atau nama..." class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold">Tampilkan</button>
                <a href="/kesiswaan/patokan-kehadiran" class="py-2 px-3 bg-slate-100 text-slate-600 rounded-xl font-bold">Reset</a>
            </div>
        </form>
    </div>

    <!-- Bulk Input Form -->
    <form method="POST" action="/kesiswaan/patokan-kehadiran" class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
        @csrf
        <input type="hidden" name="activity_date" value="{{ $activityDate }}" />
        <input type="hidden" name="eskul_id" value="{{ $eskulId }}" />
        <input type="hidden" name="apply_all_if_mismatch" value="1" />

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-black text-slate-900">Input Manual Patokan Awal — {{ \Carbon\Carbon::parse($activityDate)->locale('id')->translatedFormat('l, d F Y') }}</h3>
                <p class="text-[11px] text-slate-500">Pilih status awal untuk siswa yang ingin diberi patokan (baris dengan "Tidak Diisi" tidak berubah). Bisa langsung diabsen kembali oleh Instruktur di kelas eskul.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="setAllKesiswaanStatus('HADIR')" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-[11px] font-bold">Set Semua Halaman HADIR</button>
                <button type="submit" class="px-5 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-extrabold shadow-xs">Simpan Patokan Awal</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-3">NIS &amp; Siswa</th>
                        <th class="py-3 px-3">Rayon</th>
                        <th class="py-3 px-3">Cabang Eskul / Senbud Siswa</th>
                        <th class="py-3 px-3">Status Patokan Kesiswaan</th>
                        <th class="py-3 px-3">Status Aktual di Eskul</th>
                        <th class="py-3 px-3">Catatan Kesiswaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($studentList as $st)
                        @php
                            $base = $baselines[$st->id] ?? null;
                            $actuals = $actualAttendances[$st->id] ?? collect();
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-3 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $st->name }}</div>
                                <div class="text-[10px] font-mono text-slate-400">{{ $st->nis }}</div>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap text-slate-600">{{ $st->rayon->name ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    @forelse($st->eskuls as $es)
                                        <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-[10px] font-bold">{{ $es->name }}</span>
                                    @empty
                                        <span class="text-[10px] text-slate-400 italic">Belum terdaftar eskul</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <select name="entries[{{ $st->id }}][status]" class="kesiswaan-status-select px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold">
                                    <option value="">-- Tidak Diisi --</option>
                                    @foreach($statusOptions as $opt)
                                        <option value="{{ $opt }}" {{ ($base?->status ?? '') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-3 px-3">
                                @if($actuals->isEmpty())
                                    <span class="text-[11px] text-slate-400">Belum masuk sesi eskul</span>
                                @else
                                    <div class="space-y-1">
                                        @foreach($actuals as $act)
                                            <div class="text-[10px] font-bold inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-slate-700 mr-1">
                                                <span>{{ $act->schedule?->eskul?->name ?? 'Eskul' }}:</span>
                                                <span class="text-[#0077b6]">{{ $act->status }}</span>
                                                @if($act->is_overridden)
                                                    <span class="text-amber-700">(Diubah {{ $act->source }})</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                <input type="text" name="entries[{{ $st->id }}][notes]" value="{{ $base?->notes ?? '' }}" placeholder="Catatan opsional..." class="w-full min-w-[160px] px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-400">Tidak ada siswa yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($students, 'hasPages') && $students->hasPages())
            <div class="pt-4 border-t border-slate-100">{{ $students->links() }}</div>
        @endif
    </form>
</div>

<!-- IMPORT EXCEL MODAL -->
<div id="kesiswaan-import-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-black text-slate-900">Import Excel Patokan Awal Kehadiran</h3>
            <button type="button" onclick="document.getElementById('kesiswaan-import-modal').classList.add('hidden'); document.getElementById('kesiswaan-import-modal').classList.remove('flex');" class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="p-3 bg-sky-50 border border-sky-200 rounded-2xl text-[11px] text-sky-900 space-y-1">
            <div class="font-extrabold">Format Kolom Excel (.xlsx / .xls / .csv):</div>
            <div>Kolom wajib: <code>nis</code>, <code>status</code> (<code>HADIR</code>, <code>SAKIT</code>, <code>IZIN</code>, <code>ALPA</code>, <code>DISPEN</code>).</div>
            <div>Kolom opsional: <code>tanggal</code>, <code>eskul</code>, <code>keterangan</code>. Jika kolom <code>eskul</code> dikosongkan, sistem otomatis memetakan ke seluruh eskul/senbud siswa!</div>
        </div>
        <form method="POST" action="/kesiswaan/import" enctype="multipart/form-data" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700">Tanggal Default (jika kolom tanggal di Excel kosong)</label>
                <input type="date" name="activity_date" value="{{ $activityDate }}" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold" />
            </div>
            <div>
                <label class="font-bold text-slate-700">Target Cabang (Opsional)</label>
                <select name="eskul_id" class="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="">Otomatis Sesuai Cabang Terdaftar Siswa</option>
                    @foreach($eskuls as $es)
                        <option value="{{ $es->id }}">{{ $es->name }}</option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="apply_all_if_mismatch" value="1" />
            <div>
                <label class="font-bold text-slate-700">Pilih File Excel / CSV</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full mt-1 p-2 bg-slate-50 border border-slate-200 rounded-xl" />
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('kesiswaan-import-modal').classList.add('hidden'); document.getElementById('kesiswaan-import-modal').classList.remove('flex');" class="flex-1 py-2.5 bg-slate-100 rounded-xl font-bold text-slate-600">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-xs">Unggah &amp; Proses</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setAllKesiswaanStatus(status) {
        document.querySelectorAll('.kesiswaan-status-select').forEach(sel => {
            sel.value = status;
        });
    }
</script>
@endpush
