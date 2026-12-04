<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exports\KesiswaanTemplateExport;
use App\Imports\KesiswaanAttendancesImport;
use App\Models\Attendance;
use App\Models\Eskul;
use App\Models\KesiswaanAttendance;
use App\Models\Rayon;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class KesiswaanController extends Controller
{
    /**
     * Halaman Patokan Awal Kehadiran (Input Manual per Tanggal & Import Excel).
     * Kesiswaan cukup input/import data siswa -> sistem otomatis menentukan cabang Eskul/Senbud siswa.
     */
    public function index(Request $request)
    {
        $activityDate = $request->get('date') ?: Carbon::now('Asia/Jakarta')->toDateString();
        $rayonId = $request->get('rayon_id');
        $eskulId = $request->get('eskul_id');
        $search = trim((string) $request->get('search', ''));

        $query = Student::with(['rayon', 'eskuls'])->orderBy('name');

        if (!empty($rayonId)) {
            $query->where('rayon_id', $rayonId);
        }
        if (!empty($eskulId)) {
            $query->whereHas('eskuls', fn($q) => $q->where('eskuls.id', $eskulId));
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(10)->withQueryString();
        $studentIds = collect($students->items())->pluck('id');

        $scopeKey = !empty($eskulId) ? ('ESKUL_' . $eskulId) : 'ALL';
        $baselines = KesiswaanAttendance::whereDate('activity_date', $activityDate)
            ->whereIn('student_id', $studentIds)
            ->where(function ($q) use ($eskulId) {
                $q->whereNull('eskul_id');
                if (!empty($eskulId)) {
                    $q->orWhere('eskul_id', $eskulId);
                }
            })
            ->orderByRaw('CASE WHEN eskul_id IS NOT NULL THEN 1 ELSE 0 END ASC')
            ->get()
            ->keyBy('student_id');

        // Kehadiran aktual di jadwal eskul/senbud pada tanggal tsb (termasuk bila sudah diganti Instruktur/PS/Admin)
        $actualAttendances = Attendance::whereIn('student_id', $studentIds)
            ->whereHas('schedule', fn($q) => $q->whereDate('activity_date', $activityDate))
            ->with('schedule.eskul')
            ->get()
            ->groupBy('student_id');

        // Statistik patokan hari terpilih
        $dayBaselines = KesiswaanAttendance::whereDate('activity_date', $activityDate)->get();
        $stats = [
            'total_input' => $dayBaselines->count(),
            'hadir' => $dayBaselines->where('status', 'HADIR')->count(),
            'sakit_izin' => $dayBaselines->whereIn('status', ['SAKIT', 'IZIN', 'DISPEN'])->count(),
            'alpa' => $dayBaselines->where('status', 'ALPA')->count(),
        ];

        $rayons = Rayon::orderBy('name')->get();
        $eskuls = Eskul::orderBy('name')->get();

        return view('kesiswaan.patokan', compact(
            'students',
            'baselines',
            'actualAttendances',
            'stats',
            'activityDate',
            'rayonId',
            'eskulId',
            'search',
            'rayons',
            'eskuls'
        ));
    }

    /**
     * Simpan patokan awal kehadiran manual dan sinkronkan ke cabang Eskul/Senbud siswa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_date' => 'required|date',
            'eskul_id' => 'nullable|exists:eskuls,id',
            'apply_all_if_mismatch' => 'nullable|boolean',
            'entries' => 'required|array',
            'entries.*.status' => 'nullable|in:HADIR,SAKIT,IZIN,ALPA,DISPEN',
            'entries.*.notes' => 'nullable|string|max:255',
        ]);

        $date = Carbon::parse($validated['activity_date'])->toDateString();
        $eskulId = !empty($validated['eskul_id']) ? (int) $validated['eskul_id'] : null;
        $scopeKey = $eskulId ? 'ESKUL_' . $eskulId : 'ALL';
        $applyFallback = $request->boolean('apply_all_if_mismatch', true);
        $userId = (int) Auth::id();

        $savedCount = 0;
        $syncedCount = 0;

        foreach ($validated['entries'] as $studentId => $entry) {
            $status = trim((string) ($entry['status'] ?? ''));
            if ($status === '') {
                continue;
            }

            $notes = trim((string) ($entry['notes'] ?? ''));

            $baseline = KesiswaanAttendance::updateOrCreate(
                [
                    'student_id' => (int) $studentId,
                    'activity_date' => $date,
                    'scope_key' => $scopeKey,
                ],
                [
                    'eskul_id' => $eskulId,
                    'status' => $status,
                    'notes' => $notes !== '' ? $notes : null,
                    'input_by' => $userId,
                ]
            );

            $synced = $baseline->syncToStudentSchedules($applyFallback);
            $syncedCount += count($synced);
            $savedCount++;
        }

        return back()->with('success', "Berhasil menyimpan {$savedCount} patokan awal Kesiswaan dan menyesuaikan {$syncedCount} sesi Eskul/Senbud siswa.");
    }

    /**
     * Import Excel/CSV patokan awal kehadiran dari Kesiswaan.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
            'activity_date' => 'nullable|date',
            'eskul_id' => 'nullable|exists:eskuls,id',
            'apply_all_if_mismatch' => 'nullable|boolean',
        ]);

        $defaultDate = $request->filled('activity_date')
            ? Carbon::parse($request->input('activity_date'))->toDateString()
            : Carbon::now('Asia/Jakarta')->toDateString();

        $defaultEskulId = $request->filled('eskul_id') ? (int) $request->input('eskul_id') : null;
        $applyFallback = $request->boolean('apply_all_if_mismatch', true);

        $import = new KesiswaanAttendancesImport(
            (int) Auth::id(),
            $defaultDate,
            $defaultEskulId,
            $applyFallback
        );
        Excel::import($import, $request->file('file'));

        return back()->with(
            'success',
            "Import Kesiswaan selesai: {$import->getImportedCount()} siswa diproses, {$import->getSyncedSchedulesCount()} jadwal Eskul/Senbud disinkronkan ({$import->getSkippedCount()} baris dilewati)."
        );
    }

    /**
     * Unduh template Excel patokan awal kehadiran (pre-filled daftar siswa & eskulnya).
     */
    public function downloadTemplate(Request $request)
    {
        $date = $request->get('date') ?: Carbon::now('Asia/Jakarta')->toDateString();
        return Excel::download(
            new KesiswaanTemplateExport($date),
            "template_patokan_kesiswaan_{$date}.xlsx"
        );
    }

    /**
     * Rekap perbandingan Patokan Awal Kesiswaan vs Kehadiran Aktual (setelah diabsen ulang Instruktur/PS/Admin).
     */
    public function rekap(Request $request)
    {
        $activityDate = $request->get('date');
        $eskulId = $request->get('eskul_id');
        $rayonId = $request->get('rayon_id');
        $statusFilter = $request->get('status');
        $search = trim((string) $request->get('search', ''));

        $query = Attendance::with(['student.rayon', 'schedule.eskul', 'recordedBy'])
            ->where(function ($q) {
                $q->where('source', 'KESISWAAN')
                    ->orWhereNotNull('initial_status');
            });

        if (!empty($activityDate)) {
            $query->whereHas('schedule', fn($q) => $q->whereDate('activity_date', $activityDate));
        }
        if (!empty($eskulId)) {
            $query->whereHas('schedule', fn($q) => $q->where('eskul_id', $eskulId));
        }
        if (!empty($rayonId)) {
            $query->whereHas('student', fn($q) => $q->where('rayon_id', $rayonId));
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

        $attendances = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $eskuls = Eskul::orderBy('name')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('kesiswaan.rekap', compact(
            'attendances',
            'eskuls',
            'rayons',
            'activityDate',
            'eskulId',
            'rayonId',
            'statusFilter',
            'search'
        ));
    }
}
