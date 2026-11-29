<?php

namespace App\Http\Controllers;

use App\Exports\PSRayonExport;
use App\Models\Attendance;
use App\Models\Rayon;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class PSController extends Controller
{
    /**
     * Monitoring Presensi & Keaktifan Siswa Rayon Bimbingan.
     * Admin / Koordinator melihat SEMUA rayon & siswa.
     */
    public function monitoringRayon(Request $request)
    {
        $user = Auth::user();

        // Admin melihat semua siswa; PS hanya melihat rayon bimbingannya
        if ($user->isAdmin()) {
            $rayonIds = Rayon::pluck('id');
        } else {
            $rayonIds = $user->rayons->pluck('id');
        }

        $query = Student::whereIn('rayon_id', $rayonIds)
            ->with(['rayon', 'eskuls', 'attendances.schedule.eskul']);

        if ($request->filled('search')) {
            $s = $request->get('search');
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('nis', 'like', "%{$s}%");
            });
        }

        $students = $query->paginate(20)->withQueryString();
        $rayons   = $user->isAdmin() ? Rayon::all() : $user->rayons;
        $search   = $request->get('search', '');

        return Inertia::render('PS/Rayon', compact('students', 'rayons', 'search'));
    }

    /**
     * Daftar & Riwayat Pengajuan Dispensasi / Izin Siswa Rayon.
     * Admin / Koordinator melihat SEMUA dispensasi.
     */
    public function dispensasiIndex()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $students = Student::all();
        } else {
            $rayonIds = $user->rayons->pluck('id');
            $students = Student::whereIn('rayon_id', $rayonIds)->get();
        }

        $schedules = Schedule::with('eskul')->orderBy('activity_date', 'desc')->take(20)->get();

        $dispensasiList = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereIn('status', ['DISPEN', 'IZIN', 'SAKIT'])
            ->with(['student.rayon', 'schedule.eskul', 'dispensasiBy'])
            ->latest('id')
            ->paginate(15);

        return Inertia::render('PS/Dispensasi', compact('dispensasiList', 'students', 'schedules'));
    }

    /**
     * Input Dispensasi / Izin Siswa oleh Pembimbing Siswa
     */
    public function dispensasiStore(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'schedule_id' => 'required|exists:schedules,id',
            'status' => 'required|in:DISPEN,IZIN,SAKIT',
            'notes' => 'required|string|max:255',
        ]);

        Attendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'schedule_id' => $validated['schedule_id'],
            ],
            [
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'dispensasi_by' => Auth::id(),
                'recorded_by' => Auth::id(),
            ]
        );

        return back()->with('success', 'Dispensasi / Surat Izin siswa berhasil dicatat.');
    }

    /**
     * Laporan Rekapitulasi Rayon.
     * Admin / Koordinator melihat SEMUA rayon.
     */
    public function laporanRayon()
    {
        $user = Auth::user();

        $rayonQuery = Rayon::with(['students.attendances', 'students.eskuls']);
        if (!$user->isAdmin()) {
            $rayonQuery->where('ps_id', $user->id);
        }
        $rayons = $rayonQuery->get();

        return Inertia::render('PS/Laporan', compact('rayons'));
    }

    /**
     * Unduh Rekapitulasi Presensi Siswa Rayon Bimbingan (.xlsx)
     */
    public function exportRayon()
    {
        $user = Auth::user();
        $rayonIds = $user->isAdmin()
            ? Rayon::pluck('id')->all()
            : $user->rayons->pluck('id')->all();

        $filename = 'Rekap_Presensi_Rayon_SIBAS_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new PSRayonExport($rayonIds), $filename);
    }
}
