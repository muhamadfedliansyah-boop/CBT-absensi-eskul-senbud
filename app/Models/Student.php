<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nis',
        'name',
        'rayon_id',
    ];

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class, 'rayon_id');
    }

    public function eskuls(): BelongsToMany
    {
        return $this->belongsToMany(Eskul::class, 'student_eskuls', 'student_id', 'eskul_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function sanggas(): BelongsToMany
    {
        return $this->belongsToMany(Sangga::class, 'sangga_members', 'student_id', 'sangga_id');
    }
}

