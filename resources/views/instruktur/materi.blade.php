@extends('layouts.app')

@section('title', 'Materi & Dokumentasi - ' . ($schedule->eskul->name ?? 'Eskul'))

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="/instruktur/my-eskul" class="text-xs font-bold text-sky-600 hover:underline flex items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Eskul
        </a>
        <h2 class="text-xl font-black text-slate-900 mt-1">
            Unggah Materi &amp; Dokumentasi Pertemuan
        </h2>
        <p class="text-xs text-slate-500">
            {{ $schedule->eskul->name ?? '-' }} • Pertemuan Tanggal {{ $schedule->activity_date }}
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
        <form method="POST" action="/instruktur/jadwal/materi/{{ $schedule->id }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="font-bold text-slate-700">Lokasi / Ruangan Kegiatan</label>
                <input
                    type="text"
                    name="location"
                    value="{{ old('location', $schedule->location) }}"
                    placeholder="Contoh: Lapangan Utama, Lab Komputer 2, Aula..."
                    class="w-full mt-1.5 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                />
                @error('location') <p class="text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="font-bold text-slate-700">Ringkasan Materi / Topik Pembelajaran</label>
                <textarea
                    name="material_text"
                    rows="5"
                    placeholder="Tuliskan materi yang diajarkan pada pertemuan ini..."
                    class="w-full mt-1.5 p-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                >{{ old('material_text', $schedule->material_text) }}</textarea>
                @error('material_text') <p class="text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="font-bold text-slate-700">Foto Dokumentasi Kegiatan</label>
                <p class="text-[10px] text-slate-400">Format: JPG, PNG, WebP — Maks. 2MB</p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <button
                        type="button"
                        onclick="launchMateriCamera()"
                        class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-xs shrink-0"
                    >
                        <i class="bi bi-camera-fill"></i>
                        <span>Ambil via Kamera (Depan/Belakang)</span>
                    </button>
                    <span class="text-[10px] text-slate-400 font-semibold text-center sm:text-left">atau upload file</span>
                </div>

                <input
                    type="file"
                    id="materiPhotoInput"
                    name="photo"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    onchange="previewMateriFile(this)"
                    class="w-full p-2 bg-slate-50 border border-slate-200 rounded-2xl text-xs file:mr-3 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100"
                />
                @error('photo') <p class="text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div id="materiPreviewWrap" class="{{ $schedule->photo_url ? '' : 'hidden' }} pt-2">
                <div class="text-xs font-bold text-slate-600 mb-1.5">Pratinjau Foto Dokumentasi:</div>
                <img id="materiPreviewImg" src="{{ $schedule->photo_url ?? '' }}" alt="Dokumentasi Kegiatan" class="h-44 w-full object-cover rounded-2xl border border-slate-200" />
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="/instruktur/my-eskul" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50 transition-all">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs transition-all active:scale-95">
                    Simpan Materi &amp; Dokumentasi
                </button>
            </div>
        </form>
    </div>
</div>

@include('components.camera-modal')

<script>
    function previewMateriFile(input) {
        if (input.files && input.files[0]) {
            const url = URL.createObjectURL(input.files[0]);
            document.getElementById('materiPreviewImg').src = url;
            document.getElementById('materiPreviewWrap').classList.remove('hidden');
        }
    }

    function launchMateriCamera() {
        if (typeof window.openCameraModal === 'function') {
            window.openCameraModal(function(file, previewUrl) {
                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById('materiPhotoInput').files = dt.files;
                document.getElementById('materiPreviewImg').src = previewUrl;
                document.getElementById('materiPreviewWrap').classList.remove('hidden');
            });
        }
    }
</script>
@endsection
