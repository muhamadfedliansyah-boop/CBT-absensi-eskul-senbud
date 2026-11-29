<?php

declare(strict_types=1);

namespace App\Models;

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

