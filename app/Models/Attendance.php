<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'attendances';

    protected $guarded = ['id'];

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }
}
