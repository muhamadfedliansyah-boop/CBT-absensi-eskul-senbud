import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function PSRayon({ students, rayons = [], search: initialSearch = '' }) {
    const studentList = students?.data || students || [];
    const [search, setSearch] = useState(initialSearch || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get('/ps/monitoring-rayon', { search }, { preserveState: true, replace: true });
    };

    return (
        <AuthenticatedLayout>
            <Head title="Monitoring Rayon Siswa - SIBAS" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="text-xl font-black text-slate-900">Monitoring Siswa Rayon Bimbingan</h2>
                        <p className="text-xs text-slate-500">
                            Pantau riwayat kehadiran eskul dan seni budaya bagi anak bimbingan rayon Anda.
                        </p>
                    </div>
                    <form onSubmit={handleSearch} className="relative">
                        <input
                            type="text"
                            placeholder="Cari NIS / Nama siswa rayon..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                        />
                        <i className="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    </form>
                </div>

                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr className="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th className="py-3 px-4 whitespace-nowrap">NIS</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Nama Siswa</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Rayon</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Cabang Eskul</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Total Record Absen</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 font-medium text-slate-700">
                                {studentList.map((st, idx) => (
                                    <tr key={idx} className="hover:bg-slate-50/80 transition-colors">
                                        <td className="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">{st.nis}</td>
                                        <td className="py-3.5 px-4 font-bold text-slate-800 min-w-[180px]">{st.name}</td>
                                        <td className="py-3.5 px-4 whitespace-nowrap">
                                            <span className="inline-block px-2.5 py-1 bg-slate-100 rounded-md font-bold text-[10px] text-slate-700 whitespace-nowrap">
                                                {st.rayon?.name || '-'}
                                            </span>
                                        </td>
                                        <td className="py-3.5 px-4">
                                            <div className="flex flex-wrap gap-1.5">
                                                {st.eskuls?.map((es, i) => (
                                                    <span key={i} className="px-2.5 py-0.5 bg-sky-50 text-sky-700 rounded-md text-[10px] font-bold whitespace-nowrap">
                                                        {es.name}
                                                    </span>
                                                ))}
                                            </div>
                                        </td>
                                        <td className="py-3.5 px-4 font-semibold text-slate-600 whitespace-nowrap">
                                            {st.attendances?.length || 0} Pertemuan Terdata
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>

                    {students?.links && students.links.length > 3 && (
                        <div className="flex items-center justify-end gap-1.5 pt-4 border-t border-slate-100 mt-4">
                            {students.links.map((link, idx) => (
                                <Link
                                    key={idx}
                                    href={link.url || '#'}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                    className={`px-3 py-1.5 rounded-xl text-xs font-bold transition-all ${
                                        link.active
                                            ? 'bg-sky-600 text-white'
                                            : link.url
                                            ? 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200'
                                            : 'text-slate-300 pointer-events-none'
                                    }`}
                                />
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
