<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eskul extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'instruktur_id',
    ];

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
}

