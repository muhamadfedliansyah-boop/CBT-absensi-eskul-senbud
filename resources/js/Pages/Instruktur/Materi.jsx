import React, { useState } from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import CameraModal from '@/Components/CameraModal';

export default function Materi({ schedule }) {
    const { data, setData, post, processing, errors } = useForm({
        material_text: schedule.material_text || '',
        location: schedule.location || '',
        photo: null,
    });

    const [isCameraModalOpen, setIsCameraModalOpen] = useState(false);
    const [photoPreview, setPhotoPreview] = useState(schedule.photo_url || null);

    const handleFileChange = (e) => {
        const file = e.target.files[0];
        if (file) {
            setData('photo', file);
            setPhotoPreview(URL.createObjectURL(file));
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post(`/instruktur/jadwal/materi/${schedule.id}`, {
            forceFormData: true,
        });
    };

    return (
        <AuthenticatedLayout>
            <Head title={`Materi & Dokumentasi - ${schedule.eskul?.name}`} />

            <div className="max-w-2xl mx-auto space-y-6">
                <div>
                    <Link href="/instruktur/my-eskul" className="text-xs font-bold text-sky-600 hover:underline flex items-center gap-1">
                        <i className="bi bi-arrow-left"></i> Kembali ke Daftar Eskul
                    </Link>
                    <h2 className="text-xl font-black text-slate-900 mt-1">
                        Unggah Materi & Dokumentasi Pertemuan
                    </h2>
                    <p className="text-xs text-slate-500">
                        {schedule.eskul?.name} • Pertemuan Tanggal {schedule.activity_date}
                    </p>
                </div>

                <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
                    <form onSubmit={handleSubmit} className="space-y-4 text-xs">
                        <div>
                            <label className="font-bold text-slate-700">Lokasi / Ruangan Kegiatan</label>
                            <input
                                type="text"
                                value={data.location}
                                onChange={(e) => setData('location', e.target.value)}
                                placeholder="Contoh: Lapangan Utama, Lab Komputer 2, Aula..."
                                className="w-full mt-1.5 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                            />
                            {errors.location && <p className="text-rose-500 mt-1">{errors.location}</p>}
                        </div>

                        <div>
                            <label className="font-bold text-slate-700">Ringkasan Materi / Topik Pembelajaran</label>
                            <textarea
                                rows={5}
                                value={data.material_text}
                                onChange={(e) => setData('material_text', e.target.value)}
                                placeholder="Tuliskan materi yang diajarkan pada pertemuan ini..."
                                className="w-full mt-1.5 p-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                            ></textarea>
                            {errors.material_text && <p className="text-rose-500 mt-1">{errors.material_text}</p>}
                        </div>

                        <div className="space-y-2">
                            <label className="font-bold text-slate-700">Foto Dokumentasi Kegiatan</label>
                            <p className="text-[10px] text-slate-400">Format: JPG, PNG, WebP — Maks. 2MB</p>
                            
                            <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                <button
                                    type="button"
                                    onClick={() => setIsCameraModalOpen(true)}
                                    className="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-xs shrink-0"
                                >
                                    <i className="bi bi-camera-fill"></i>
                                    <span>Ambil via Kamera (Depan/Belakang)</span>
                                </button>
                                <span className="text-[10px] text-slate-400 font-semibold text-center sm:text-left">atau upload file</span>
                            </div>

                            <input
                                type="file"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                onChange={handleFileChange}
                                className="w-full p-2 bg-slate-50 border border-slate-200 rounded-2xl text-xs file:mr-3 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100"
                            />
                            {errors.photo && <p className="text-rose-500 mt-1">{errors.photo}</p>}
                        </div>

                        {photoPreview && (
                            <div className="pt-2">
                                <div className="text-xs font-bold text-slate-600 mb-1.5">Pratinjau Foto Dokumentasi:</div>
                                <img
                                    src={photoPreview}
                                    alt="Dokumentasi Kegiatan"
                                    className="h-44 w-full object-cover rounded-2xl border border-slate-200"
                                />
                            </div>
                        )}

                        <div className="pt-4 flex justify-end gap-3">
                            <Link
                                href="/instruktur/my-eskul"
                                className="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50 transition-all"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                disabled={processing}
                                className="px-6 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs transition-all disabled:opacity-50 active:scale-95"
                            >
                                {processing ? 'Menyimpan...' : 'Simpan Materi & Dokumentasi'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <CameraModal
                isOpen={isCameraModalOpen}
                onClose={() => setIsCameraModalOpen(false)}
                onCapture={(file, previewUrl) => {
                    setData('photo', file);
                    setPhotoPreview(previewUrl);
                }}
            />
        </AuthenticatedLayout>
    );
}
