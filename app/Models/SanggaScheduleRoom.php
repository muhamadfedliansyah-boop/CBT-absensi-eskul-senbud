<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SanggaScheduleRoom extends Model
{
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = ['schedule_id', 'sangga_id', 'room_name'];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function sangga(): BelongsTo
    {
        return $this->belongsTo(Sangga::class, 'sangga_id');
    }
}

