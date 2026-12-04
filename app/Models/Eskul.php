<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eskul extends Model
{
    public $timestamps = false;

    public const DAY_NAMES = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'instruktur_id',
        'day_of_week',
        'start_time',
        'end_time',
        'location',
    ];

    protected $appends = ['day_name'];

    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instruktur_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_eskuls', 'eskul_id', 'student_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'eskul_id');
    }

    public function sanggas(): HasMany
    {
        return $this->hasMany(Sangga::class, 'eskul_id');
    }

    public function getDayNameAttribute(): string
    {
        return self::DAY_NAMES[(int) $this->day_of_week] ?? 'Belum diatur';
    }

    public static function parseDayNumber(string|int|null $value): ?int
    {
        if (is_numeric($value)) {
            $num = (int) $value;
            return ($num >= 1 && $num <= 7) ? $num : null;
        }
        $clean = strtolower(trim((string) $value));
        $map = [
            'senin' => 1, 'monday' => 1, 'mon' => 1,
            'selasa' => 2, 'tuesday' => 2, 'tue' => 2,
            'rabu' => 3, 'wednesday' => 3, 'wed' => 3,
            'kamis' => 4, 'thursday' => 4, 'thu' => 4,
            'jumat' => 5, "jum'at" => 5, 'friday' => 5, 'fri' => 5,
            'sabtu' => 6, 'saturday' => 6, 'sat' => 6,
            'minggu' => 7, 'ahad' => 7, 'sunday' => 7, 'sun' => 7,
        ];
        return $map[$clean] ?? null;
    }

    /**
     * Cek apakah saat ini berada pada hari rutin eskul dan dalam rentang jam kegiatan (+30 menit toleransi).
     */
    public function isWithinActiveWindow(?Carbon $now = null): bool
    {
        if (!$this->day_of_week || !$this->start_time || !$this->end_time) {
            return false;
        }

        $now = ($now ?? Carbon::now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');

        if ((int) $now->dayOfWeekIso !== (int) $this->day_of_week) {
            return false;
        }

        $todayStr = $now->toDateString();
        $startStr = substr((string) $this->start_time, 0, 5);
        $endStr = substr((string) $this->end_time, 0, 5);

        $windowStart = Carbon::createFromFormat('Y-m-d H:i', $todayStr . ' ' . $startStr, 'Asia/Jakarta');
        $windowEnd = Carbon::createFromFormat('Y-m-d H:i', $todayStr . ' ' . $endStr, 'Asia/Jakarta')->addMinutes(30);

        return $now->betweenIncluded($windowStart, $windowEnd);
    }

    /**
     * Label jendela waktu aktif untuk ditampilkan di UI.
     */
    public function activeWindowLabel(): string
    {
        if (!$this->day_of_week || !$this->start_time || !$this->end_time) {
            return 'Jadwal mingguan belum diatur Admin';
        }
        $startStr = substr((string) $this->start_time, 0, 5);
        $endWithGrace = Carbon::createFromFormat('H:i', substr((string) $this->end_time, 0, 5), 'Asia/Jakarta')
            ->addMinutes(30)
            ->format('H:i');
        return $this->day_name . ', ' . $startStr . ' - ' . substr((string) $this->end_time, 0, 5) . ' WIB (Toleransi s/d ' . $endWithGrace . ')';
    }

    /**
     * Pastikan sesi tanggal hari ini tersedia otomatis jika hari ini cocok dengan jadwal mingguan eskul.
     */
    public function ensureTodaySchedule(?Carbon $now = null): ?Schedule
    {
        if (!$this->day_of_week) {
            return null;
        }

        $now = ($now ?? Carbon::now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');
        if ((int) $now->dayOfWeekIso !== (int) $this->day_of_week) {
            return null;
        }

        $schedule = $this->ensureScheduleForDate($now->toDateString());
        return $schedule;
    }

    /**
     * Buat atau ambil sesi Schedule untuk tanggal tertentu, lalu terapkan patokan awal Kesiswaan bila ada.
     */
    public function ensureScheduleForDate(string $activityDate): Schedule
    {
        $schedule = Schedule::firstOrCreate(
            [
                'eskul_id' => $this->id,
                'activity_date' => $activityDate,
            ],
            [
                'start_time' => $this->start_time ?: '15:00:00',
                'end_time' => $this->end_time ?: '17:00:00',
                'location' => $this->location ?: 'Ruang Reguler',
            ]
        );

        KesiswaanAttendance::applyBaselinesForSchedule($schedule);

        return $schedule;
    }

    /**
     * Cek apakah jadwal rutin mingguan dua cabang eskul bentrok (hari sama & jam beririsan).
     */
    public static function isWeeklyOverlapping(self $a, self $b): bool
    {
        if (!$a->day_of_week || !$b->day_of_week) {
            return false;
        }
        if ((int) $a->day_of_week !== (int) $b->day_of_week) {
            return false;
        }

        $startA = $a->start_time ? substr((string) $a->start_time, 0, 5) : null;
        $endA = $a->end_time ? substr((string) $a->end_time, 0, 5) : null;
        $startB = $b->start_time ? substr((string) $b->start_time, 0, 5) : null;
        $endB = $b->end_time ? substr((string) $b->end_time, 0, 5) : null;

        if (!$startA || !$endA || !$startB || !$endB) {
            return true;
        }

        return $startA < $endB && $startB < $endA;
    }

    /**
     * Deteksi seluruh siswa yang jadwal rutin mingguan eskul/senbudnya saling beririsan.
     *
     * @return list<array<string, mixed>>
     */
    public static function detectStudentClashes(): array
    {
        $clashes = [];
        $students = Student::has('eskuls', '>=', 2)
            ->with(['rayon', 'eskuls'])
            ->get();

        foreach ($students as $student) {
            $eskuls = $student->eskuls->values();
            $clashesByDay = [];

            for ($i = 0; $i < $eskuls->count(); $i++) {
                for ($j = $i + 1; $j < $eskuls->count(); $j++) {
                    $a = $eskuls[$i];
                    $b = $eskuls[$j];
                    if ($a->id !== $b->id && self::isWeeklyOverlapping($a, $b)) {
                        $day = (int) $a->day_of_week;
                        if (!isset($clashesByDay[$day])) {
                            $clashesByDay[$day] = [];
                        }
                        foreach ([$a, $b] as $item) {
                            $clashesByDay[$day][$item->id] = [
                                'eskul_name' => $item->name,
                                'time' => ($item->start_time ? substr((string) $item->start_time, 0, 5) : '-')
                                    . ' - ' . ($item->end_time ? substr((string) $item->end_time, 0, 5) : '-'),
                                'location' => $item->location ?: '-',
                            ];
                        }
                    }
                }
            }

            foreach ($clashesByDay as $dayNum => $eskulMap) {
                if (count($eskulMap) > 1) {
                    $dayLabel = 'Setiap Hari ' . (self::DAY_NAMES[$dayNum] ?? '-');
                    $clashes[] = [
                        'student_id' => $student->id,
                        'student_name' => $student->name,
                        'student_nis' => $student->nis,
                        'rayon' => $student->rayon ? $student->rayon->name : '-',
                        'date' => $dayLabel,
                        'raw_date' => (string) $dayNum,
                        'conflicting_eskuls' => array_values($eskulMap),
                    ];
                }
            }
        }

        return $clashes;
    }
}
