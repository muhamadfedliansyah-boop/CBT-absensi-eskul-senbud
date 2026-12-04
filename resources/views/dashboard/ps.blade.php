@extends('layouts.app')

@section('title', 'Dashboard Pembimbing Siswa - SIBAS')

@section('content')
@php
    $rayonName = $myRayons->count() > 0 ? $myRayons->pluck('name')->implode(', ') : 'Rayon Saya';
    $todayStr = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M');
    $rateCategory = $attendanceRate >= 90
        ? ['label' => 'Sangat Baik', 'color' => 'text-emerald-700']
        : ($attendanceRate >= 75 ? ['label' => 'Baik', 'color' => 'text-sky-700'] : ($attendanceRate > 0 ? ['label' => 'Perlu Perhatian', 'color' => 'text-amber-700'] : ['label' => 'Belum Ada Data', 'color' => 'text-slate-500']));
    $activeTrend = count($weeklyTrend) > 0 ? $weeklyTrend : collect(range(1,9))->map(fn($i) => ['week' => "M{$i}", 'rate' => 0, 'pending' => true])->all();
@endphp

<div class="space-y-6">
    <!-- 1. BREADCRUMBS & HEADER -->
    <div class="space-y-2">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
            <span>Kesiswaan</span><i class="bi bi-chevron-right text-[10px]"></i>
            <span>Pembimbing Siswa (PS)</span><i class="bi bi-chevron-right text-[10px]"></i>
            <span class="text-slate-800 font-bold">Dashboard Ringkasan</span>
        </div>

        <div class="flex flex-col gap-4 pt-1">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">Dashboard Pembimbing Siswa — {{ $rayonName }}</h1>
                    <span class="px-3 py-1 bg-sky-100/80 text-sky-800 text-[11px] font-extrabold rounded-full whitespace-nowrap shrink-0">{{ $rayonStats['semesterLabel'] ?? 'Semester Berjalan' }}</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 max-w-3xl mt-1 font-medium leading-relaxed">
                    Monitoring kehadiran <strong>{{ $totalStudents }}</strong> siswa binaan {{ $rayonName }} pada seluruh kegiatan eskul &amp; senbud.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="/ps/dispensasi" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold whitespace-nowrap transition-all shadow-md shadow-sky-900/15 active:scale-95">
                    <i class="bi bi-plus-lg font-black"></i><span>Ajukan Dispensasi Siswa</span>
                </a>
                <a href="/ps/export" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold whitespace-nowrap transition-all shadow-2xs active:scale-95">
                    <i class="bi bi-download"></i><span>Unduh Rekap (.xlsx)</span>
                </a>
                <button type="button" onclick="openBroadcastModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold whitespace-nowrap transition-all shadow-sm active:scale-95">
                    <i class="bi bi-whatsapp"></i><span>Broadcast Ortu</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. FOUR KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">TOTAL SISWA BINAAN</div>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-people-fill"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none">{{ $totalStudents }} <span class="text-xs font-bold text-slate-400 font-sans">Siswa Aktif</span></div>
                <div class="text-xs font-bold text-emerald-600 mt-2 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span>100% Terdaftar Eskul/Senbud</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">RATA-RATA KEHADIRAN RAYON</div>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none flex items-baseline gap-2">
                    <span>{{ $attendanceRate }}%</span>
                    @if(isset($rayonStats['recentWeekDelta']) && $rayonStats['recentWeekDelta'] !== null)
                        <span class="text-xs font-bold {{ $rayonStats['recentWeekDelta'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $rayonStats['recentWeekDelta'] >= 0 ? '+' . $rayonStats['recentWeekDelta'] : $rayonStats['recentWeekDelta'] }}% vs pekan lalu
                        </span>
                    @endif
                </div>
                <div class="text-xs font-semibold text-slate-400 mt-2">Kategori: <strong class="{{ $rateCategory['color'] }} font-bold">{{ $rateCategory['label'] }}</strong> • Target: ≥ 90%</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">SISWA NIR-ALPA (DISIPLIN PENUH)</div>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-shield-check"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 leading-none">{{ $zeroAlpaCount }} <span class="text-sm font-bold text-slate-400 font-sans">/ {{ $totalStudents }} Siswa</span></div>
                <div class="flex items-center justify-between text-xs font-semibold text-slate-500 mt-2">
                    <span>{{ $totalStudents > 0 ? round(($zeroAlpaCount / $totalStudents) * 100) : 0 }}% Disiplin Sempurna</span>
                    <span class="px-2 py-0.5 bg-sky-100 text-sky-800 rounded-md font-bold text-[10px]">Zero Alpa</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">PERLU TINDAK LANJUT</div>
                <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
            <div>
                <div class="text-3xl font-black text-rose-600 leading-none">{{ $actionNeededCount }} <span class="text-xs font-bold text-slate-400 font-sans">Kasus Alpa Terdata</span></div>
                <div class="flex items-center justify-between text-xs font-bold text-slate-500 mt-2">
                    <span>{{ $rayonStats['totalIzinSakitDispen'] ?? 0 }} Izin / Dispen Tercatat</span>
                    <a href="/ps/rayon" class="text-rose-600 hover:text-rose-800 underline">Buka Detail →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. TWO COLUMNS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><div class="w-2 h-5 bg-rose-500 rounded-full"></div><h3 class="text-sm font-black text-slate-900">Peringatan Cepat Kasus Alpa &amp; Butuh Bimbingan</h3></div>
                    <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-[10px] font-extrabold">{{ $actionNeededCount }} Kasus Terdata</span>
                </div>
                <p class="text-xs text-slate-400 font-medium -mt-2">Siswa rayon yang tercatat absen tanpa keterangan pada kegiatan ekstrakurikuler &amp; seni budaya</p>
                <div class="space-y-3.5 pt-1">
                    @forelse($alpaCases as $atd)
                        @php
                            $st = $atd->student;
                            $initials = collect(explode(' ', $st?->name ?? '??'))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                        @endphp
                        <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70 space-y-3 hover:bg-slate-50 transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#0077b6] text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">{{ $initials }}</div>
                                    <div>
                                        <div class="flex items-center gap-2"><span class="font-extrabold text-xs text-slate-900">{{ $st?->name ?? '—' }}</span><span class="text-[10px] font-semibold text-slate-400">• {{ $st?->rayon?->name ?? '—' }}</span></div>
                                        <div class="inline-flex items-center gap-1 text-[10px] font-extrabold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md mt-0.5">Alpa {{ $atd->schedule?->eskul?->name ?? '' }}</div>
                                    </div>
                                </div>
                                <span class="text-[10px] font-extrabold text-slate-400">{{ $atd->schedule?->activity_date ?? '' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <i class="bi bi-check-circle-fill text-emerald-500 text-2xl"></i>
                            <p class="text-xs font-bold text-slate-500 mt-2">Tidak ada kasus alpa saat ini. Semua siswa rayon hadir dengan keterangan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Tren Kehadiran Rayon -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Tren Kehadiran Rayon (9 Pekan Berjalan)</h3>
                        <p class="text-xs text-slate-400 font-medium">Monitoring stabilitas partisipasi ekstrakurikuler &amp; sangga pramuka</p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-bold">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#0077b6]"></span> % Hadir</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span> Izin/Sakit</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-rose-500"></span> Alpa</span>
                    </div>
                </div>
                <div class="bg-slate-50/60 rounded-2xl p-5 border border-slate-100">
                    <div class="grid grid-cols-9 gap-2 items-end h-44 pb-2 border-b border-slate-200">
                        @foreach($activeTrend as $item)
                            @php $isPending = !empty($item['pending']); $isActive = !empty($item['active']); $rate = $item['rate'] ?? 0; @endphp
                            <div class="flex flex-col items-center gap-1.5 h-full justify-end group" title="{{ !empty($item['date']) ? $item['date'].': '.$rate.'% hadir' : 'Belum terlaksana' }}">
                                @if(!$isPending)<span class="text-[10px] font-extrabold text-slate-700">{{ $rate }}%</span>@endif
                                <div class="w-full rounded-t-lg transition-all duration-300 {{ $isPending ? 'h-2 bg-slate-200/60 border border-dashed border-slate-300' : ($isActive ? 'bg-emerald-600' : 'bg-[#0077b6]') }}" style="height: {{ !$isPending ? max(($rate / 100) * 110, 8) . 'px' : '8px' }}"></div>
                                <span class="text-[10px] font-extrabold {{ $isActive ? 'text-emerald-700' : 'text-slate-500' }}">{{ $item['week'] }}{{ $isActive ? '*' : '' }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-center">
                        <div class="p-2.5 rounded-xl bg-white border border-slate-100"><div class="text-[10px] font-bold text-slate-400 uppercase">Sesi Terlaksana</div><div class="text-sm font-black text-slate-900 mt-0.5">{{ $rayonStats['recordedWeeks'] ?? 0 }} dari {{ $rayonStats['totalWeeks'] ?? 9 }} Pekan</div></div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-100"><div class="text-[10px] font-bold text-slate-400 uppercase">Kehadiran Kumulatif</div><div class="text-sm font-black text-emerald-600 mt-0.5">{{ $rayonStats['cumulativeHadir'] ?? 0 }} Siswa-Sesi</div></div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-100"><div class="text-[10px] font-bold text-slate-400 uppercase">Total Izin / Disp.</div><div class="text-sm font-black text-amber-600 mt-0.5">{{ $rayonStats['totalIzinSakitDispen'] ?? 0 }} Berkas Sah</div></div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-100"><div class="text-[10px] font-bold text-slate-400 uppercase">Total Alpa Rayon</div><div class="text-sm font-black text-rose-600 mt-0.5">{{ $rayonStats['totalAlpa'] ?? 0 }} Pelanggaran</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2"><i class="bi bi-calendar3-event-fill text-[#0077b6]"></i><h3 class="text-sm font-black text-slate-900">Jadwal Anak Rayon</h3></div>
                    <span class="px-3 py-1 bg-sky-100/70 text-sky-800 rounded-full text-[10px] font-extrabold">{{ $todayStr }}</span>
                </div>
                <div class="space-y-3">
                    @forelse($rayonSchedules as $sch)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1 hover:border-sky-300 transition-colors">
                            <div class="flex items-center justify-between text-xs font-black"><span class="text-[#0077b6]">{{ $sch->activity_date }}</span><span class="text-slate-500 font-bold">{{ $sch->eskul?->type ?? '' }}</span></div>
                            <div class="font-extrabold text-sm text-slate-900">{{ $sch->eskul?->name ?? '—' }}</div>
                            <div class="text-[11px] text-slate-400 font-medium flex items-center justify-between"><span>{{ $sch->location ?? 'Lokasi belum ditentukan' }}</span><span>{{ $sch->eskul?->instruktur?->name ?? 'Instruktur belum ditentukan' }}</span></div>
                        </div>
                    @empty
                        <div class="py-8 text-center"><i class="bi bi-calendar2-x text-slate-300 text-2xl"></i><p class="text-xs font-bold text-slate-400 mt-2">Belum ada jadwal kegiatan untuk siswa rayon ini.</p></div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex items-center gap-2"><i class="bi bi-exclamation-circle-fill text-rose-500 text-lg"></i><h3 class="text-sm font-black text-slate-900">Ringkasan Kasus Alpa</h3></div>
                <div class="space-y-3 pt-1">
                    <div class="flex items-center justify-between px-4 py-3 bg-rose-50 rounded-2xl border border-rose-200"><span class="text-xs font-bold text-rose-800">Total Kasus Alpa</span><span class="text-lg font-black text-rose-700">{{ $actionNeededCount }}</span></div>
                    <div class="flex items-center justify-between px-4 py-3 bg-emerald-50 rounded-2xl border border-emerald-200"><span class="text-xs font-bold text-emerald-800">Siswa Nir-Alpa</span><span class="text-lg font-black text-emerald-700">{{ $zeroAlpaCount }}</span></div>
                    <div class="flex items-center justify-between px-4 py-3 bg-sky-50 rounded-2xl border border-sky-200"><span class="text-xs font-bold text-sky-800">Total Siswa Rayon</span><span class="text-lg font-black text-sky-700">{{ $totalStudents }}</span></div>
                    <a href="/ps/dispensasi" class="block text-center text-xs font-bold text-sky-600 hover:text-sky-800 pt-2">Ajukan Dispensasi / Izin →</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL BROADCAST WHATSAPP -->
<div id="ps-broadcast-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg"><i class="bi bi-whatsapp"></i></div>
                <div><h3 class="text-base font-black text-slate-900">Kirim Pemberitahuan Orang Tua</h3><p class="text-[11px] text-slate-500">Rayon {{ $rayonName }}</p></div>
            </div>
            <button type="button" onclick="closeBroadcastModal()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="space-y-3 text-xs">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Pilih Siswa Binaan</label>
                <select id="wa-student-select" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:outline-none focus:border-[#0077b6]">
                    @forelse($studentsList as $st)
                        <option value="{{ $st['id'] }}">{{ $st['name'] }} ({{ $st['nis'] }}) — {{ $st['rayon'] }}</option>
                    @empty
                        <option value="">Belum ada data siswa di rayon ini</option>
                    @endforelse
                </select>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp Orang Tua / Wali</label>
                <input type="tel" id="wa-phone-input" placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:outline-none focus:border-[#0077b6]" />
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Isi Pesan Laporan</label>
                <textarea rows="5" id="wa-message-input" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-medium text-slate-700 focus:outline-none focus:border-[#0077b6]"></textarea>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-end gap-2 pt-2">
            <button type="button" id="wa-copy-btn" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all"><i class="bi bi-clipboard mr-1.5"></i><span>Salin Pesan</span></button>
            <a id="wa-open-link" href="https://wa.me/" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all inline-flex items-center gap-1.5 shadow-sm"><i class="bi bi-whatsapp"></i><span>Buka WhatsApp</span></a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const psStudents = @json($studentsList);
const psAlpaCases = @json($alpaCases);
const psRayonName = @json($rayonName);
const psAttendanceRate = @json($attendanceRate);

function buildWaMessage(stId) {
    const st = psStudents.find(s => String(s.id) === String(stId)) || psStudents[0];
    if (!st) return `Assalamu'alaikum Wr. Wb. Laporan kehadiran ekstrakurikuler siswa Rayon ${psRayonName}.`;
    const alpas = psAlpaCases.filter(a => String(a.student_id) === String(st.id));
    let msg = `Assalamu'alaikum Wr. Wb. Bapak/Ibu Orang Tua/Wali dari ${st.name} (NIS: ${st.nis}, ${st.rayon}).\n\nKami selaku Pembimbing Siswa (PS) ${psRayonName} menyampaikan laporan presensi ekstrakurikuler & seni budaya:\n`;
    if (alpas.length > 0) {
        msg += `- Tercatat ${alpas.length} kali tidak hadir tanpa keterangan (ALPA), terakhir pada ${alpas[0]?.schedule?.eskul?.name || 'kegiatan eskul'} (${alpas[0]?.schedule?.activity_date || '-'}).\n`;
    } else {
        msg += `- Kehadiran siswa terpantau baik (${psAttendanceRate}% rata-rata rayon).\n`;
    }
    return msg + `Mohon konfirmasi dan bimbingan dari Bapak/Ibu di rumah. Terima kasih.`;
}
function updateWaLink() {
    let digits = String(document.getElementById('wa-phone-input')?.value || '').replace(/\D/g, '');
    if (digits.startsWith('0')) digits = '62' + digits.slice(1);
    const msg = document.getElementById('wa-message-input')?.value || '';
    document.getElementById('wa-open-link').href = `https://wa.me/${digits}?text=${encodeURIComponent(msg)}`;
}
function openBroadcastModal() {
    const sel = document.getElementById('wa-student-select');
    document.getElementById('wa-message-input').value = buildWaMessage(sel?.value);
    updateWaLink();
    const m = document.getElementById('ps-broadcast-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeBroadcastModal() {
    const m = document.getElementById('ps-broadcast-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.getElementById('wa-student-select')?.addEventListener('change', (e) => {
    document.getElementById('wa-message-input').value = buildWaMessage(e.target.value);
    updateWaLink();
});
document.getElementById('wa-phone-input')?.addEventListener('input', updateWaLink);
document.getElementById('wa-message-input')?.addEventListener('input', updateWaLink);
document.getElementById('wa-copy-btn')?.addEventListener('click', async function () {
    try {
        await navigator.clipboard.writeText(document.getElementById('wa-message-input').value);
        this.querySelector('span').textContent = 'Tersalin!';
        setTimeout(() => { this.querySelector('span').textContent = 'Salin Pesan'; }, 2000);
    } catch (_) {}
});
</script>
@endpush
