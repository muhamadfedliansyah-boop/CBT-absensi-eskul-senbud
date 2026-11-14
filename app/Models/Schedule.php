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
}

