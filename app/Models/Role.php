<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = ['name'];

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'role_id');
    }
}

