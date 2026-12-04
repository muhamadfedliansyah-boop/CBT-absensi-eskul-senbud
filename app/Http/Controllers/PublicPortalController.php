<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Eskul;
use App\Models\Rayon;
use App\Models\Sangga;
use App\Models\SanggaScheduleRoom;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    public function index()
    {
        // 1. Ekstrakurikuler Data with Instructors & Schedules
        $eskuls = Eskul::with(['instruktur', 'schedules' => function ($q) {
            $q->orderBy('activity_date', 'asc')
              ->with('sanggaRooms.sangga')
              ->withCount([
                  'attendances',
                  'attendances as hadir_count' => fn($aq) => $aq->where('status', 'HADIR'),
              ]);
        }, 'students'])->get();

        $typeLabelMap = [
            'PRAMUKA' => 'Pramuka Wajib',
            'SENBUD' => 'Seni Budaya',
            'PRODUKTIF' => 'Bidang Keahlian',
            'ESKUL' => 'Pengembangan Minat',
        ];

        // Map display metadata from actual DB records for each eskul
        $eskulsList = $eskuls->map(function ($eskul) use ($typeLabelMap) {
            $category = match ($eskul->type) {
                'PRAMUKA' => 'Pramuka',
                'SENBUD' => 'Seni Budaya',
                default => match (true) {
                    str_contains(strtolower($eskul->name), 'basket') || str_contains(strtolower($eskul->name), 'futsal') || str_contains(strtolower($eskul->name), 'badminton') || str_contains(strtolower($eskul->name), 'paskibra') || str_contains(strtolower($eskul->name), 'pmr') => 'Olahraga',
                    str_contains(strtolower($eskul->name), 'robot') || str_contains(strtolower($eskul->name), 'koding') || str_contains(strtolower($eskul->name), 'kir') || str_contains(strtolower($eskul->name), 'desain') => 'Sains & IT',
                    str_contains(strtolower($eskul->name), 'debate') || str_contains(strtolower($eskul->name), 'bahasa') || str_contains(strtolower($eskul->name), 'japanese') => 'Bahasa',
                    default => 'Olahraga',
                }
            };

            $subCategory = $typeLabelMap[$eskul->type] ?? 'Ekstrakurikuler';

            $schedules = $eskul->schedules;
            $primarySchedule = $schedules->last() ?? $schedules->first();

            $day = $eskul->day_of_week
                ? 'Setiap ' . $eskul->day_name
                : ($primarySchedule
                    ? Carbon::parse($primarySchedule->activity_date)->locale('id')->translatedFormat('l')
                    : 'Belum dijadwalkan');
            $rawStart = $eskul->start_time ?: $primarySchedule?->start_time;
            $rawEnd = $eskul->end_time ?: $primarySchedule?->end_time;
            $time = ($rawStart && $rawEnd)
                ? substr((string) $rawStart, 0, 5) . ' - ' . substr((string) $rawEnd, 0, 5) . ' WIB'
                : '-';
            $locationName = $eskul->location
                ?: ($primarySchedule && $primarySchedule->location ? $primarySchedule->location : 'Belum ditentukan');

            $instrukturName = $eskul->instruktur ? $eskul->instruktur->name : 'Belum ditetapkan';
            $nameParts = preg_split('/\s+/', trim(str_replace(['Coach ', 'Ibu ', 'Pak ', 'Kak '], '', $instrukturName)));
            $initials = count($nameParts) >= 2
                ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
                : strtoupper(substr($instrukturName, 0, 2));

            $weeklyPercentages = [];
            $recordedRates = [];
            foreach ($schedules->take(9) as $sch) {
                $totalAtt = (int) $sch->attendances_count;
                if ($totalAtt > 0) {
                    $pct = (int) round(($sch->hadir_count / $totalAtt) * 100);
                    $weeklyPercentages[] = $pct;
                    $recordedRates[] = $pct;
                } else {
                    $weeklyPercentages[] = 0;
                }
            }

            $avgPct = count($recordedRates) > 0 ? (int) round(array_sum($recordedRates) / count($recordedRates)) : 0;
            $predikat = count($recordedRates) === 0
                ? 'Belum Ada Data'
                : match (true) {
                    $avgPct >= 92 => 'Teladan',
                    $avgPct >= 86 => 'Sangat Baik',
                    default => 'Aktif',
                };

            return [
                'id' => $eskul->id,
                'name' => $eskul->name,
                'type' => $eskul->type,
                'category' => $category,
                'sub_category' => $subCategory,
                'day' => $day,
                'time' => $time,
                'location_name' => $locationName,
                'location_sub' => $eskul->type,
                'instruktur_name' => $instrukturName,
                'instruktur_role' => 'Instruktur ' . ($typeLabelMap[$eskul->type] ?? 'Eskul'),
                'instruktur_initials' => $initials,
                'total_students' => $eskul->students->count(),
                'weekly_attendance' => $weeklyPercentages,
                'avg_attendance' => $avgPct,
                'status_predikat' => $predikat,
                'schedules' => $schedules->map(function ($s, $sIdx) {
                    return [
                        'id' => $s->id,
                        'week' => 'M' . ($sIdx + 1),
                        'date' => Carbon::parse($s->activity_date)->translatedFormat('d F Y'),
                        'raw_date' => $s->activity_date,
                        'time' => substr((string) $s->start_time, 0, 5) . ' - ' . substr((string) $s->end_time, 0, 5) . ' WIB',
                        'location' => $s->location,
                        'material' => $s->material_text,
                        'rooms' => $s->sanggaRooms->map(function ($sr) {
                            return [
                                'sangga' => $sr->sangga ? $sr->sangga->name : 'Sangga',
                                'room' => $sr->room_name,
                            ];
                        }),
                    ];
                }),
            ];
        });

        // 2. Global Statistics from real DB
        $totalStudents = Student::count();
        $totalEskuls = $eskuls->count();
        $topEskul = $eskulsList->sortByDesc('total_students')->first()['name'] ?? '-';

        // 3. Weekly Trend Data (M1 - M9) — computed from real attendance data
        //
        // Strategy: rank all schedules globally by activity_date (ascending),
        // assign each a "meeting number" (1–9), then for each slot aggregate
        // attendance records across ALL eskuls that held a session in that slot
        // and compute the overall hadir-percentage.
        //
        // Fallback labels (used when no material_text is available):
        $fallbackTitles = [
            'M1' => 'Orientasi',
            'M2' => 'Dasar 1',
            'M3' => 'Dasar 2',
            'M4' => 'Pra UTS',
            'M5' => 'Kajian Teknis',
            'M6' => 'Simulasi',
            'M7' => 'Pengayaan',
            'M8' => 'Gladi Karya',
            'M9' => 'Evaluasi',
        ];

        // Load all schedules ordered by date, eager-load attendance counts
        $allSchedules = Schedule::withCount([
            'attendances',
            'attendances as hadir_count' => function ($q) {
                $q->where('status', 'HADIR');
            },
        ])->orderBy('activity_date', 'asc')->get();

        // Group schedules by their sequential date rank (1st unique date = slot 1, etc.)
        // We use the per-eskul session index: for each eskul, its nth schedule = slot n.
        // Aggregate all eskul-slot-n sessions together for the global bar chart.
        $eskulSlots = []; // [eskul_id => session_index]
        $slotData   = []; // [slot_index => ['total' => N, 'hadir' => N, 'material' => str]]

        foreach ($allSchedules as $sch) {
            $eskulId = $sch->eskul_id;
            if (!isset($eskulSlots[$eskulId])) {
                $eskulSlots[$eskulId] = 0;
            }
            $slotIdx = $eskulSlots[$eskulId]; // 0-based
            $eskulSlots[$eskulId]++;

            if ($slotIdx >= 9) {
                continue; // only track up to 9 sessions per eskul
            }

            if (!isset($slotData[$slotIdx])) {
                $slotData[$slotIdx] = ['total' => 0, 'hadir' => 0, 'material' => null];
            }

            $slotData[$slotIdx]['total'] += $sch->attendances_count;
            $slotData[$slotIdx]['hadir'] += $sch->hadir_count;

            // Use first non-empty material_text found for this slot as the title
            if (empty($slotData[$slotIdx]['material']) && !empty($sch->material_text)) {
                $slotData[$slotIdx]['material'] = $sch->material_text;
            }
        }

        $weeklyTrend = [];
        $totalHadirAll = 0;
        $totalAttAll   = 0;

        for ($i = 0; $i < 9; $i++) {
            $label = 'M' . ($i + 1);
            $key   = $label;

            if (isset($slotData[$i]) && $slotData[$i]['total'] > 0) {
                // Real data available for this slot
                $pct   = (int) round(($slotData[$i]['hadir'] / $slotData[$i]['total']) * 100);
                $title = !empty($slotData[$i]['material'])
                    ? mb_substr($slotData[$i]['material'], 0, 14)
                    : ($fallbackTitles[$key] ?? $label);
                $totalHadirAll += $slotData[$i]['hadir'];
                $totalAttAll   += $slotData[$i]['total'];
            } else {
                // No attendance data yet for this slot — show as pending/empty
                $pct   = 0;
                $title = $fallbackTitles[$key] ?? $label;
            }

            $weeklyTrend[] = [
                'week'    => $label,
                'pct'     => $pct,
                'title'   => $title,
                'pending' => !isset($slotData[$i]) || $slotData[$i]['total'] === 0,
            ];
        }

        // Global average: computed from real data; fallback to 0 if no records yet
        $globalAvg = $totalAttAll > 0
            ? round(($totalHadirAll / $totalAttAll) * 100, 1)
            : 0;

        $recordedSchedulesCount = $allSchedules->where('attendances_count', '>', 0)->count();
        $totalSchedulesCount = $allSchedules->count();
        $meetingsProgress = "{$recordedSchedulesCount} / {$totalSchedulesCount} Sesi";

        // 4. Room schedules for the upcoming dates
        $upcomingSchedules = Schedule::with(['eskul', 'sanggaRooms.sangga'])
            ->orderBy('activity_date', 'asc')
            ->take(15)
            ->get();

        return view('welcome', compact(
            'eskulsList',
            'globalAvg',
            'totalStudents',
            'totalEskuls',
            'meetingsProgress',
            'topEskul',
            'weeklyTrend',
            'upcomingSchedules'
        ));
    }

    /**
     * API for Instant Student Attendance Lookup without Login
     */
    public function cekPresensi(Request $request)
    {
        $query = trim($request->get('q', ''));
        if (empty($query)) {
            return response()->json(['success' => false, 'message' => 'Masukkan NIS atau Nama Siswa']);
        }

        $students = Student::with(['rayon', 'eskuls', 'attendances.schedule.eskul'])
            ->where('nis', 'LIKE', "%{$query}%")
            ->orWhere('name', 'LIKE', "%{$query}%")
            ->take(5)
            ->get();

        if ($students->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa dengan NIS atau Nama "' . $query . '" tidak ditemukan.',
            ]);
        }

        $result = $students->map(function ($st) {
            $attendances = $st->attendances;
            $total = $attendances->count();
            $hadir = $attendances->where('status', 'HADIR')->count();
            $sakit = $attendances->where('status', 'SAKIT')->count();
            $izin = $attendances->where('status', 'IZIN')->count();
            $alpa = $attendances->where('status', 'ALPA')->count();
            $dispen = $attendances->where('status', 'DISPEN')->count();

            $percentage = $total > 0 ? round(($hadir / $total) * 100) : 100;

            return [
                'nis' => $st->nis,
                'name' => $st->name,
                'rayon' => $st->rayon ? $st->rayon->name : '-',
                'eskuls' => $st->eskuls->pluck('name'),
                'total_pertemuan' => $total,
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpa' => $alpa,
                'dispen' => $dispen,
                'percentage' => $percentage,
                'history' => $attendances->map(function ($att) {
                    return [
                        'date' => $att->schedule ? Carbon::parse($att->schedule->activity_date)->translatedFormat('d M Y') : '-',
                        'eskul' => $att->schedule && $att->schedule->eskul ? $att->schedule->eskul->name : '-',
                        'status' => $att->status,
                        'notes' => $att->notes ?? '-',
                    ];
                }),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * API for Detailed Eskul & Room Schedule
     */
    public function getEskulDetail($id)
    {
        $eskul = Eskul::with(['instruktur', 'schedules.sanggaRooms.sangga', 'students.rayon', 'sanggas.members'])->find($id);

        if (!$eskul) {
            return response()->json(['success' => false, 'message' => 'Eskul tidak ditemukan']);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $eskul->id,
                'name' => $eskul->name,
                'type' => $eskul->type,
                'instruktur' => $eskul->instruktur ? $eskul->instruktur->name : '-',
                'weekly_day' => $eskul->day_name,
                'total_members' => $eskul->students->count(),
                'schedules' => $eskul->schedules->map(function ($s, $idx) use ($eskul) {
                    return [
                        'week' => 'Pekan ' . ($idx + 1),
                        'day' => $eskul->day_name ?? Carbon::parse($s->activity_date)->translatedFormat('l'),
                        'date' => Carbon::parse($s->activity_date)->translatedFormat('d F Y'),
                        'time' => substr($s->start_time, 0, 5) . ' - ' . substr($s->end_time, 0, 5) . ' WIB',
                        'location' => $s->location,
                        'material' => $s->material_text,
                        'rooms' => $s->sanggaRooms->map(function ($sr) {
                            return [
                                'sangga' => $sr->sangga ? $sr->sangga->name : 'Sangga',
                                'room' => $sr->room_name,
                            ];
                        }),
                    ];
                }),
                'sanggas' => $eskul->sanggas->map(function ($sg) {
                    return [
                        'name' => $sg->name,
                        'pic' => $sg->picStudent ? $sg->picStudent->name : '-',
                        'members_count' => $sg->members->count(),
                    ];
                }),
            ],
        ]);
    }

    /**
     * Halaman Publik Kehadiran Eskul, Senbud, Produktif & Pramuka (dapat diakses tanpa login, termasuk filter per Rayon/PS).
     */
    public function kehadiran(Request $request)
    {
        $typeFilter = strtoupper((string) $request->get('type', 'ALL'));
        $eskulFilter = $request->get('eskul_id');
        $rayonFilter = $request->get('rayon_id');
        $dateFilter = $request->get('date');
        $statusFilter = $request->get('status');
        $search = trim((string) $request->get('search', ''));

        $query = Attendance::with(['student.rayon.pembimbingSiswa', 'schedule.eskul.instruktur']);

        if (in_array($typeFilter, ['ESKUL', 'SENBUD', 'PRODUKTIF', 'PRAMUKA'], true)) {
            $query->whereHas('schedule.eskul', fn($q) => $q->where('type', $typeFilter));
        }
        if (!empty($eskulFilter)) {
            $query->whereHas('schedule', fn($q) => $q->where('eskul_id', $eskulFilter));
        }
        if (!empty($rayonFilter)) {
            $query->whereHas('student', fn($q) => $q->where('rayon_id', $rayonFilter));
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

        $statsClone = clone $query;
        $matched = $statsClone->get();
        $total = $matched->count();
        $hadir = $matched->where('status', 'HADIR')->count();
        $stats = [
            'total' => $total,
            'hadir' => $hadir,
            'sakit' => $matched->where('status', 'SAKIT')->count(),
            'izin' => $matched->where('status', 'IZIN')->count(),
            'alpa' => $matched->where('status', 'ALPA')->count(),
            'dispen' => $matched->where('status', 'DISPEN')->count(),
            'pct' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0,
        ];

        $attendances = $query->orderByDesc('id')->paginate(10)->withQueryString();

        $sessionsSummary = Schedule::with('eskul.instruktur')
            ->withCount([
                'attendances',
                'attendances as hadir_count' => fn($q) => $q->where('status', 'HADIR'),
                'attendances as alpa_count' => fn($q) => $q->where('status', 'ALPA'),
            ])
            ->when(in_array($typeFilter, ['ESKUL', 'SENBUD', 'PRODUKTIF', 'PRAMUKA'], true), function ($q) use ($typeFilter) {
                $q->whereHas('eskul', fn($eq) => $eq->where('type', $typeFilter));
            })
            ->when(!empty($eskulFilter), fn($q) => $q->where('eskul_id', $eskulFilter))
            ->when(!empty($dateFilter), fn($q) => $q->whereDate('activity_date', $dateFilter))
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->take(12)
            ->get();

        $eskuls = Eskul::orderBy('name')->get();
        $rayons = Rayon::with('pembimbingSiswa')->orderBy('name')->get();

        return view('public.kehadiran', compact(
            'attendances',
            'sessionsSummary',
            'stats',
            'eskuls',
            'rayons',
            'typeFilter',
            'eskulFilter',
            'rayonFilter',
            'dateFilter',
            'statusFilter',
            'search'
        ));
    }
}
