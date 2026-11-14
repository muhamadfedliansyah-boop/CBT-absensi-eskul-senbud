<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = ['name', 'ps_id'];

    public function pembimbingSiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ps_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'rayon_id');
    }
}

