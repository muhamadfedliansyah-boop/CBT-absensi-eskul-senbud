@extends('layouts.app')

@section('title', 'Library & Galeri Foto Saya')

@section('content')
@php
    $safeEskuls = collect($myEskuls ?? []);
    $safePhotos = collect($photosList ?? []);
    $safePending = collect($pendingPhotos ?? []);
@endphp

<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-linear-to-r from-purple-800 via-indigo-800 to-sky-800 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-indigo-950/10 relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/15 rounded-lg text-xs font-bold text-purple-200 backdrop-blur-md">
                <i class="bi bi-images"></i>
                <span>Dokumentasi Visual Kegiatan Eskul &amp; Seni Budaya</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">Library Foto Dokumentasi</h2>
            <p class="text-xs sm:text-sm text-purple-100/90 leading-relaxed font-medium">
                Foto bukti fisik kegiatan ekstrakurikuler untuk verifikasi kesiswaan &amp; kelengkapan SPJ.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0 relative z-10">
            <div class="bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl p-4 text-center min-w-28">
                <div class="text-2xl font-black">{{ $totalPhotos ?? 0 }}</div>
                <div class="text-[10px] font-bold text-purple-200 uppercase tracking-wider mt-0.5">Foto Terkirim</div>
            </div>
            <div class="bg-white/10 border border-white/20 backdrop-blur-md rounded-2xl p-4 text-center min-w-28">
                <div class="text-2xl font-black text-amber-300">{{ $totalPending ?? 0 }}</div>
                <div class="text-[10px] font-bold text-purple-200 uppercase tracking-wider mt-0.5">Belum Ada Foto</div>
            </div>
        </div>
    </div>

    <!-- Filters & Actions Bar -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <a href="/instruktur/galeri" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ empty($selectedEskulId) ? 'bg-[#0077b6] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Cabang ({{ $safeEskuls->count() }})
            </a>
            @foreach($safeEskuls as $eskul)
                <a href="/instruktur/galeri?eskul_id={{ $eskul->id }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ (string)($selectedEskulId ?? '') === (string)$eskul->id ? 'bg-[#0077b6] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $eskul->name }}
                </a>
            @endforeach
        </div>

        <div class="relative w-full sm:w-64">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" id="galeriSearchInput" oninput="filterGaleriPhotos()" placeholder="Cari materi / tanggal..." class="w-full pl-9 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20" />
        </div>
    </div>

    <!-- Pending Photos Alert -->
    @if($safePending->isNotEmpty())
        <div class="bg-amber-50/70 border border-amber-200 rounded-3xl p-5 shadow-xs">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center text-lg shrink-0 mt-0.5">
                    <i class="bi bi-camera"></i>
                </div>
                <div class="flex-1 space-y-2">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-bold text-amber-950 uppercase tracking-wider">
                            Perlu Tindakan: {{ $safePending->count() }} Sesi Belum Mengunggah Foto Dokumentasi
                        </h4>
                        <span class="text-[10px] font-bold text-amber-800 bg-amber-200/60 px-2 py-0.5 rounded">Segera Lengkapi</span>
                    </div>
                    <p class="text-xs text-amber-900 font-medium">
                        Unggah foto dokumentasi untuk sesi berikut agar rekapitulasi kehadiran dan pelaporan honorarium tidak tertunda.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 pt-1">
                        @foreach($safePending->take(6) as $sch)
                            <div class="p-3 bg-white/90 rounded-2xl border border-amber-200/80 flex items-center justify-between text-xs">
                                <div class="overflow-hidden pr-2">
                                    <div class="font-extrabold text-slate-800 truncate">{{ $sch->eskul->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $sch->activity_date }} • {{ $sch->room_number ?? 'Reguler' }}</div>
                                </div>
                                <a href="/instruktur/jadwal/materi/{{ $sch->id }}" class="px-2.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-[11px] font-bold transition-all shrink-0 flex items-center gap-1 shadow-xs">
                                    <i class="bi bi-upload"></i>
                                    <span>Upload</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Photos Grid -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-extrabold text-slate-900">Foto Dokumentasi Terunggah (<span id="photoVisibleCount">{{ $safePhotos->count() }}</span>)</h3>
            <span class="text-xs text-slate-400 font-medium">Klik foto untuk memperbesar</span>
        </div>

        @if($safePhotos->isEmpty())
            <div class="bg-white rounded-3xl p-12 border border-slate-200/80 shadow-xs text-center space-y-3">
                <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mx-auto text-3xl">
                    <i class="bi bi-images"></i>
                </div>
                <h4 class="text-base font-black text-slate-900">Belum Ada Foto Dokumentasi</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                    Anda belum mengunggah foto dokumentasi untuk sesi pertemuan eskul yang Anda ajar. Unggah foto melalui menu Presensi atau Edit Materi.
                </p>
            </div>
        @else
            <div id="galeriPhotosGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($safePhotos as $sch)
                    @php
                        $hadirCount = $sch->attendances ? $sch->attendances->where('status', 'HADIR')->count() : 0;
                        $totalAtt = $sch->attendances ? $sch->attendances->count() : 0;
                        $isActiveSession = auth()->user()?->hasRole(['admin']) || $sch->isActiveForInstructor();
                        $previewPayload = [
                            'id' => $sch->id,
                            'photo_url' => $sch->photo_url,
                            'eskul_name' => $sch->eskul->name ?? 'Dokumentasi Eskul',
                            'activity_date' => $sch->activity_date,
                            'location' => $sch->location ?? $sch->room_number ?? 'Kampus Utama',
                            'material_text' => $sch->material_text ?? '',
                            'can_edit' => $isActiveSession,
                        ];
                    @endphp
                    <div
                        class="galeri-photo-card bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-xs hover:shadow-lg transition-all group flex flex-col justify-between"
                        data-search="{{ strtolower(($sch->eskul->name ?? '') . ' ' . $sch->activity_date . ' ' . ($sch->location ?? '') . ' ' . ($sch->material_text ?? '')) }}"
                    >
                        <div class="relative aspect-4/3 bg-slate-100 overflow-hidden cursor-pointer" onclick='openPhotoPreview(@json($previewPayload))'>
                            <img src="{{ $sch->photo_url }}" alt="{{ $sch->eskul->name ?? 'Dokumentasi Eskul' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" />
                            <div class="absolute inset-0 bg-linear-to-t from-black/70 via-transparent to-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-between p-3.5 text-white">
                                <span class="text-[11px] font-bold flex items-center gap-1"><i class="bi bi-zoom-in"></i> Klik untuk Perbesar</span>
                                <span class="text-[10px] bg-white/20 backdrop-blur-md px-2 py-0.5 rounded">{{ $sch->activity_date }}</span>
                            </div>
                            <div class="absolute top-2.5 left-2.5">
                                <span class="px-2.5 py-1 bg-black/60 backdrop-blur-md text-white text-[10px] font-bold rounded-lg uppercase">{{ $sch->eskul->type ?? 'ESKUL' }}</span>
                            </div>
                        </div>

                        <div class="p-4 space-y-2.5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                                    <span>{{ $sch->activity_date }}</span>
                                    <span>{{ $sch->location ?? $sch->room_number ?? 'Reguler' }}</span>
                                </div>
                                <h4 class="font-extrabold text-sm text-slate-900 line-clamp-1 mt-0.5">{{ $sch->eskul->name ?? '-' }}</h4>
                                @if($sch->material_text)
                                    <p class="text-[11px] text-slate-500 line-clamp-2 mt-1">{{ $sch->material_text }}</p>
                                @else
                                    <p class="text-[11px] text-slate-400 italic mt-1">Materi belum dicantumkan</p>
                                @endif
                            </div>

                            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                                <div class="text-[11px] font-semibold text-slate-500">
                                    Kehadiran: <strong class="text-emerald-700 font-bold">{{ $hadirCount }}</strong>/{{ $totalAtt }} Siswa
                                </div>
                                <div class="flex items-center gap-1.5">
                                    @if($isActiveSession)
                                        <a href="/instruktur/jadwal/materi/{{ $sch->id }}" class="p-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs transition-colors" title="Ganti Foto / Materi">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="/instruktur/presensi/{{ $sch->id }}" class="px-2.5 py-1 bg-sky-50 text-sky-700 hover:bg-sky-100 border border-sky-200 rounded-lg text-[11px] font-bold transition-colors">
                                            Presensi
                                        </a>
                                    @else
                                        <a href="/riwayat-pertemuan/{{ $sch->id }}" class="px-2.5 py-1 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-[11px] font-bold transition-colors flex items-center gap-1" title="Lihat Riwayat Pertemuan">
                                            <i class="bi bi-eye"></i> Riwayat
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- PREVIEW MODAL -->
<div id="galeriPreviewModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4" onclick="closePhotoPreview()">
    <div class="bg-white rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl space-y-0 relative" onclick="event.stopPropagation()">
        <div class="p-4 sm:p-5 bg-slate-900 text-white flex items-center justify-between">
            <div>
                <h3 id="previewModalTitle" class="font-extrabold text-sm sm:text-base"></h3>
                <p id="previewModalLocation" class="text-xs text-slate-300 mt-0.5"></p>
            </div>
            <button type="button" onclick="closePhotoPreview()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-sm transition-colors">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="bg-slate-950 flex items-center justify-center max-h-[70vh] overflow-hidden">
            <img id="previewModalImg" src="" alt="Preview" class="max-h-[70vh] w-auto max-w-full object-contain" />
        </div>

        <div class="p-5 bg-white space-y-3">
            <div>
                <div class="text-[10px] font-bold uppercase text-slate-400">Ringkasan Materi &amp; Topik</div>
                <p id="previewModalMaterial" class="text-xs text-slate-700 font-medium mt-0.5 leading-relaxed"></p>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                <span class="text-slate-400 font-medium">Status: Terverifikasi di Sistem CBT SIBAS</span>
                <div class="flex items-center gap-2">
                    <a id="previewModalOpenRaw" href="#" target="_blank" rel="noreferrer" class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition-colors flex items-center gap-1.5">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Buka Ukuran Asli</span>
                    </a>
                    <a id="previewModalEditLink" href="#" class="px-3.5 py-1.5 bg-[#0077b6] hover:bg-[#005f93] text-white font-bold rounded-xl transition-colors flex items-center gap-1.5">
                        <i class="bi bi-pencil-square"></i>
                        <span>Edit / Ganti Foto</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function filterGaleriPhotos() {
        const q = document.getElementById('galeriSearchInput').value.toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('.galeri-photo-card').forEach(card => {
            const match = !q || card.dataset.search.includes(q);
            card.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        const counter = document.getElementById('photoVisibleCount');
        if (counter) counter.textContent = visible;
    }

    function openPhotoPreview(item) {
        document.getElementById('previewModalTitle').textContent = item.eskul_name + ' • Pertemuan ' + item.activity_date;
        document.getElementById('previewModalLocation').textContent = 'Lokasi: ' + item.location;
        document.getElementById('previewModalImg').src = item.photo_url;
        document.getElementById('previewModalMaterial').textContent = item.material_text || 'Tidak ada catatan materi pada pertemuan ini.';
        document.getElementById('previewModalOpenRaw').href = item.photo_url;
        const editLink = document.getElementById('previewModalEditLink');
        if (item.can_edit) {
            editLink.href = '/instruktur/jadwal/materi/' + item.id;
            editLink.innerHTML = '<i class="bi bi-pencil-square"></i><span>Edit / Ganti Foto</span>';
        } else {
            editLink.href = '/riwayat-pertemuan/' + item.id;
            editLink.innerHTML = '<i class="bi bi-calendar2-week"></i><span>Lihat Riwayat</span>';
        }
        document.getElementById('galeriPreviewModal').classList.remove('hidden');
    }

    function closePhotoPreview() {
        document.getElementById('galeriPreviewModal').classList.add('hidden');
    }
</script>
@endsection
