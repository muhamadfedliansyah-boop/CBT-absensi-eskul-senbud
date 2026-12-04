<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'schedule_id',
        'student_id',
        'status',
        'source',
        'initial_status',
        'is_overridden',
        'recorded_by',
        'dispensasi_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_overridden' => 'boolean',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function dispensasiBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispensasi_by');
    }
}

