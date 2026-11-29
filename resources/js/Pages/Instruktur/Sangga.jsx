import React, { useState, useEffect } from 'react';
import { Head, useForm, Link, router } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function SanggaManagement({ eskul }) {
    const students = eskul?.students || [];
    const sanggas = eskul?.sanggas || [];
    const schedules = eskul?.schedules || [];

    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [memberSearch, setMemberSearch] = useState('');
    const [selectedScheduleId, setSelectedScheduleId] = useState(schedules[0]?.id || '');
    const [roomInputs, setRoomInputs] = useState({});
    const [roomSaving, setRoomSaving] = useState(false);

    const createForm = useForm({
        name: '',
        pic_student_id: students[0]?.id || '',
        member_ids: [],
    });

    // Sinkronkan input ruangan saat jadwal berganti atau data sangga/jadwal diperbarui
    useEffect(() => {
        const currentSchedule = schedules.find((s) => String(s.id) === String(selectedScheduleId));
        const existingRooms = currentSchedule?.sangga_rooms || [];
        const nextMap = {};

        sanggas.forEach((sg) => {
            const found = existingRooms.find((r) => String(r.sangga_id) === String(sg.id));
            nextMap[sg.id] = found ? found.room_name : '';
        });

        setRoomInputs(nextMap);
    }, [selectedScheduleId, eskul]);

    const toggleMember = (studentId) => {
        const idNum = Number(studentId);
        const current = createForm.data.member_ids || [];
        const exists = current.includes(idNum);
        createForm.setData(
            'member_ids',
            exists ? current.filter((id) => id !== idNum) : [...current, idNum]
        );
    };

    const handleCreate = (e) => {
        e.preventDefault();
        createForm.post(`/instruktur/sangga/${eskul.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setIsCreateOpen(false);
                setMemberSearch('');
                createForm.reset();
                createForm.setData('pic_student_id', students[0]?.id || '');
            },
        });
    };

    const handleSaveRooms = (e) => {
        e.preventDefault();
        if (!selectedScheduleId) return;

        const allocations = sanggas
            .map((sg) => ({
                sangga_id: sg.id,
                room_name: (roomInputs[sg.id] || '').trim(),
            }))
            .filter((item) => item.room_name.length > 0);

        if (allocations.length === 0) return;

        setRoomSaving(true);
        router.post(
            `/instruktur/sangga/room/${selectedScheduleId}`,
            { allocations },
            {
                preserveScroll: true,
                onFinish: () => setRoomSaving(false),
            }
        );
    };

    const filteredStudents = students.filter((st) => {
        if (!memberSearch.trim()) return true;
        const q = memberSearch.toLowerCase();
        return (
            (st.name || '').toLowerCase().includes(q) ||
            (st.nis || '').toLowerCase().includes(q) ||
            (st.rayon?.name || '').toLowerCase().includes(q)
        );
    });

    const activeSchedule = schedules.find((s) => String(s.id) === String(selectedScheduleId));

    return (
        <AuthenticatedLayout>
            <Head title={`Kelola Sangga - ${eskul.name}`} />

            <div className="space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <Link href="/instruktur/my-eskul" className="text-xs font-bold text-[#0077b6] hover:underline">
                            ← Kembali ke Eskul Saya
                        </Link>
                        <h2 className="text-xl font-black text-slate-900 mt-1">
                            Kelola Pembagian Sangga &amp; Alokasi Ruangan
                        </h2>
                        <p className="text-xs text-slate-500">
                            Cabang: <strong>{eskul.name}</strong> ({eskul.type}) • {students.length} Siswa Terdaftar
                        </p>
                    </div>

                    <button
                        type="button"
                        onClick={() => {
                            if (!createForm.data.pic_student_id && students[0]?.id) {
                                createForm.setData('pic_student_id', students[0].id);
                            }
                            setIsCreateOpen(true);
                        }}
                        disabled={students.length === 0}
                        className="px-4 py-2.5 bg-[#0077b6] hover:bg-[#005f93] disabled:opacity-50 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 shrink-0"
                    >
                        <i className="bi bi-plus-lg"></i>
                        <span>Buat Sangga Baru</span>
                    </button>
                </div>

                {/* Daftar Kartu Sangga */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {sanggas.length > 0 ? (
                        sanggas.map((sangga) => {
                            const members = sangga.members || [];
                            const picName = sangga.pic_student?.name || 'Belum ditentukan';
                            return (
                                <div key={sangga.id} className="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs space-y-3 flex flex-col justify-between">
                                    <div className="space-y-2.5">
                                        <div className="flex items-center justify-between gap-2">
                                            <h4 className="font-black text-sm text-slate-900 truncate">{sangga.name}</h4>
                                            <span className="px-2.5 py-0.5 bg-sky-50 text-[#0077b6] border border-sky-200 rounded-full text-[10px] font-extrabold shrink-0">
                                                {members.length} Anggota
                                            </span>
                                        </div>

                                        <div className="p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs flex items-center gap-2">
                                            <i className="bi bi-person-badge-fill text-[#0077b6]"></i>
                                            <div className="min-w-0">
                                                <div className="text-[10px] font-bold uppercase tracking-wider text-slate-400">Ketua / PIC</div>
                                                <div className="font-bold text-slate-800 truncate">{picName}</div>
                                            </div>
                                        </div>

                                        <div className="space-y-1.5">
                                            <div className="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                                Daftar Anggota
                                            </div>
                                            {members.length > 0 ? (
                                                <div className="flex flex-wrap gap-1">
                                                    {members.slice(0, 6).map((m) => (
                                                        <span
                                                            key={m.id}
                                                            className="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-semibold"
                                                        >
                                                            {m.name}
                                                        </span>
                                                    ))}
                                                    {members.length > 6 && (
                                                        <span className="px-2 py-0.5 bg-sky-50 text-[#0077b6] rounded-md text-[10px] font-bold">
                                                            +{members.length - 6} lainnya
                                                        </span>
                                                    )}
                                                </div>
                                            ) : (
                                                <p className="text-[11px] text-slate-400">Belum ada anggota tertaut.</p>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            );
                        })
                    ) : (
                        <div className="col-span-full py-12 text-center bg-white rounded-3xl border border-slate-200/80 text-slate-400 text-xs space-y-2">
                            <i className="bi bi-diagram-3 text-2xl text-slate-300 block"></i>
                            <p className="font-semibold text-slate-500">
                                {students.length === 0
                                    ? 'Belum ada siswa terdaftar di eskul ini. Tambahkan siswa terlebih dahulu sebelum membentuk sangga.'
                                    : 'Belum ada sangga / kelompok yang dibuat.'}
                            </p>
                        </div>
                    )}
                </div>

                {/* Section Alokasi Ruangan Sangga per Pertemuan */}
                <div className="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-5">
                    <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 className="text-base font-black text-slate-900 flex items-center gap-2">
                                <i className="bi bi-door-open-fill text-[#0077b6]"></i>
                                <span>Alokasi Ruangan Sangga per Jadwal Pertemuan</span>
                            </h3>
                            <p className="text-xs text-slate-500 mt-0.5">
                                Tetapkan ruang atau pos latihan masing-masing sangga untuk setiap sesi pertemuan terjadwal.
                            </p>
                        </div>

                        {schedules.length > 0 && (
                            <div className="w-full md:w-72">
                                <select
                                    value={selectedScheduleId}
                                    onChange={(e) => setSelectedScheduleId(e.target.value)}
                                    className="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:border-[#0077b6]"
                                >
                                    {schedules.map((sch, idx) => (
                                        <option key={sch.id} value={sch.id}>
                                            Sesi {idx + 1}: {sch.activity_date} ({String(sch.start_time || '').slice(0, 5)})
                                        </option>
                                    ))}
                                </select>
                            </div>
                        )}
                    </div>

                    {schedules.length === 0 ? (
                        <div className="py-8 text-center text-xs text-slate-400">
                            Belum ada jadwal pertemuan yang dibuat untuk cabang ini.
                        </div>
                    ) : sanggas.length === 0 ? (
                        <div className="py-8 text-center text-xs text-slate-400">
                            Buat minimal satu sangga terlebih dahulu untuk mengatur alokasi ruangannya.
                        </div>
                    ) : (
                        <form onSubmit={handleSaveRooms} className="space-y-4">
                            {activeSchedule && (
                                <div className="p-3.5 rounded-2xl bg-sky-50/70 border border-sky-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <div className="font-bold text-[#0077b6]">
                                        <i className="bi bi-calendar-event mr-1.5"></i>
                                        Jadwal Terpilih: {activeSchedule.activity_date} ({String(activeSchedule.start_time || '').slice(0, 5)} - {String(activeSchedule.end_time || '').slice(0, 5)} WIB)
                                    </div>
                                    <div className="text-slate-600 font-medium">
                                        Lokasi Utama: <strong>{activeSchedule.location || '-'}</strong>
                                    </div>
                                </div>
                            )}

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                {sanggas.map((sg) => (
                                    <div key={sg.id} className="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                                        <div className="flex items-center justify-between">
                                            <span className="text-xs font-black text-slate-900">{sg.name}</span>
                                            <span className="text-[10px] font-bold text-slate-500">
                                                PIC: {sg.pic_student?.name || '-'}
                                            </span>
                                        </div>
                                        <input
                                            type="text"
                                            value={roomInputs[sg.id] ?? ''}
                                            onChange={(e) =>
                                                setRoomInputs((prev) => ({
                                                    ...prev,
                                                    [sg.id]: e.target.value,
                                                }))
                                            }
                                            placeholder="Contoh: Ruang R.201 / Lapangan Timur"
                                            className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#0077b6]"
                                        />
                                    </div>
                                ))}
                            </div>

                            <div className="flex justify-end pt-2">
                                <button
                                    type="submit"
                                    disabled={roomSaving}
                                    className="px-5 py-2.5 bg-[#0077b6] hover:bg-[#005f93] disabled:opacity-50 text-white rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5"
                                >
                                    <i className="bi bi-check2-circle"></i>
                                    <span>{roomSaving ? 'Menyimpan...' : 'Simpan Alokasi Ruangan'}</span>
                                </button>
                            </div>
                        </form>
                    )}
                </div>
            </div>

            {/* CREATE MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
                        <div className="flex items-center justify-between">
                            <h3 className="text-base font-black text-slate-900">Buat Sangga / Kelompok Baru</h3>
                            <button
                                type="button"
                                onClick={() => setIsCreateOpen(false)}
                                className="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center"
                            >
                                <i className="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <form onSubmit={handleCreate} className="space-y-4 text-xs">
                            <div>
                                <label className="font-bold text-slate-700 block mb-1">Nama Sangga / Kelompok</label>
                                <input
                                    type="text"
                                    required
                                    value={createForm.data.name}
                                    onChange={(e) => createForm.setData('name', e.target.value)}
                                    placeholder="Contoh: Sangga Perintis 1"
                                    className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:border-[#0077b6]"
                                />
                                {createForm.errors.name && (
                                    <p className="text-rose-600 text-[11px] font-semibold mt-1">{createForm.errors.name}</p>
                                )}
                            </div>

                            <div>
                                <label className="font-bold text-slate-700 block mb-1">Penanggung Jawab (PIC) Sangga</label>
                                <select
                                    required
                                    value={createForm.data.pic_student_id}
                                    onChange={(e) => createForm.setData('pic_student_id', e.target.value)}
                                    className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold focus:outline-none focus:border-[#0077b6]"
                                >
                                    <option value="">-- Pilih Siswa PIC --</option>
                                    {students.map((st) => (
                                        <option key={st.id} value={st.id}>
                                            {st.name} ({st.nis}) — {st.rayon?.name || '-'}
                                        </option>
                                    ))}
                                </select>
                                {createForm.errors.pic_student_id && (
                                    <p className="text-rose-600 text-[11px] font-semibold mt-1">{createForm.errors.pic_student_id}</p>
                                )}
                            </div>

                            <div className="space-y-2">
                                <div className="flex items-center justify-between">
                                    <label className="font-bold text-slate-700">
                                        Pilih Anggota Sangga ({createForm.data.member_ids.length} dipilih)
                                    </label>
                                    <span className="text-[10px] text-slate-400">PIC otomatis termasuk anggota</span>
                                </div>
                                <input
                                    type="text"
                                    value={memberSearch}
                                    onChange={(e) => setMemberSearch(e.target.value)}
                                    placeholder="Cari nama / NIS / rayon..."
                                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#0077b6]"
                                />
                                <div className="max-h-44 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                                    {filteredStudents.map((st) => {
                                        const isChecked =
                                            createForm.data.member_ids.includes(Number(st.id)) ||
                                            String(createForm.data.pic_student_id) === String(st.id);
                                        return (
                                            <label
                                                key={st.id}
                                                className="flex items-center justify-between px-3 py-2 hover:bg-slate-50 cursor-pointer"
                                            >
                                                <div className="flex items-center gap-2.5 min-w-0">
                                                    <input
                                                        type="checkbox"
                                                        checked={isChecked}
                                                        disabled={String(createForm.data.pic_student_id) === String(st.id)}
                                                        onChange={() => toggleMember(st.id)}
                                                        className="rounded border-slate-300 text-[#0077b6]"
                                                    />
                                                    <div className="min-w-0">
                                                        <div className="font-bold text-slate-800 truncate">{st.name}</div>
                                                        <div className="text-[10px] text-slate-400">
                                                            {st.nis} • {st.rayon?.name || '-'}
                                                        </div>
                                                    </div>
                                                </div>
                                                {String(createForm.data.pic_student_id) === String(st.id) && (
                                                    <span className="px-2 py-0.5 bg-sky-100 text-[#0077b6] rounded text-[10px] font-bold">
                                                        PIC
                                                    </span>
                                                )}
                                            </label>
                                        );
                                    })}
                                </div>
                            </div>

                            <div className="flex gap-2 pt-2">
                                <button
                                    type="button"
                                    onClick={() => setIsCreateOpen(false)}
                                    className="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold text-slate-600"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={createForm.processing}
                                    className="flex-1 py-2.5 bg-[#0077b6] hover:bg-[#005f93] disabled:opacity-50 text-white rounded-xl font-bold shadow-xs"
                                >
                                    {createForm.processing ? 'Menyimpan...' : 'Simpan Sangga'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
