<?php

namespace App\Models;
use App\Models\staff_schedules;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staffs';

    protected $fillable = [

    'name',
    'email',
    'phone',
    'position',
    'image',
    'bio',
    'status'

];
public function schedules()
{
    return $this->hasMany(staff_schedules::class);
}
public function vacations()
{
    return $this->hasMany(StaffVacation::class);
}


public function services()
{
    return $this->belongsToMany(
        Service::class,
        'service_staffs'
    );
}

public function appointments()
{
    return $this->hasMany(
        Appointment::class
    );

}

public function waitlists()
{
    return $this->hasMany(Waitlist::class);
}

}
