import React, { useState, useRef } from 'react';
import { Head, useForm, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function InstructorsIndex({ instructors = [] }) {
    const [isCreateModalOpen, setIsCreateModalOpen] = useState(false);
    const [editingInstructor, setEditingInstructor] = useState(null);
    const importFileRef = useRef(null);

    const createForm = useForm({
        name: '',
        email: '',
        password: '',
    });

    const editForm = useForm({
        name: '',
        email: '',
        password: '',
    });

    const handleCreate = (e) => {
        e.preventDefault();
        createForm.post('/admin/instructors', {
            onSuccess: () => {
                setIsCreateModalOpen(false);
                createForm.reset();
            },
        });
    };

    const handleEditOpen = (inst) => {
        setEditingInstructor(inst);
        editForm.setData({
            name: inst.name,
            email: inst.email,
            password: '',
        });
    };

    const handleUpdate = (e) => {
        e.preventDefault();
        editForm.put(`/admin/instructors/${editingInstructor.id}`, {
            onSuccess: () => {
                setEditingInstructor(null);
                editForm.reset();
            },
        });
    };

    const handleDelete = (id, name) => {
        if (confirm(`Hapus akun instruktur "${name}"?`)) {
            router.delete(`/admin/instructors/${id}`);
        }
    };

    const handleImportExcel = (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('file', file);

        router.post('/admin/import/users', formData, {
            forceFormData: true,
            onFinish: () => {
                if (importFileRef.current) importFileRef.current.value = '';
            },
        });
    };

    return (
        <AuthenticatedLayout>
            <Head title="Seluruh Data Instruktur - SIBAS" />

            <div className="space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="text-xl font-black text-slate-900">Seluruh Data Instruktur & Pembina</h2>
                        <p className="text-xs text-slate-500">Kelola akun staf instruktur pengampu kegiatan ekstrakurikuler & seni budaya.</p>
                    </div>
                    <div className="flex items-center gap-2">
                        {/* Hidden File Input for Import */}
                        <input
                            type="file"
                            ref={importFileRef}
                            onChange={handleImportExcel}
                            accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv"
                            className="hidden"
                        />
                        <button
                            type="button"
                            onClick={() => importFileRef.current?.click()}
                            className="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs shrink-0"
                            title="Import data instruktur dari Excel / Spreadsheet (.xlsx, .xls, .csv)"
                        >
                            <i className="bi bi-file-earmark-spreadsheet"></i>
                            <span>Import Excel / Spreadsheet</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => setIsCreateModalOpen(true)}
                            className="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs shrink-0"
                        >
                            <i className="bi bi-person-plus-fill"></i>
                            <span>Tambah Akun Instruktur</span>
                        </button>
                    </div>
                </div>

                {/* Table */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr className="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th className="pb-3">Nama Instruktur</th>
                                    <th className="pb-3">Email Akun</th>
                                    <th className="pb-3">Role Status</th>
                                    <th className="pb-3">Eskul Yang Diampu</th>
                                    <th className="pb-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 font-medium text-slate-700">
                                {instructors.map((inst, idx) => (
                                    <tr key={idx} className="hover:bg-slate-50/80 transition-colors">
                                        <td className="py-3 font-bold text-slate-900 flex items-center gap-2.5">
                                            <div className="w-8 h-8 rounded-full bg-sky-100 text-[#0077b6] flex items-center justify-center font-bold text-xs shrink-0">
                                                {inst.name.charAt(0)}
                                            </div>
                                            <span>{inst.name}</span>
                                        </td>
                                        <td className="py-3 font-semibold text-slate-600">{inst.email}</td>
                                        <td className="py-3">
                                            <span className="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-full text-[10px] font-extrabold">
                                                {inst.role?.name || 'Instruktur'}
                                            </span>
                                        </td>
                                        <td className="py-3">
                                            {inst.eskuls && inst.eskuls.length > 0 ? (
                                                <div className="flex flex-wrap gap-1">
                                                    {inst.eskuls.map((e) => (
                                                        <span key={e.id} className="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-bold">
                                                            {e.name}
                                                        </span>
                                                    ))}
                                                </div>
                                            ) : (
                                                <span className="text-amber-600 font-bold text-[11px]">Belum Mengampu Eskul</span>
                                            )}
                                        </td>
                                        <td className="py-3 text-right space-x-1.5">
                                            <button
                                                onClick={() => handleEditOpen(inst)}
                                                className="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50"
                                                title="Edit akun instruktur"
                                            >
                                                <i className="bi bi-pencil-square"></i>
                                            </button>
                                            <button
                                                onClick={() => handleDelete(inst.id, inst.name)}
                                                className="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50"
                                                title="Hapus akun instruktur"
                                            >
                                                <i className="bi bi-trash3-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                                {instructors.length === 0 && (
                                    <tr>
                                        <td colSpan={5} className="py-8 text-center text-slate-400 font-semibold">
                                            Belum ada data instruktur. Klik button di atas untuk membuat akun Instruktur baru.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {/* CREATE MODAL */}
            {isCreateModalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
                        <div className="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <h3 className="text-base font-black text-slate-900">Tambah Akun Instruktur Baru</h3>
                                <p className="text-[11px] text-slate-400">Membuat akun staf pengguna role Instruktur.</p>
                            </div>
                            <button
                                onClick={() => setIsCreateModalOpen(false)}
                                className="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <form onSubmit={handleCreate} className="space-y-3.5 text-xs">
                            <div>
                                <label className="font-bold text-slate-700">Nama Lengkap Instruktur</label>
                                <input
                                    type="text"
                                    required
                                    value={createForm.data.name}
                                    onChange={(e) => createForm.setData('name', e.target.value)}
                                    placeholder="Contoh: Pak Budi Santoso, S.Pd."
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                                {createForm.errors.name && <p className="text-rose-600 mt-1 font-semibold">{createForm.errors.name}</p>}
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Alamat Email (Login)</label>
                                <input
                                    type="email"
                                    required
                                    value={createForm.data.email}
                                    onChange={(e) => createForm.setData('email', e.target.value)}
                                    placeholder="instruktur@sekolah.sch.id"
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                                {createForm.errors.email && <p className="text-rose-600 mt-1 font-semibold">{createForm.errors.email}</p>}
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Kata Sandi (Password)</label>
                                <input
                                    type="password"
                                    required
                                    minLength={6}
                                    value={createForm.data.password}
                                    onChange={(e) => createForm.setData('password', e.target.value)}
                                    placeholder="Minimal 6 karakter..."
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                                {createForm.errors.password && <p className="text-rose-600 mt-1 font-semibold">{createForm.errors.password}</p>}
                            </div>
                            <div className="flex gap-2 pt-3">
                                <button
                                    type="button"
                                    onClick={() => setIsCreateModalOpen(false)}
                                    className="flex-1 py-2.5 bg-slate-100 rounded-xl font-bold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={createForm.processing}
                                    className="flex-1 py-2.5 bg-[#0077b6] text-white rounded-xl font-bold shadow-xs"
                                >
                                    {createForm.processing ? 'Menyimpan...' : 'Buat Akun Instruktur'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT MODAL */}
            {editingInstructor && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl">
                        <div className="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <h3 className="text-base font-black text-slate-900">Edit Akun Instruktur</h3>
                                <p className="text-[11px] text-slate-400">Ubah informasi atau reset password instruktur.</p>
                            </div>
                            <button
                                onClick={() => setEditingInstructor(null)}
                                className="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <form onSubmit={handleUpdate} className="space-y-3.5 text-xs">
                            <div>
                                <label className="font-bold text-slate-700">Nama Lengkap Instruktur</label>
                                <input
                                    type="text"
                                    required
                                    value={editForm.data.name}
                                    onChange={(e) => editForm.setData('name', e.target.value)}
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Alamat Email</label>
                                <input
                                    type="email"
                                    required
                                    value={editForm.data.email}
                                    onChange={(e) => editForm.setData('email', e.target.value)}
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                            </div>
                            <div>
                                <label className="font-bold text-slate-700">Password Baru (Kosongkan jika tidak diubah)</label>
                                <input
                                    type="password"
                                    value={editForm.data.password}
                                    onChange={(e) => editForm.setData('password', e.target.value)}
                                    placeholder="Masukkan password baru jika ingin reset..."
                                    className="w-full mt-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl"
                                />
                            </div>
                            <div className="flex gap-2 pt-3">
                                <button
                                    type="button"
                                    onClick={() => setEditingInstructor(null)}
                                    className="flex-1 py-2.5 bg-slate-100 rounded-xl font-bold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={editForm.processing}
                                    className="flex-1 py-2.5 bg-[#0077b6] text-white rounded-xl font-bold shadow-xs"
                                >
                                    {editForm.processing ? 'Menyimpan...' : 'Perbarui Akun'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
