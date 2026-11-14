<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sangga extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = ['name', 'eskul_id', 'pic_student_id'];

    public function eskul(): BelongsTo
    {
        return $this->belongsTo(Eskul::class, 'eskul_id');
    }

    public function picStudent(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'pic_student_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'sangga_members', 'sangga_id', 'student_id');
    }

    public function scheduleRooms(): HasMany
    {
        return $this->hasMany(SanggaScheduleRoom::class, 'sangga_id');
    }
}

