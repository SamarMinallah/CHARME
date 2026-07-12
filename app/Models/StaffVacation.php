<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffVacation extends Model
{
        protected $table = 'staff_vacations';
     protected $fillable = [
        'staff_id',
        'start_date',
        'end_date',
        'reason',
        'status'
    ];



    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
