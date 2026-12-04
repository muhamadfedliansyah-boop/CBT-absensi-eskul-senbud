<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KesiswaanAttendance extends Model
{
    protected $table = 'kesiswaan_attendances';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'activity_date',
        'eskul_id',
        'scope_key',
        'status',
        'notes',
        'input_by',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function eskul(): BelongsTo
    {
        return $this->belongsTo(Eskul::class, 'eskul_id');
    }

    public function inputBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'input_by');
    }

    /**
     * Terapkan patokan awal kehadiran Kesiswaan ke jadwal Eskul/Senbud siswa pada tanggal tsb.
     * - Jika `eskul_id` ditentukan, terapkan ke cabang tsb.
     * - Jika `eskul_id` kosong (default dari input/import Kesiswaan), sistem menentukan cabang eskul/senbud
     *   yang diikuti siswa yang aktif pada hari tanggal tsb (atau seluruh cabang siswa jika `$applyAllIfDayMismatch` = true
     *   atau belum ada yang diset harinya).
     *
     * @return list<Eskul> Daftar cabang eskul/senbud yang berhasil disinkronkan
     */
    public function syncToStudentSchedules(bool $applyAllIfDayMismatch = true): array
    {
        $student = $this->student()->with('eskuls')->first();
        if (!$student) {
            return [];
        }

        $dateStr = Carbon::parse($this->activity_date)->toDateString();
        $dayIso = Carbon::parse($dateStr, 'Asia/Jakarta')->dayOfWeekIso;

        if ($this->eskul_id) {
            $targetEskuls = Eskul::where('id', $this->eskul_id)->get();
        } else {
            $enrolledEskuls = $student->eskuls;
            if ($enrolledEskuls->isEmpty()) {
                return [];
            }

            $enrolledIds = $enrolledEskuls->pluck('id');
            $scheduledOnDateIds = Schedule::whereIn('eskul_id', $enrolledIds)
                ->whereDate('activity_date', $dateStr)
                ->pluck('eskul_id')
                ->all();

            // Prioritas 1: cabang siswa yang memang terjadwal pada hari/tanggal tsb
            $matched = $enrolledEskuls->filter(function (Eskul $eskul) use ($dayIso, $scheduledOnDateIds) {
                return in_array($eskul->id, $scheduledOnDateIds, true)
                    || (int) $eskul->day_of_week === $dayIso;
            });

            // Fallback: jika belum ada jadwal hari tsb dan flag aktif, terapkan ke seluruh cabang yang diikuti siswa
            if ($matched->isEmpty() && $applyAllIfDayMismatch) {
                $matched = $enrolledEskuls;
            }

            $targetEskuls = $matched;
        }

        $synced = [];
        foreach ($targetEskuls as $eskul) {
            $schedule = Schedule::firstOrCreate(
                [
                    'eskul_id' => $eskul->id,
                    'activity_date' => $dateStr,
                ],
                [
                    'start_time' => $eskul->start_time ?: '15:00:00',
                    'end_time' => $eskul->end_time ?: '17:00:00',
                    'location' => $eskul->location ?: 'Ruang Reguler',
                ]
            );

            self::upsertBaselineIntoSchedule($schedule, $this);
            $synced[] = $eskul;
        }

        return $synced;
    }

    /**
     * Terapkan seluruh patokan Kesiswaan yang cocok ke sebuah Schedule (dipanggil saat sesi dibuat/dibuka).
     */
    public static function applyBaselinesForSchedule(Schedule $schedule): void
    {
        $eskul = $schedule->eskul ?? Eskul::find($schedule->eskul_id);
        if (!$eskul) {
            return;
        }

        $studentIds = $eskul->students()->pluck('students.id');
        if ($studentIds->isEmpty()) {
            return;
        }

        $dateStr = Carbon::parse($schedule->activity_date)->toDateString();

        // Ambil baseline spesifik cabang dan baseline global (eskul_id = null); yang spesifik menang
        $baselines = self::whereDate('activity_date', $dateStr)
            ->whereIn('student_id', $studentIds)
            ->where(function ($q) use ($eskul) {
                $q->whereNull('eskul_id')->orWhere('eskul_id', $eskul->id);
            })
            ->orderByRaw('CASE WHEN eskul_id IS NOT NULL THEN 1 ELSE 0 END ASC')
            ->get()
            ->keyBy('student_id');

        foreach ($baselines as $baseline) {
            self::upsertBaselineIntoSchedule($schedule, $baseline);
        }
    }

    /**
     * Tulis/update patokan Kesiswaan ke tabel attendances untuk 1 jadwal tanpa menimpa absen yang sudah diubah ulang.
     */
    public static function upsertBaselineIntoSchedule(Schedule $schedule, self $baseline): void
    {
        $existing = Attendance::where('schedule_id', $schedule->id)
            ->where('student_id', $baseline->student_id)
            ->first();

        if ($existing) {
            $update = [
                'initial_status' => $baseline->status,
            ];
            if (!$existing->is_overridden && $existing->source === 'KESISWAAN') {
                $update['status'] = $baseline->status;
                if ($baseline->notes !== null && $baseline->notes !== '') {
                    $update['notes'] = $baseline->notes;
                }
            }
            $existing->update($update);
            return;
        }

        Attendance::create([
            'schedule_id' => $schedule->id,
            'student_id' => $baseline->student_id,
            'status' => $baseline->status,
            'source' => 'KESISWAAN',
            'initial_status' => $baseline->status,
            'is_overridden' => false,
            'recorded_by' => $baseline->input_by,
            'notes' => $baseline->notes ?: 'Patokan awal Kesiswaan',
        ]);
    }
}
