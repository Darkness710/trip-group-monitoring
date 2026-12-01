<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class group extends Model
{
    protected $table = 'grup';

    protected $fillable = [
        'group_name',
        'pax',
        'supervisor',
    ];

    public function activities(): HasMany
    {
        return $this->hasMany(todo::class, 'grup_id');
    }
}
