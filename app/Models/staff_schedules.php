<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class staff_schedules extends Model
{
    protected $fillable = [
    'staff_id',
    'day',
    'start_time',
    'end_time',
    'is_off',
];
public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
