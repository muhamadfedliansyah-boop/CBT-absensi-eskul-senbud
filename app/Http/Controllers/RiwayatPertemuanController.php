<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Eskul;
use App\Models\Rayon;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPertemuanController extends Controller
{
    /**
     * Daftar tanggal pertemuan per cabang eskul/senbud.
     * Klik baris tabel -> langsung buka daftar hadir siswa pada tanggal tersebut.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $eskulId = $request->get('eskul_id');
        $dateFilter = $request->get('date');
        $search = trim((string) $request->get('search', ''));

        $eskulQuery = Eskul::with('instruktur')->orderBy('name');
        $query = Schedule::with(['eskul.instruktur'])
            ->withCount([
                'attendances',
                'attendances as hadir_count' => fn($q) => $q->where('status', 'HADIR'),
            ]);

        if ($user->isAdmin() || $user->isKesiswaan()) {
            // Admin, Koordinator & Kesiswaan melihat semua eskul
        } elseif ($user->isInstruktur()) {
            $eskulQuery->where('instruktur_id', $user->id);
            $query->whereHas('eskul', fn($q) => $q->where('instruktur_id', $user->id));
        } elseif ($user->isPS()) {
            $rayonIds = Rayon::where('ps_id', $user->id)->pluck('id');
            $studentIds = Student::whereIn('rayon_id', $rayonIds)->pluck('id');
            // PS melihat sesi yang memiliki siswa dari rayon binaannya
            $eskulQuery->whereHas('students', fn($q) => $q->whereIn('students.id', $studentIds));
            $query->where(function ($q) use ($studentIds) {
                $q->whereHas('attendances', fn($aq) => $aq->whereIn('student_id', $studentIds))
                    ->orWhereHas('eskul.students', fn($sq) => $sq->whereIn('students.id', $studentIds));
            });
        } else {
            abort(403, 'Anda tidak memiliki izin mengakses halaman Riwayat Pertemuan.');
        }

        if (!empty($eskulId)) {
            $query->where('eskul_id', $eskulId);
        }
        if (!empty($dateFilter)) {
            $query->whereDate('activity_date', $dateFilter);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('activity_date', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('material_text', 'like', "%{$search}%")
                    ->orWhereHas('eskul', fn($eq) => $eq->where('name', 'like', "%{$search}%"));
            });
        }

        $schedules = $query->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $eskuls = $eskulQuery->get();
        $canEditAnytime = $user->hasRole(['admin']);

        return view('riwayat.index', compact('schedules', 'eskuls', 'eskulId', 'dateFilter', 'search', 'canEditAnytime'));
    }

    /**
     * Daftar hadir seluruh siswa pada tanggal pertemuan tertentu.
     * Hanya Admin yang dapat mengubah kapan saja; Instruktur & PS hanya dapat melihat.
     */
    public function show($schedule_id)
    {
        $user = Auth::user();
        $schedule = Schedule::with([
            'eskul.instruktur',
            'eskul.students.rayon',
            'attendances.student.rayon',
            'attendances.recordedBy',
            'attendances.dispensasiBy',
        ])->findOrFail($schedule_id);

        if ($user->isAdmin() || $user->isKesiswaan()) {
            $isPureAdmin = $user->hasRole(['admin']);
            $rayonIds = collect();
        } elseif ($user->isInstruktur()) {
            if ($schedule->eskul->instruktur_id !== $user->id) {
                abort(403, 'Anda hanya dapat melihat riwayat pertemuan cabang eskul yang Anda ampu.');
            }
            $isPureAdmin = false;
            $rayonIds = collect();
        } elseif ($user->isPS()) {
            $isPureAdmin = false;
            $rayonIds = Rayon::where('ps_id', $user->id)->pluck('id');
        } else {
            abort(403, 'Akses Ditolak.');
        }

        $attendanceMap = $schedule->attendances->keyBy('student_id');

        // Daftar siswa eskul (jika PS, fokus ke siswa rayon binaannya)
        $students = $schedule->eskul->students;
        if ($user->isPS() && !$user->isAdmin() && !$user->isInstruktur()) {
            $students = $students->whereIn('rayon_id', $rayonIds)->values();
        }

        $rows = $students->map(function ($st) use ($attendanceMap) {
            $att = $attendanceMap->get($st->id);
            return [
                'student_id' => $st->id,
                'nis' => $st->nis,
                'name' => $st->name,
                'rayon' => $st->rayon?->name ?? '-',
                'status' => $att?->status ?? 'BELUM DIABSEN',
                'notes' => $att?->notes ?? '-',
                'recorded_by' => $att?->dispensasiBy?->name ?? $att?->recordedBy?->name ?? '-',
            ];
        })->values();

        // Sertakan siswa yang tercatat di attendances meski belum ada di pivot (misal histori lama / dispensasi)
        $listedIds = $rows->pluck('student_id')->all();
        foreach ($schedule->attendances as $att) {
            if (!$att->student || in_array($att->student_id, $listedIds)) {
                continue;
            }
            if ($user->isPS() && !$user->isAdmin() && !$user->isInstruktur() && !$rayonIds->contains($att->student->rayon_id)) {
                continue;
            }
            $rows->push([
                'student_id' => $att->student_id,
                'nis' => $att->student->nis,
                'name' => $att->student->name,
                'rayon' => $att->student->rayon?->name ?? '-',
                'status' => $att->status,
                'notes' => $att->notes ?? '-',
                'recorded_by' => $att->dispensasiBy?->name ?? $att->recordedBy?->name ?? '-',
            ]);
        }

        $total = $rows->count();
        $hadir = $rows->where('status', 'HADIR')->count();
        $sakit = $rows->where('status', 'SAKIT')->count();
        $izin = $rows->where('status', 'IZIN')->count();
        $alpa = $rows->where('status', 'ALPA')->count();
        $dispen = $rows->where('status', 'DISPEN')->count();
        $recorded = $hadir + $sakit + $izin + $alpa + $dispen;

        $summary = [
            'total' => $total,
            'recorded' => $recorded,
            'hadir' => $hadir,
            'sakit' => $sakit,
            'izin' => $izin,
            'alpa' => $alpa,
            'dispen' => $dispen,
            'percentage' => $recorded > 0 ? round(($hadir / $recorded) * 100) : 0,
        ];

        $canEdit = $user->hasRole(['admin']);

        return view('riwayat.show', compact('schedule', 'rows', 'summary', 'canEdit'));
    }
}
