<?php

namespace App\Http\Controllers;

use App\Exports\PSRayonExport;
use App\Models\Attendance;
use App\Models\Eskul;
use App\Models\KesiswaanAttendance;
use App\Models\Rayon;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $students = $query->paginate(10)->withQueryString();
        $rayons   = $user->isAdmin() ? Rayon::all() : $user->rayons;
        $search   = $request->get('search', '');

        return view('ps.rayon', compact('students', 'rayons', 'search'));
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
            ->paginate(10)
            ->withQueryString();

        return view('ps.dispensasi', compact('dispensasiList', 'students', 'schedules'));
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

        // Validasi kepemilikan rayon agar PS hanya dapat menerbitkan dispensasi untuk siswa rayonnya
        $user = Auth::user();
        if (!$user->isAdmin()) {
            $allowedRayonIds = Rayon::where('ps_id', $user->id)->pluck('id');
            $student = Student::findOrFail($validated['student_id']);
            if (!$allowedRayonIds->contains($student->rayon_id)) {
                abort(403, 'Akses ditolak. Siswa tersebut bukan anggota rayon bimbingan Anda.');
            }
        }

        $existing = Attendance::where('student_id', $validated['student_id'])
            ->where('schedule_id', $validated['schedule_id'])
            ->first();
        $schedule = Schedule::find($validated['schedule_id']);
        $baseline = $schedule
            ? KesiswaanAttendance::where('student_id', $validated['student_id'])
                ->whereDate('activity_date', $schedule->activity_date)
                ->first()
            : null;
        $initialStatus = $existing?->initial_status ?? $baseline?->status;

        Attendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'schedule_id' => $validated['schedule_id'],
            ],
            [
                'status' => $validated['status'],
                'source' => 'PS',
                'initial_status' => $initialStatus,
                'is_overridden' => $initialStatus !== null,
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

        return view('ps.laporan', compact('rayons'));
    }

    /**
     * Halaman Khusus PS: Portal Kehadiran Siswa Rayon Bimbingan (termasuk Patokan Awal Kesiswaan & Update PS).
     */
    public function kehadiranIndex(Request $request)
    {
        $user = Auth::user();
        $allowedRayons = $user->isAdmin()
            ? Rayon::orderBy('name')->get()
            : $user->rayons()->orderBy('name')->get();
        $allowedRayonIds = $allowedRayons->pluck('id');

        $rayonFilter = $request->get('rayon_id');
        $eskulFilter = $request->get('eskul_id');
        $dateFilter = $request->get('date');
        $statusFilter = $request->get('status');
        $search = trim((string) $request->get('search', ''));

        $query = Attendance::with(['student.rayon', 'schedule.eskul', 'recordedBy'])
            ->whereHas('student', function ($q) use ($allowedRayonIds, $rayonFilter) {
                $q->whereIn('rayon_id', $allowedRayonIds);
                if (!empty($rayonFilter) && $allowedRayonIds->contains((int) $rayonFilter)) {
                    $q->where('rayon_id', $rayonFilter);
                }
            });

        if (!empty($eskulFilter)) {
            $query->whereHas('schedule', fn($q) => $q->where('eskul_id', $eskulFilter));
        }
        if (!empty($dateFilter)) {
            $query->whereHas('schedule', fn($q) => $q->whereDate('activity_date', $dateFilter));
        }
        if (!empty($statusFilter)) {
            $query->where('status', $statusFilter);
        }
        if ($search !== '') {
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $statsQuery = clone $query;
        $allMatched = $statsQuery->get();
        $stats = [
            'total' => $allMatched->count(),
            'hadir' => $allMatched->where('status', 'HADIR')->count(),
            'sakit_izin' => $allMatched->whereIn('status', ['SAKIT', 'IZIN', 'DISPEN'])->count(),
            'alpa' => $allMatched->where('status', 'ALPA')->count(),
        ];

        $attendances = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $eskuls = Eskul::orderBy('name')->get();

        return view('ps.kehadiran', compact(
            'attendances',
            'allowedRayons',
            'eskuls',
            'stats',
            'rayonFilter',
            'eskulFilter',
            'dateFilter',
            'statusFilter',
            'search'
        ));
    }

    /**
     * PS memperbarui status kehadiran / mengganti absen awal siswa rayon binaannya.
     */
    public function kehadiranUpdate(Request $request, Attendance $attendance)
    {
        $user = Auth::user();
        $attendance->load('student');

        if (!$user->isAdmin()) {
            $allowedRayonIds = Rayon::where('ps_id', $user->id)->pluck('id');
            if (!$attendance->student || !$allowedRayonIds->contains($attendance->student->rayon_id)) {
                abort(403, 'Akses ditolak. Siswa ini bukan anggota rayon bimbingan Anda.');
            }
        }

        $validated = $request->validate([
            'status' => 'required|in:HADIR,SAKIT,IZIN,ALPA,DISPEN',
            'notes' => 'nullable|string|max:255',
        ]);

        $initialStatus = $attendance->initial_status ?? ($attendance->source === 'KESISWAAN' ? $attendance->status : null);

        $attendance->update([
            'status' => $validated['status'],
            'source' => 'PS',
            'initial_status' => $initialStatus,
            'is_overridden' => $initialStatus !== null,
            'notes' => $validated['notes'] ?? $attendance->notes,
            'dispensasi_by' => in_array($validated['status'], ['DISPEN', 'IZIN', 'SAKIT'], true) ? $user->id : $attendance->dispensasi_by,
            'recorded_by' => $user->id,
        ]);

        return back()->with('success', 'Kehadiran siswa rayon berhasil diperbarui oleh Pembimbing Siswa.');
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
