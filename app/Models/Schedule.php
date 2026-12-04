<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'eskul_id',
        'activity_date',
        'start_time',
        'end_time',
        'location',
        'material_text',
        'photo_url',
    ];

    public function eskul(): BelongsTo
    {
        return $this->belongsTo(Eskul::class, 'eskul_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'schedule_id');
    }

    public function sanggaRooms(): HasMany
    {
        return $this->hasMany(SanggaScheduleRoom::class, 'schedule_id');
    }

    /**
     * Cek apakah sesi ini sedang aktif dibuka untuk Instruktur (hari/tanggal hari ini & dalam jam kegiatan + 30 menit).
     */
    public function isActiveForInstructor(?Carbon $now = null): bool
    {
        $now = ($now ?? Carbon::now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');

        if ((string) $this->activity_date !== $now->toDateString()) {
            return false;
        }

        $eskul = $this->relationLoaded('eskul') ? $this->eskul : $this->eskul()->first();
        if ($eskul && $eskul->day_of_week && (int) $eskul->day_of_week !== (int) $now->dayOfWeekIso) {
            return false;
        }

        $startRaw = $this->start_time ?: $eskul?->start_time;
        $endRaw = $this->end_time ?: $eskul?->end_time;
        if (!$startRaw || !$endRaw) {
            return false;
        }

        $todayStr = $now->toDateString();
        $windowStart = Carbon::createFromFormat('Y-m-d H:i', $todayStr . ' ' . substr((string) $startRaw, 0, 5), 'Asia/Jakarta');
        $windowEnd = Carbon::createFromFormat('Y-m-d H:i', $todayStr . ' ' . substr((string) $endRaw, 0, 5), 'Asia/Jakarta')->addMinutes(30);

        return $now->betweenIncluded($windowStart, $windowEnd);
    }

    /**
     * Cek apakah dua jadwal berada di tanggal yang sama dan jamnya bertabrakan.
     */
    public static function isTimeOverlapping(self $a, self $b): bool
    {
        if ($a->activity_date !== $b->activity_date) {
            return false;
        }

        $startA = $a->start_time ? substr((string) $a->start_time, 0, 5) : null;
        $endA = $a->end_time ? substr((string) $a->end_time, 0, 5) : null;
        $startB = $b->start_time ? substr((string) $b->start_time, 0, 5) : null;
        $endB = $b->end_time ? substr((string) $b->end_time, 0, 5) : null;

        // Jika salah satu jadwal tidak memiliki jam lengkap, fallback ke tanggal sama
        if (!$startA || !$endA || !$startB || !$endB) {
            return true;
        }

        return $startA < $endB && $startB < $endA;
    }
}
