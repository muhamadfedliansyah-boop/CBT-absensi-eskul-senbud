import React, { useState, useRef } from 'react';
import { Head, useForm, router, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function StudentsIndex({
    students,
    rayons = [],
    eskulOptions = [],
    senbudOptions = [],
    produktifOptions = [],
    clashCount = 0,
    gformSpreadsheetUrl = '',
    search: initialSearch = '',
}) {
    const studentList = students?.data || students || [];
    const safeRayons = Array.isArray(rayons) ? rayons : (rayons?.data || Object.values(rayons || {}));
    const [isCreateModalOpen, setIsCreateModalOpen] = useState(false);
    const [editingStudent, setEditingStudent] = useState(null);
    const [isGSheetModalOpen, setIsGSheetModalOpen] = useState(false);
    const [gsheetTab, setGsheetTab] = useState('sync'); // 'sync' | 'script'
    const [search, setSearch] = useState(initialSearch || '');
    const importFileRef = useRef(null);

    // Google Sheet sync form
    const gsheetForm = useForm({
        sheet_url: gformSpreadsheetUrl || '',
    });

    const handleImportExcel = (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const formData = new FormData();
        formData.append('file', file);
        router.post('/admin/import/students', formData, {
            forceFormData: true,
            onFinish: () => {
                if (importFileRef.current) importFileRef.current.value = '';
            },
        });
    };

    const handleSyncGoogleSheet = (e) => {
        e.preventDefault();
        gsheetForm.post('/admin/sync/google-sheet', {
            onSuccess: () => {
                setIsGSheetModalOpen(false);
            },
        });
    };

    const createForm = useForm({
        nis: '',
        name: '',
        rayon_id: safeRayons[0]?.id || '',
        selected_eskul: '',
        selected_senbud: '',
        selected_produktif: '',
    });

    const editForm = useForm({
        nis: '',
        name: '',
        rayon_id: '',
        selected_eskul: '',
        selected_senbud: '',
        selected_produktif: '',
    });

    const [formValidationError, setFormValidationError] = useState('');

    const handleCreate = (e) => {
        e.preventDefault();
        setFormValidationError('');

        createForm.post('/admin/students', {
            preserveScroll: true,
            onSuccess: () => {
                setIsCreateModalOpen(false);
                createForm.reset();
            },
            onError: (err) => {
                const firstErr = Object.values(err)[0];
                if (firstErr) setFormValidationError(firstErr);
            },
        });
    };

    const handleEditOpen = (student) => {
        setEditingStudent(student);
        setFormValidationError('');

        editForm.setData({
            nis: student.nis || '',
            name: student.name || '',
            rayon_id: student.rayon_id || safeRayons[0]?.id || '',
            selected_eskul: student.primary_eskul_id || '',
            selected_senbud: student.primary_senbud_id || '',
            selected_produktif: student.primary_produktif_id || '',
        });
    };

    const handleUpdate = (e) => {
        e.preventDefault();
        setFormValidationError('');

        editForm.put(`/admin/students/${editingStudent.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setEditingStudent(null);
            },
            onError: (err) => {
                const firstErr = Object.values(err)[0];
                if (firstErr) setFormValidationError(firstErr);
            },
        });
    };

    const handleDelete = (id, name) => {
        if (confirm(`Hapus data siswa "${name}"? Seluruh rekaman presensi siswa ini akan ikut terhapus.`)) {
            router.delete(`/admin/students/${id}`);
        }
    };

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        router.get('/admin/students', { search }, { preserveState: true });
    };

    const sampleScript = `// Pasang di Google Spreadsheet: Extensions > Apps Script
function onFormSubmit(e) {
  var url = "${typeof window !== 'undefined' ? window.location.origin : 'http://your-domain.com'}/api/gform/webhook";
  var payload = JSON.stringify({
    nis: e.namedValues['NIS'] ? e.namedValues['NIS'][0] : '',
    name: e.namedValues['Nama Lengkap'] ? e.namedValues['Nama Lengkap'][0] : '',
    rayon: e.namedValues['Rayon'] ? e.namedValues['Rayon'][0] : '',
    eskul: e.namedValues['Pilihan Ekstrakurikuler'] ? e.namedValues['Pilihan Ekstrakurikuler'][0] : '',
    senbud: e.namedValues['Pilihan Seni Budaya'] ? e.namedValues['Pilihan Seni Budaya'][0] : ''
  });
  UrlFetchApp.fetch(url, {
    method: "post",
    contentType: "application/json",
    payload: payload
  });
}`;

    const [copiedScript, setCopiedScript] = useState(false);
    const copyToClipboard = () => {
        navigator.clipboard.writeText(sampleScript);
        setCopiedScript(true);
        setTimeout(() => setCopiedScript(false), 2000);
    };

    return (
        <AuthenticatedLayout>
            <Head title="Master Data Siswa - SIBAS" />

            <div className="space-y-6">
                {/* Header & Actions */}
                <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <h2 className="text-xl font-black text-slate-900 flex items-center gap-2">
                            <span>Master Data Peserta Didik</span>
                            <span className="px-2.5 py-0.5 bg-sky-100 text-sky-800 text-[10px] font-extrabold rounded-full">
                                Wajib 1 Eskul + 1 Senbud
                            </span>
                        </h2>
                        <p className="text-xs text-slate-500">
                            Kelola NIS, rayon, serta penugasan cabang ekstrakurikuler, seni budaya, dan produktif.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        {/* Search Bar */}
                        <form onSubmit={handleSearchSubmit} className="relative">
                            <input
                                type="text"
                                placeholder="Cari NIS / Nama..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                className="pl-8 pr-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                            />
                            <i className="bi bi-search absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        </form>

                        {/* Export Excel Button */}
                        <a
                            href="/admin/export/students"
                            className="px-3.5 py-2.5 bg-white hover:bg-emerald-50 text-emerald-700 border border-emerald-300 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs shrink-0 active:scale-95"
                            title="Unduh seluruh data siswa dalam format Excel (.xlsx)"
                        >
                            <i className="bi bi-file-earmark-arrow-down-fill text-emerald-600"></i>
                            <span>Export Excel</span>
                        </a>

                        {/* Import Excel Button */}
                        <input
                            type="file"
                            ref={importFileRef}
                            onChange={handleImportExcel}
                            accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv"
                            className="hidden"
                        />
                        <button
                            onClick={() => importFileRef.current?.click()}
                            className="px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-xs shrink-0 active:scale-95"
                            title="Import data siswa dari file Excel / Spreadsheet (.xlsx, .xls, .csv)"
                        >
                            <i className="bi bi-file-earmark-spreadsheet"></i>
                            <span>Import Excel / Spreadsheet</span>
                        </button>

                        {/* Google Spreadsheet Sync Button */}
                        <button
                            onClick={() => setIsGSheetModalOpen(true)}
                            className="px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs shrink-0 active:scale-95"
                            title="Tarik & Sinkronkan data langsung dari Google Spreadsheet hasil Google Form"
                        >
                            <i className="bi bi-google text-emerald-600"></i>
                            <span>Sinkron Spreadsheet (GForm)</span>
                        </button>

                        {/* Add Student Button */}
                        <button
                            onClick={() => {
                                setIsCreateModalOpen(true);
                                setFormValidationError('');
                                createForm.reset({
                                    nis: '',
                                    name: '',
                                    rayon_id: safeRayons[0]?.id || '',
                                    selected_eskul: '',
                                    selected_senbud: '',
                                    selected_produktif: '',
                                });
                            }}
                            className="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-xs shrink-0 active:scale-95"
                        >
                            <i className="bi bi-person-plus-fill"></i>
                            <span>Tambah Siswa</span>
                        </button>
                    </div>
                </div>

                {/* Clash Warning Banner */}
                {clashCount > 0 && (
                    <div className="p-4 bg-amber-500/10 border border-amber-500/30 rounded-2xl flex items-center justify-between gap-4 text-amber-900 animate-in fade-in">
                        <div className="flex items-center gap-3">
                            <div className="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-lg shrink-0 shadow-sm">
                                <i className="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div>
                                <h4 className="font-extrabold text-sm text-amber-950">
                                    Deteksi Jadwal Bentrok: {clashCount} Siswa Terdaftar di Tanggal Bersamaan
                                </h4>
                                <p className="text-xs text-amber-800">
                                    Beberapa siswa mengikuti lebih dari satu kegiatan ekstrakurikuler/senbud yang memiliki jadwal pada tanggal yang sama.
                                </p>
                            </div>
                        </div>
                        <Link
                            href="/admin/clash-detection"
                            className="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shrink-0 flex items-center gap-2 shadow-xs"
                        >
                            <span>Lihat Rincian Bentrok</span>
                            <i className="bi bi-arrow-right"></i>
                        </Link>
                    </div>
                )}

                {/* Table */}
                <div className="bg-white rounded-3xl p-4 sm:p-6 border border-slate-200/80 shadow-xs">
                    <div className="overflow-x-auto -mx-4 sm:mx-0">
                        <table className="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr className="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th className="py-3 px-4 whitespace-nowrap">NIS</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Nama Siswa</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Rayon</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Ekstrakurikuler</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Seni Budaya</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Eskul Produktif</th>
                                    <th className="py-3 px-4 whitespace-nowrap">Status</th>
                                    <th className="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 font-medium text-slate-700">
                                {studentList.length === 0 ? (
                                    <tr>
                                        <td colSpan="8" className="py-12 px-4 text-center text-slate-400">
                                            <i className="bi bi-inbox text-4xl block mb-2 opacity-50"></i>
                                            Belum ada data siswa. Tambahkan manual, import Excel, atau tarik dari Google Spreadsheet.
                                        </td>
                                    </tr>
                                ) : (
                                    studentList.map((st, idx) => {
                                        const eskulsOnly = st.eskul_items || [];
                                        const senbudsOnly = st.senbud_items || [];
                                        const produktifOnly = st.produktif_items || [];
                                        const isComplete = st.is_complete;

                                        return (
                                            <tr key={idx} className="hover:bg-slate-50/80 transition-colors">
                                                <td className="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">{st.nis}</td>
                                                <td className="py-3.5 px-4 font-bold text-slate-800 min-w-[180px]">{st.name}</td>
                                                <td className="py-3.5 px-4 whitespace-nowrap">
                                                    <span className="inline-block px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-lg text-[10px] font-bold text-slate-700 whitespace-nowrap">
                                                        {st.rayon?.name || '-'}
                                                    </span>
                                                </td>
                                                <td className="py-3.5 px-4">
                                                    {eskulsOnly.length > 0 ? (
                                                        <div className="flex flex-wrap gap-1.5">
                                                            {eskulsOnly.map((es, i) => (
                                                                <span
                                                                    key={i}
                                                                    className="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200 rounded-lg text-[10px] font-bold inline-flex items-center gap-1.5 whitespace-nowrap"
                                                                >
                                                                    <i className="bi bi-award text-sky-600"></i>
                                                                    {es.name}
                                                                </span>
                                                            ))}
                                                        </div>
                                                    ) : (
                                                        <span className="text-amber-600 font-bold text-[10px] inline-flex items-center gap-1 whitespace-nowrap">
                                                            <i className="bi bi-exclamation-circle-fill"></i> Belum pilih eskul
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="py-3.5 px-4">
                                                    {senbudsOnly.length > 0 ? (
                                                        <div className="flex flex-wrap gap-1.5">
                                                            {senbudsOnly.map((es, i) => (
                                                                <span
                                                                    key={i}
                                                                    className="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 rounded-lg text-[10px] font-bold inline-flex items-center gap-1.5 whitespace-nowrap"
                                                                >
                                                                    <i className="bi bi-palette text-purple-600"></i>
                                                                    {es.name}
                                                                </span>
                                                            ))}
                                                        </div>
                                                    ) : (
                                                        <span className="text-amber-600 font-bold text-[10px] inline-flex items-center gap-1 whitespace-nowrap">
                                                            <i className="bi bi-exclamation-circle-fill"></i> Belum pilih senbud
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="py-3.5 px-4">
                                                    {produktifOnly.length > 0 ? (
                                                        <div className="flex flex-wrap gap-1.5">
                                                            {produktifOnly.map((es, i) => (
                                                                <span
                                                                    key={i}
                                                                    className="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-[10px] font-bold inline-flex items-center gap-1.5 whitespace-nowrap"
                                                                >
                                                                    <i className="bi bi-cpu text-emerald-600"></i>
                                                                    {es.name}
                                                                </span>
                                                            ))}
                                                        </div>
                                                    ) : (
                                                        <span className="text-slate-400 text-[10px]">-</span>
                                                    )}
                                                </td>
                                                <td className="py-3.5 px-4 whitespace-nowrap">
                                                    {isComplete ? (
                                                        <span className="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-[10px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap">
                                                            <i className="bi bi-check-circle-fill"></i> Lengkap
                                                        </span>
                                                    ) : (
                                                        <span className="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-[10px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap">
                                                            <i className="bi bi-exclamation-triangle-fill"></i> Tidak Lengkap
                                                        </span>
                                                    )}
                                                </td>
                                                <td className="py-3.5 px-4 text-right whitespace-nowrap">
                                                    <div className="inline-flex items-center justify-end gap-1">
                                                        <button
                                                            onClick={() => handleEditOpen(st)}
                                                            className="p-1.5 text-slate-400 hover:text-sky-600 rounded-lg hover:bg-sky-50 transition-colors"
                                                            title="Edit Data"
                                                        >
                                                            <i className="bi bi-pencil-square"></i>
                                                        </button>
                                                        <button
                                                            onClick={() => handleDelete(st.id, st.name)}
                                                            className="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors"
                                                            title="Hapus Data"
                                                        >
                                                            <i className="bi bi-trash3-fill"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        );
                                    })
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination */}
                    {students?.links && students.links.length > 3 && (
                        <div className="flex items-center justify-center gap-1 pt-6 border-t border-slate-100">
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

            {/* MODAL SINKRONISASI GOOGLE SPREADSHEET (GFORM) */}
            {isGSheetModalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-6 space-y-4 shadow-2xl animate-in zoom-in-95">
                        {/* Header */}
                        <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div className="flex items-center gap-3">
                                <div className="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-base shadow-sm shrink-0">
                                    <i className="bi bi-google"></i>
                                </div>
                                <div>
                                    <h3 className="text-sm sm:text-base font-black text-slate-900 leading-tight">
                                        Sambungkan Google Spreadsheet (Google Form)
                                    </h3>
                                    <p className="text-[11px] text-slate-500">
                                        Tarik data respon GForm atau aktifkan sinkronisasi otomatis via Apps Script.
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                onClick={() => setIsGSheetModalOpen(false)}
                                className="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 shrink-0"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        {/* Tab Switcher agar seluruh isi card pas di layar tanpa scroll */}
                        <div className="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 rounded-xl text-xs font-bold">
                            <button
                                type="button"
                                onClick={() => setGsheetTab('sync')}
                                className={`py-2 px-3 rounded-lg transition-all flex items-center justify-center gap-1.5 ${
                                    gsheetTab === 'sync'
                                        ? 'bg-white text-emerald-700 shadow-xs'
                                        : 'text-slate-500 hover:text-slate-700'
                                }`}
                            >
                                <i className="bi bi-cloud-arrow-down-fill"></i>
                                <span>Tarik Data Spreadsheet</span>
                            </button>
                            <button
                                type="button"
                                onClick={() => setGsheetTab('script')}
                                className={`py-2 px-3 rounded-lg transition-all flex items-center justify-center gap-1.5 ${
                                    gsheetTab === 'script'
                                        ? 'bg-white text-sky-700 shadow-xs'
                                        : 'text-slate-500 hover:text-slate-700'
                                }`}
                            >
                                <i className="bi bi-lightning-charge-fill text-amber-500"></i>
                                <span>Otomatisasi Apps Script</span>
                            </button>
                        </div>

                        {gsheetTab === 'sync' ? (
                            <form onSubmit={handleSyncGoogleSheet} className="space-y-3.5">
                                <div>
                                    <label className="block text-xs font-bold text-slate-700 mb-1">
                                        Link / URL Google Spreadsheet (Respon Google Form)
                                    </label>
                                    <input
                                        type="url"
                                        required
                                        placeholder="https://docs.google.com/spreadsheets/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/edit"
                                        value={gsheetForm.data.sheet_url}
                                        onChange={(e) => gsheetForm.setData('sheet_url', e.target.value)}
                                        className="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    />
                                    <p className="text-[11px] text-slate-500 mt-1">
                                        <i className="bi bi-info-circle text-sky-600 mr-1"></i>
                                        Pastikan akses spreadsheet diatur ke: <strong>"Siapa saja yang memiliki link"</strong> (Pelihat).
                                    </p>
                                    {gsheetForm.errors.sheet_url && (
                                        <p className="text-xs text-rose-600 font-bold mt-1">
                                            {gsheetForm.errors.sheet_url}
                                        </p>
                                    )}
                                </div>

                                <div className="bg-slate-50 p-3 rounded-2xl border border-slate-200/80 text-xs space-y-1.5">
                                    <div className="font-bold text-slate-800 flex items-center gap-1.5 text-[11px]">
                                        <i className="bi bi-layout-text-window-reverse text-emerald-600"></i>
                                        Format Kolom Spreadsheet yang Didukung Otomatis:
                                    </div>
                                    <div className="grid grid-cols-2 gap-x-3 gap-y-1 text-[11px] text-slate-600">
                                        <div>• <strong>NIS</strong> / Nomor Induk Siswa</div>
                                        <div>• <strong>Nama</strong> / Nama Lengkap Siswa</div>
                                        <div>• <strong>Rayon</strong> / Rombel Rayon</div>
                                        <div>• <strong>Pilihan Ekstrakurikuler</strong> (Wajib 1)</div>
                                        <div>• <strong>Pilihan Seni Budaya</strong> (Wajib 1)</div>
                                        <div>• <strong>Pilihan Eskul Produktif</strong> (Opsional)</div>
                                    </div>
                                </div>

                                <div className="flex gap-2 pt-1">
                                    <button
                                        type="button"
                                        onClick={() => setIsGSheetModalOpen(false)}
                                        className="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-all"
                                    >
                                        Tutup
                                    </button>
                                    <button
                                        type="submit"
                                        disabled={gsheetForm.processing}
                                        className="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-xs"
                                    >
                                        <i className="bi bi-arrow-repeat"></i>
                                        <span>{gsheetForm.processing ? 'Menyinkronkan...' : 'Tarik & Sinkronkan Sekarang'}</span>
                                    </button>
                                </div>
                            </form>
                        ) : (
                            <div className="space-y-3">
                                <p className="text-[11px] text-slate-600 leading-relaxed">
                                    Buka Google Spreadsheet respon &gt; Menu <strong>Extensions</strong> &gt; <strong>Apps Script</strong>. Paste script di bawah ini lalu pasang Trigger <strong>On form submit</strong>:
                                </p>
                                <div className="relative">
                                    <pre className="p-3.5 bg-slate-900 text-sky-200 rounded-2xl overflow-x-auto text-[10px] font-mono leading-snug">
                                        {sampleScript}
                                    </pre>
                                    <button
                                        type="button"
                                        onClick={copyToClipboard}
                                        className="absolute right-2.5 top-2.5 px-2.5 py-1 bg-white/15 hover:bg-white/25 text-white rounded-lg text-[10px] font-bold transition-colors"
                                    >
                                        {copiedScript ? 'Tersalin!' : 'Salin Script'}
                                    </button>
                                </div>
                                <div className="flex gap-2 pt-1">
                                    <button
                                        type="button"
                                        onClick={() => setGsheetTab('sync')}
                                        className="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-all"
                                    >
                                        Kembali ke Tarik Data
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => setIsGSheetModalOpen(false)}
                                        className="flex-1 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition-all"
                                    >
                                        Selesai
                                    </button>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            )}

            {/* CREATE MODAL */}
            {isCreateModalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
                        <div className="flex items-center justify-between border-b border-slate-100 pb-2">
                            <div>
                                <h3 className="text-base font-black text-slate-900">Tambah Peserta Didik Baru</h3>
                                <p className="text-[11px] text-slate-500">
                                    Pilih Ekstrakurikuler dan Seni Budaya wajib, serta Ekstrakurikuler Produktif (opsional).
                                </p>
                            </div>
                            <button
                                onClick={() => setIsCreateModalOpen(false)}
                                className="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        {formValidationError && (
                            <div className="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs font-bold flex items-center gap-2">
                                <i className="bi bi-exclamation-octagon-fill text-rose-600"></i>
                                <span>{formValidationError}</span>
                            </div>
                        )}

                        <form onSubmit={handleCreate} className="space-y-4 text-xs">
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className="font-bold text-slate-700">NIS (Nomor Induk) <span className="text-rose-500">*</span></label>
                                    <input
                                        type="text"
                                        required
                                        placeholder="Contoh: 12301001"
                                        value={createForm.data.nis}
                                        onChange={(e) => createForm.setData('nis', e.target.value)}
                                        className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                    />
                                    {createForm.errors.nis && (
                                        <p className="text-rose-600 font-bold mt-1 text-[11px]">{createForm.errors.nis}</p>
                                    )}
                                </div>
                                <div>
                                    <label className="font-bold text-slate-700">Rayon Wilayah <span className="text-rose-500">*</span></label>
                                    <select
                                        value={createForm.data.rayon_id || (safeRayons[0]?.id || '')}
                                        onChange={(e) => createForm.setData('rayon_id', e.target.value)}
                                        className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                    >
                                        {safeRayons.map((r) => (
                                            <option key={r.id} value={r.id}>
                                                {r.name}
                                            </option>
                                        ))}
                                    </select>
                                    {createForm.errors.rayon_id && (
                                        <p className="text-rose-600 font-bold mt-1 text-[11px]">{createForm.errors.rayon_id}</p>
                                    )}
                                </div>
                            </div>

                            <div>
                                <label className="font-bold text-slate-700">Nama Lengkap Siswa <span className="text-rose-500">*</span></label>
                                <input
                                    type="text"
                                    required
                                    placeholder="Contoh: Ahmad Rizki Pratama"
                                    value={createForm.data.name}
                                    onChange={(e) => createForm.setData('name', e.target.value)}
                                    className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                />
                                {createForm.errors.name && (
                                    <p className="text-rose-600 font-bold mt-1 text-[11px]">{createForm.errors.name}</p>
                                )}
                            </div>

                            {/* Section 1: Dropdown Ekstrakurikuler */}
                            <div className="p-3.5 bg-sky-50/60 border border-sky-200 rounded-2xl space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-extrabold text-sky-950 flex items-center gap-1.5">
                                        <i className="bi bi-award-fill text-sky-600"></i>
                                        1. Pilihan Ekstrakurikuler <span className="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </span>
                                    {createForm.data.selected_eskul ? (
                                        <span className="text-[10px] font-extrabold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                            <i className="bi bi-check-circle-fill"></i> Terpilih
                                        </span>
                                    ) : (
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                            Opsional
                                        </span>
                                    )}
                                </div>
                                <select
                                    value={createForm.data.selected_eskul}
                                    onChange={(e) => createForm.setData('selected_eskul', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-white border border-sky-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-sky-500/20 text-slate-800"
                                >
                                    <option value="">-- Pilih Cabang Ekstrakurikuler (Opsional) --</option>
                                    {eskulOptions.map((es) => (
                                        <option key={es.id} value={es.id}>
                                            {es.name} {es.instruktur ? `(Instruktur: ${es.instruktur.name})` : ''}
                                        </option>
                                    ))}
                                </select>
                                {eskulOptions.length === 0 && (
                                    <p className="text-[11px] text-amber-600 font-semibold flex items-center gap-1.5">
                                        <i className="bi bi-exclamation-triangle-fill text-amber-500"></i>
                                        Belum ada cabang ekstrakurikuler dibuat di Master Eskul.
                                    </p>
                                )}
                            </div>

                            {/* Section 2: Dropdown Seni Budaya */}
                            <div className="p-3.5 bg-purple-50/60 border border-purple-200 rounded-2xl space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-extrabold text-purple-950 flex items-center gap-1.5">
                                        <i className="bi bi-palette-fill text-purple-600"></i>
                                        2. Pilihan Seni Budaya <span className="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </span>
                                    {createForm.data.selected_senbud ? (
                                        <span className="text-[10px] font-extrabold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                            <i className="bi bi-check-circle-fill"></i> Terpilih
                                        </span>
                                    ) : (
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                            Opsional
                                        </span>
                                    )}
                                </div>
                                <select
                                    value={createForm.data.selected_senbud}
                                    onChange={(e) => createForm.setData('selected_senbud', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20 text-slate-800"
                                >
                                    <option value="">-- Pilih Cabang Seni Budaya (Opsional) --</option>
                                    {senbudOptions.map((es) => (
                                        <option key={es.id} value={es.id}>
                                            {es.name} {es.instruktur ? `(Instruktur: ${es.instruktur.name})` : ''}
                                        </option>
                                    ))}
                                </select>
                                {senbudOptions.length === 0 && (
                                    <p className="text-[11px] text-amber-600 font-semibold flex items-center gap-1.5">
                                        <i className="bi bi-exclamation-triangle-fill text-amber-500"></i>
                                        Belum ada cabang seni budaya dibuat di Master Eskul.
                                    </p>
                                )}
                            </div>

                            {/* Section 3: Dropdown Ekstrakurikuler Produktif (Opsional) */}
                            <div className="p-3.5 bg-emerald-50/60 border border-emerald-200 rounded-2xl space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-extrabold text-emerald-950 flex items-center gap-1.5">
                                        <i className="bi bi-cpu-fill text-emerald-600"></i>
                                        3. Pilihan Ekstrakurikuler Produktif <span className="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </span>
                                    {createForm.data.selected_produktif ? (
                                        <span className="text-[10px] font-extrabold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                            <i className="bi bi-check-circle-fill"></i> Terpilih
                                        </span>
                                    ) : (
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                            Opsional
                                        </span>
                                    )}
                                </div>
                                <select
                                    value={createForm.data.selected_produktif}
                                    onChange={(e) => createForm.setData('selected_produktif', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-white border border-emerald-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-800"
                                >
                                    <option value="">-- Tidak Mengambil / Pilih Eskul Produktif --</option>
                                    {produktifOptions.map((es) => (
                                        <option key={es.id} value={es.id}>
                                            {es.name} {es.instruktur ? `(Instruktur: ${es.instruktur.name})` : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="flex gap-2 pt-2">
                                <button
                                    type="button"
                                    onClick={() => setIsCreateModalOpen(false)}
                                    className="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition-all"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={createForm.processing}
                                    className="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs flex items-center justify-center gap-1.5 transition-all"
                                >
                                    <i className="bi bi-check-lg"></i>
                                    <span>Simpan Siswa</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT MODAL */}
            {editingStudent && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
                        <div className="flex items-center justify-between border-b border-slate-100 pb-2">
                            <div>
                                <h3 className="text-base font-black text-slate-900">Edit Data Siswa</h3>
                                <p className="text-[11px] text-slate-500">
                                    Pilih Ekstrakurikuler dan Seni Budaya wajib, serta Ekstrakurikuler Produktif (opsional).
                                </p>
                            </div>
                            <button
                                onClick={() => setEditingStudent(null)}
                                className="p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        {formValidationError && (
                            <div className="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs font-bold flex items-center gap-2">
                                <i className="bi bi-exclamation-octagon-fill text-rose-600"></i>
                                <span>{formValidationError}</span>
                            </div>
                        )}

                        <form onSubmit={handleUpdate} className="space-y-4 text-xs">
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className="font-bold text-slate-700">NIS (Nomor Induk) <span className="text-rose-500">*</span></label>
                                    <input
                                        type="text"
                                        required
                                        value={editForm.data.nis}
                                        onChange={(e) => editForm.setData('nis', e.target.value)}
                                        className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                    />
                                    {editForm.errors.nis && (
                                        <p className="text-rose-600 font-bold mt-1 text-[11px]">{editForm.errors.nis}</p>
                                    )}
                                </div>
                                <div>
                                    <label className="font-bold text-slate-700">Rayon Wilayah <span className="text-rose-500">*</span></label>
                                    <select
                                        value={editForm.data.rayon_id || (safeRayons[0]?.id || '')}
                                        onChange={(e) => editForm.setData('rayon_id', e.target.value)}
                                        className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                    >
                                        {safeRayons.map((r) => (
                                            <option key={r.id} value={r.id}>
                                                {r.name}
                                            </option>
                                        ))}
                                    </select>
                                    {editForm.errors.rayon_id && (
                                        <p className="text-rose-600 font-bold mt-1 text-[11px]">{editForm.errors.rayon_id}</p>
                                    )}
                                </div>
                            </div>

                            <div>
                                <label className="font-bold text-slate-700">Nama Lengkap Siswa <span className="text-rose-500">*</span></label>
                                <input
                                    type="text"
                                    required
                                    value={editForm.data.name}
                                    onChange={(e) => editForm.setData('name', e.target.value)}
                                    className="w-full mt-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                />
                                {editForm.errors.name && (
                                    <p className="text-rose-600 font-bold mt-1 text-[11px]">{editForm.errors.name}</p>
                                )}
                            </div>

                            {/* Section 1: Dropdown Ekstrakurikuler */}
                            <div className="p-3.5 bg-sky-50/60 border border-sky-200 rounded-2xl space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-extrabold text-sky-950 flex items-center gap-1.5">
                                        <i className="bi bi-award-fill text-sky-600"></i>
                                        1. Pilihan Ekstrakurikuler <span className="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </span>
                                    {editForm.data.selected_eskul ? (
                                        <span className="text-[10px] font-extrabold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                            <i className="bi bi-check-circle-fill"></i> Terpilih
                                        </span>
                                    ) : (
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                            Opsional
                                        </span>
                                    )}
                                </div>
                                <select
                                    value={editForm.data.selected_eskul}
                                    onChange={(e) => editForm.setData('selected_eskul', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-white border border-sky-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-sky-500/20 text-slate-800"
                                >
                                    <option value="">-- Pilih Cabang Ekstrakurikuler (Opsional) --</option>
                                    {eskulOptions.map((es) => (
                                        <option key={es.id} value={es.id}>
                                            {es.name} {es.instruktur ? `(Instruktur: ${es.instruktur.name})` : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            {/* Section 2: Dropdown Seni Budaya */}
                            <div className="p-3.5 bg-purple-50/60 border border-purple-200 rounded-2xl space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-extrabold text-purple-950 flex items-center gap-1.5">
                                        <i className="bi bi-palette-fill text-purple-600"></i>
                                        2. Pilihan Seni Budaya <span className="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </span>
                                    {editForm.data.selected_senbud ? (
                                        <span className="text-[10px] font-extrabold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                            <i className="bi bi-check-circle-fill"></i> Terpilih
                                        </span>
                                    ) : (
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                            Opsional
                                        </span>
                                    )}
                                </div>
                                <select
                                    value={editForm.data.selected_senbud}
                                    onChange={(e) => editForm.setData('selected_senbud', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-white border border-purple-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20 text-slate-800"
                                >
                                    <option value="">-- Pilih Cabang Seni Budaya (Opsional) --</option>
                                    {senbudOptions.map((es) => (
                                        <option key={es.id} value={es.id}>
                                            {es.name} {es.instruktur ? `(Instruktur: ${es.instruktur.name})` : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            {/* Section 3: Dropdown Ekstrakurikuler Produktif (Opsional) */}
                            <div className="p-3.5 bg-emerald-50/60 border border-emerald-200 rounded-2xl space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-extrabold text-emerald-950 flex items-center gap-1.5">
                                        <i className="bi bi-cpu-fill text-emerald-600"></i>
                                        3. Pilihan Ekstrakurikuler Produktif <span className="text-slate-400 font-normal text-[10px]">(Opsional)</span>
                                    </span>
                                    {editForm.data.selected_produktif ? (
                                        <span className="text-[10px] font-extrabold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                            <i className="bi bi-check-circle-fill"></i> Terpilih
                                        </span>
                                    ) : (
                                        <span className="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                            Opsional
                                        </span>
                                    )}
                                </div>
                                <select
                                    value={editForm.data.selected_produktif}
                                    onChange={(e) => editForm.setData('selected_produktif', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-white border border-emerald-200 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 text-slate-800"
                                >
                                    <option value="">-- Tidak Mengambil / Pilih Eskul Produktif --</option>
                                    {produktifOptions.map((es) => (
                                        <option key={es.id} value={es.id}>
                                            {es.name} {es.instruktur ? `(Instruktur: ${es.instruktur.name})` : ''}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div className="flex gap-2 pt-2">
                                <button
                                    type="button"
                                    onClick={() => setEditingStudent(null)}
                                    className="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition-all"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={editForm.processing}
                                    className="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] text-white rounded-xl font-bold shadow-xs flex items-center justify-center gap-1.5 transition-all"
                                >
                                    <i className="bi bi-save"></i>
                                    <span>Perbarui Siswa</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
