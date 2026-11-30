import React, { useState } from 'react';
import { Head, useForm, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function RayonsIndex({ rayons = [], psUsers = [] }) {
    const [isCreateModalOpen, setIsCreateModalOpen] = useState(false);
    const [isCreatePsModalOpen, setIsCreatePsModalOpen] = useState(false);
    const [editingRayon, setEditingRayon] = useState(null);

    const createForm = useForm({
        name: '',
        ps_id: psUsers[0]?.id || '',
    });

    const createPsForm = useForm({
        name: '',
        email: '',
        password: '',
    });

    const editForm = useForm({
        name: '',
        ps_id: '',
    });

    const handleCreatePs = (e) => {
        e.preventDefault();
        createPsForm.post('/admin/rayons/create-ps', {
            onSuccess: () => {
                setIsCreatePsModalOpen(false);
                createPsForm.reset();
            },
        });
    };

    const handleCreate = (e) => {
        e.preventDefault();
        createForm.post('/admin/rayons', {
            onSuccess: () => {
                setIsCreateModalOpen(false);
                createForm.reset();
            },
        });
    };

    const handleEditOpen = (r) => {
        setEditingRayon(r);
        editForm.setData({
            name: r.name,
            ps_id: r.ps_id || '',
        });
    };

    const handleUpdate = (e) => {
        e.preventDefault();
        editForm.put(`/admin/rayons/${editingRayon.id}`, {
            onSuccess: () => {
                setEditingRayon(null);
            },
        });
    };

    const handleDelete = (id, name) => {
        if (confirm(`Hapus rayon "${name}"?`)) {
            router.delete(`/admin/rayons/${id}`);
        }
    };

    return (
        <AuthenticatedLayout>
            <Head title="Master Rayon - SIBAS" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="text-xl font-black text-slate-900">Master Rayon & Pembimbing Siswa</h2>
                        <p className="text-xs text-slate-500">Kelola kelompok rayon dan penetapan Guru Pembimbing Siswa (PS).</p>
                    </div>
                    <div className="flex items-center gap-2">
                        <button
                            onClick={() => setIsCreatePsModalOpen(true)}
                            className="px-4 py-2.5 bg-white hover:bg-sky-50 text-[#0077b6] border border-sky-200 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-2xs shrink-0 active:scale-95"
                        >
                            <i className="bi bi-person-plus-fill"></i>
                            <span>Tambah Akun PS Baru</span>
                        </button>
                        <button
                            onClick={() => setIsCreateModalOpen(true)}
                            className="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs shrink-0 active:scale-95"
                        >
                            <i className="bi bi-geo-alt-fill"></i>
                            <span>Tambah Rayon</span>
                        </button>
                    </div>
                </div>

                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr className="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th className="py-3 px-4 whitespace-nowrap">Nama Rayon</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Guru Pembimbing Siswa (PS)</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Total Anggota Siswa</th>
                                    <th className="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 font-medium text-slate-700">
                                {rayons.map((r, idx) => {
                                    const psUser = r.pembimbing_siswa || r.pembimbing;
                                    return (
                                        <tr key={r.id || idx} className="hover:bg-slate-50/80 transition-colors">
                                            <td className="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">{r.name}</td>
                                            <td className="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                                                {psUser?.name ? (
                                                    <span className="inline-flex items-center gap-1.5 px-2.5 py-1 bg-sky-50 text-sky-800 border border-sky-200 rounded-lg text-[11px] font-bold">
                                                        <i className="bi bi-person-check-fill text-sky-600"></i>
                                                        {psUser.name}
                                                    </span>
                                                ) : (
                                                    <span className="text-amber-600 font-bold">Belum Ditugaskan</span>
                                                )}
                                            </td>
                                            <td className="py-3.5 px-4 whitespace-nowrap">{r.students?.length || 0} Siswa</td>
                                            <td className="py-3.5 px-4 text-right whitespace-nowrap">
                                                <div className="inline-flex items-center justify-end gap-1">
                                                    <button
                                                        onClick={() => handleEditOpen(r)}
                                                        className="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50"
                                                    >
                                                        <i className="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button
                                                        onClick={() => handleDelete(r.id, r.name)}
                                                        className="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50"
                                                    >
                                                        <i className="bi bi-trash3-fill"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    );
                                })}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {/* CREATE MODAL */}
            {isCreateModalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
                        <h3 className="text-base font-black text-slate-900">Tambah Rayon Baru</h3>
                        <form onSubmit={handleCreate} className="space-y-3 text-xs">
                            <div>
                                <label className="font-bold text-slate-700">Nama Rayon</label>
                                <input
                                    type="text"
                                    required
                                    value={createForm.data.name}
                                    onChange={(e) => createForm.setData('name', e.target.value)}
                                    placeholder="contoh: Ciawi 1, Wikrama 3"
                                    className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Guru Pembimbing Siswa (PS)</label>
                                <select
                                    value={createForm.data.ps_id}
                                    onChange={(e) => createForm.setData('ps_id', e.target.value)}
                                    className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold"
                                >
                                    {psUsers.map((ps) => (
                                        <option key={ps.id} value={ps.id}>
                                            {ps.name} ({ps.email})
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="flex gap-2 pt-3">
                                <button
                                    type="button"
                                    onClick={() => setIsCreateModalOpen(false)}
                                    className="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={createForm.processing}
                                    className="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs transition-all"
                                >
                                    Simpan Rayon
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT MODAL */}
            {editingRayon && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
                        <h3 className="text-base font-black text-slate-900">Edit Rayon</h3>
                        <form onSubmit={handleUpdate} className="space-y-3 text-xs">
                            <div>
                                <label className="font-bold text-slate-700">Nama Rayon</label>
                                <input
                                    type="text"
                                    required
                                    value={editForm.data.name}
                                    onChange={(e) => editForm.setData('name', e.target.value)}
                                    className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Guru Pembimbing Siswa (PS)</label>
                                <select
                                    value={editForm.data.ps_id}
                                    onChange={(e) => editForm.setData('ps_id', e.target.value)}
                                    className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold"
                                >
                                    {psUsers.map((ps) => (
                                        <option key={ps.id} value={ps.id}>
                                            {ps.name} ({ps.email})
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="flex gap-2 pt-3">
                                <button
                                    type="button"
                                    onClick={() => setEditingRayon(null)}
                                    className="flex-1 py-2 bg-slate-100 rounded-xl font-bold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={editForm.processing}
                                    className="flex-1 py-2 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs transition-all"
                                >
                                    Perbarui
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* CREATE PS USER MODAL */}
            {isCreatePsModalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
                        <div className="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <h3 className="text-base font-black text-slate-900">Buat Akun PS Baru</h3>
                                <p className="text-[11px] text-slate-400">Membuat akun Guru Pembimbing Siswa (PS).</p>
                            </div>
                            <button
                                onClick={() => setIsCreatePsModalOpen(false)}
                                className="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <form onSubmit={handleCreatePs} className="space-y-3.5 text-xs">
                            <div>
                                <label className="font-bold text-slate-700">Nama Lengkap Guru PS</label>
                                <input
                                    type="text"
                                    required
                                    value={createPsForm.data.name}
                                    onChange={(e) => createPsForm.setData('name', e.target.value)}
                                    placeholder="Contoh: Ibu Ani Rahmawati, S.Pd."
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                                {createPsForm.errors.name && <p className="text-rose-600 mt-1 font-semibold">{createPsForm.errors.name}</p>}
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Email Akun (Login)</label>
                                <input
                                    type="email"
                                    required
                                    value={createPsForm.data.email}
                                    onChange={(e) => createPsForm.setData('email', e.target.value)}
                                    placeholder="ps.ani@sekolah.sch.id"
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                                {createPsForm.errors.email && <p className="text-rose-600 mt-1 font-semibold">{createPsForm.errors.email}</p>}
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Kata Sandi (Password)</label>
                                <input
                                    type="password"
                                    required
                                    minLength={6}
                                    value={createPsForm.data.password}
                                    onChange={(e) => createPsForm.setData('password', e.target.value)}
                                    placeholder="Minimal 6 karakter..."
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                                {createPsForm.errors.password && <p className="text-rose-600 mt-1 font-semibold">{createPsForm.errors.password}</p>}
                            </div>
                            <div className="flex gap-2 pt-3">
                                <button
                                    type="button"
                                    onClick={() => setIsCreatePsModalOpen(false)}
                                    className="flex-1 py-2.5 bg-slate-100 rounded-xl font-bold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={createPsForm.processing}
                                    className="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs transition-all"
                                >
                                    {createPsForm.processing ? 'Menyimpan...' : 'Buat Akun PS'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
