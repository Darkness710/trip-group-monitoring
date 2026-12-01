<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class todo extends Model
{
    protected $table = 'trip_activities';

    protected $fillable = [
        'grup_id',
        'activity_date',
        'activity_time',
        'activity',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(group::class, 'grup_id');
    }
}
