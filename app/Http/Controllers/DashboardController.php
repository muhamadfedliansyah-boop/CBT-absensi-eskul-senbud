<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Eskul;
use App\Models\KesiswaanAttendance;
use App\Models\Rayon;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Admin / Administrator Kesiswaan Overview
        if ($user->isAdmin()) {
            $totalStudents = Student::count();
            $totalEskuls = Eskul::count();
            $totalSchedules = Schedule::count();
            $totalUsers = User::count();
            $recentAttendances = Attendance::with(['student.rayon', 'schedule.eskul'])->latest('id')->take(10)->get();
            $totalPresensi = Attendance::count();
            $hadirCount = Attendance::where('status', 'HADIR')->count();
            $avgRate = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100, 1) : 0;

            $incompleteData = Student::doesntHave('rayon')->count();
            $unrecordedSessions = Schedule::doesntHave('attendances')->count();
            $recordedSessions = Schedule::has('attendances')->count();
            $completionRate = $totalSchedules > 0 ? round(($recordedSessions / $totalSchedules) * 100, 1) : 0;

            // Detect clash warnings count from weekly recurring schedules
            $clashWarnings = collect(Eskul::detectStudentClashes())->pluck('student_id')->unique()->count();

            $eskuls = Eskul::select('id', 'name', 'type')->get();
            $schedulesList = Schedule::with(['eskul.instruktur', 'attendances'])->orderBy('activity_date', 'desc')->take(10)->get();

            return view('dashboard.admin', [
                'totalStudents' => $totalStudents,
                'totalEskuls' => $totalEskuls,
                'totalSchedules' => $totalSchedules,
                'totalUsers' => $totalUsers,
                'recentAttendances' => $recentAttendances,
                'totalGroups' => $totalEskuls,
                'incompleteData' => $incompleteData,
                'clashWarnings' => $clashWarnings,
                'unrecordedSessions' => $unrecordedSessions,
                'averageAttendanceRate' => $avgRate,
                'completionRate' => $completionRate,
                'totalPhotos' => Schedule::whereNotNull('photo_url')->count(),
                'eskuls' => $eskuls,
                'schedulesList' => $schedulesList,
                'recordedSessions' => $recordedSessions,
            ]);
        }

        // 2. Bagian Kesiswaan (Patokan Awal Kehadiran)
        if ($user->isKesiswaan()) {
            $today = \Carbon\Carbon::now('Asia/Jakarta')->toDateString();
            $totalStudents = Student::count();
            $todayBaselines = KesiswaanAttendance::whereDate('activity_date', $today)->get();
            $overriddenCount = Attendance::whereNotNull('initial_status')->where('is_overridden', true)->count();
            $baselineMappedCount = Attendance::whereNotNull('initial_status')->count();
            $recentBaselines = KesiswaanAttendance::with(['student.rayon', 'student.eskuls', 'eskul', 'inputBy'])
                ->orderByDesc('activity_date')
                ->orderByDesc('id')
                ->take(10)
                ->get();

            return view('dashboard.kesiswaan', compact(
                'today',
                'totalStudents',
                'todayBaselines',
                'overriddenCount',
                'baselineMappedCount',
                'recentBaselines'
            ));
        }

        // 3. Instruktur Eskul & Senbud Overview
        if ($user->isInstruktur()) {
            $rawEskuls = Eskul::where('instruktur_id', $user->id)->get();
            foreach ($rawEskuls as $re) {
                $re->ensureTodaySchedule();
            }

            $myEskuls = Eskul::where('instruktur_id', $user->id)
                ->with(['students.rayon', 'schedules' => fn($q) => $q->orderBy('activity_date', 'desc')->with('attendances')])
                ->get();
            
            $mySchedules = Schedule::whereIn('eskul_id', $myEskuls->pluck('id'))
                ->with(['eskul', 'attendances'])
                ->orderBy('activity_date', 'desc')
                ->take(10)
                ->get();
            
            $totalStudentsInEskul = $myEskuls->reduce(function ($carry, $eskul) {
                return $carry + ($eskul->students ? $eskul->students->count() : 0);
            }, 0);

            $allScheduleIds = Schedule::whereIn('eskul_id', $myEskuls->pluck('id'))->pluck('id');
            $totalPresensi = Attendance::whereIn('schedule_id', $allScheduleIds)->count();
            $hadirCount = Attendance::whereIn('schedule_id', $allScheduleIds)->where('status', 'HADIR')->count();
            $sakitCount = Attendance::whereIn('schedule_id', $allScheduleIds)->where('status', 'SAKIT')->count();
            $izinCount = Attendance::whereIn('schedule_id', $allScheduleIds)->where('status', 'IZIN')->count();
            $alpaCount = Attendance::whereIn('schedule_id', $allScheduleIds)->where('status', 'ALPA')->count();
            $dispenCount = Attendance::whereIn('schedule_id', $allScheduleIds)->where('status', 'DISPEN')->count();
            
            $avgAttendance = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100, 1) : 0;
            $totalPhotos = Schedule::whereIn('eskul_id', $myEskuls->pluck('id'))->whereNotNull('photo_url')->count();

            // Progress kehadiran & dokumentasi per eskul
            $eskulStats = $myEskuls->map(function ($eskul) {
                $schIds = $eskul->schedules->pluck('id');
                $totalAtt = Attendance::whereIn('schedule_id', $schIds)->count();
                $hadir = Attendance::whereIn('schedule_id', $schIds)->where('status', 'HADIR')->count();
                $rate = $totalAtt > 0 ? round(($hadir / $totalAtt) * 100, 1) : 0;
                $photoCount = $eskul->schedules->whereNotNull('photo_url')->count();
                return [
                    'id' => $eskul->id,
                    'name' => $eskul->name,
                    'type' => $eskul->type,
                    'students_count' => $eskul->students->count(),
                    'schedules_count' => $eskul->schedules->count(),
                    'attendance_rate' => $rate,
                    'photos_count' => $photoCount,
                ];
            });

            return view('dashboard.instruktur', [
                'myEskuls' => $myEskuls,
                'mySchedules' => $mySchedules,
                'totalEskulsCount' => $myEskuls->count(),
                'totalStudentsCount' => $totalStudentsInEskul,
                'averageAttendance' => $avgAttendance,
                'sessionsThisWeek' => count($allScheduleIds) . ' Sesi',
                'totalPhotos' => $totalPhotos,
                'stats' => [
                    'hadir' => $hadirCount,
                    'sakit' => $sakitCount,
                    'izin' => $izinCount,
                    'alpa' => $alpaCount,
                    'dispen' => $dispenCount,
                    'total' => $totalPresensi,
                ],
                'eskulStats' => $eskulStats,
            ]);
        }

        // 3. Pembimbing Siswa (PS) / Guru / Laboran Overview
        if ($user->isPS()) {
            $myRayons = Rayon::where('ps_id', $user->id)->with(['students.attendances', 'students.rayon'])->get();
            $students = Student::whereIn('rayon_id', $myRayons->pluck('id'))->with('rayon')->get();
            $studentIds = $students->pluck('id');

            $totalRayonStudents = $students->count();
            $allAttendances = Attendance::whereIn('student_id', $studentIds)->with(['student.rayon', 'schedule.eskul'])->get();
            $totalPresensi = $allAttendances->count();
            $hadirCount = $allAttendances->where('status', 'HADIR')->count();
            $izinSakitDispenCount = $allAttendances->whereIn('status', ['IZIN', 'SAKIT', 'DISPEN'])->count();
            $attendanceRate = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100, 1) : 0;

            // Zero Alpa Students count (students with NO ALPA attendance)
            $studentsWithAlpa = $allAttendances->where('status', 'ALPA')->pluck('student_id')->unique();
            $zeroAlpaCount = $students->whereNotIn('id', $studentsWithAlpa)->count();

            // ALPA cases requiring action
            $alpaCases = $allAttendances->where('status', 'ALPA')->values();
            $actionNeededCount = $alpaCases->count();

            // Schedules for eskul that PS's rayon students attend
            $myEskulIds = DB::table('student_eskuls')->whereIn('student_id', $studentIds)->pluck('eskul_id')->unique();
            $rayonSchedules = Schedule::whereIn('eskul_id', $myEskulIds)
                ->with('eskul.instruktur')
                ->orderBy('activity_date', 'desc')
                ->take(5)
                ->get();

            // Weekly attendance trend for PS rayon students (up to 9 weeks/dates)
            $groupedByDate = $allAttendances
                ->filter(fn($a) => $a->schedule && $a->schedule->activity_date)
                ->groupBy(fn($a) => $a->schedule->activity_date)
                ->sortKeys()
                ->take(9);

            $weeklyTrend = [];
            $weekNum = 1;
            foreach ($groupedByDate as $date => $atts) {
                $totalWeek = $atts->count();
                $hadirWeek = $atts->where('status', 'HADIR')->count();
                $rate = $totalWeek > 0 ? round(($hadirWeek / $totalWeek) * 100, 1) : 0;
                $weeklyTrend[] = [
                    'week' => 'M' . $weekNum,
                    'date' => $date,
                    'rate' => $rate,
                    'pending' => false,
                ];
                $weekNum++;
            }

            $recordedWeeksCount = count($weeklyTrend);
            while (count($weeklyTrend) < 9) {
                $weeklyTrend[] = [
                    'week' => 'M' . $weekNum,
                    'date' => null,
                    'rate' => 0,
                    'pending' => true,
                ];
                $weekNum++;
            }

            // Mark latest recorded week as active
            if ($recordedWeeksCount > 0) {
                $weeklyTrend[$recordedWeeksCount - 1]['active'] = true;
            }

            $recentWeekDelta = null;
            if ($recordedWeeksCount >= 2) {
                $prevRate = $weeklyTrend[$recordedWeeksCount - 2]['rate'];
                $currRate = $weeklyTrend[$recordedWeeksCount - 1]['rate'];
                $recentWeekDelta = round($currRate - $prevRate, 1);
            }

            $now = now();
            $isGenap = $now->month <= 6;
            $startYear = $isGenap ? $now->year - 1 : $now->year;
            $semesterLabel = ($isGenap ? 'Semester Genap ' : 'Semester Ganjil ')
                . substr((string) $startYear, -2) . '/' . substr((string) ($startYear + 1), -2);

            return view('dashboard.ps', [
                'myRayons' => $myRayons,
                'totalStudents' => $totalRayonStudents,
                'attendanceRate' => $attendanceRate,
                'zeroAlpaCount' => $zeroAlpaCount,
                'actionNeededCount' => $actionNeededCount,
                'alpaCases' => $alpaCases->take(10)->values(),
                'rayonSchedules' => $rayonSchedules,
                'weeklyTrend' => $weeklyTrend,
                'studentsList' => $students->map(fn($s) => [
                    'id' => $s->id,
                    'nis' => $s->nis,
                    'name' => $s->name,
                    'rayon' => $s->rayon?->name ?? '-',
                ])->values(),
                'rayonStats' => [
                    'recordedWeeks' => $recordedWeeksCount,
                    'totalWeeks' => 9,
                    'cumulativeHadir' => $hadirCount,
                    'totalIzinSakitDispen' => $izinSakitDispenCount,
                    'totalAlpa' => $actionNeededCount,
                    'recentWeekDelta' => $recentWeekDelta,
                    'semesterLabel' => $semesterLabel,
                ],
            ]);
        }

        return response()->view('errors.403', [
            'userRole' => $user->role?->name ?? 'Tidak Diketahui',
            'requiredRoles' => ['Administrator', 'Kesiswaan', 'Instruktur', 'Pembimbing Siswa'],
            'attemptedUrl' => 'dashboard',
            'dashboardUrl' => '/',
            'message' => 'Peran akun Anda belum memiliki halaman dashboard khusus. Hubungi Administrator Kesiswaan.',
        ], 403);
    }
}
