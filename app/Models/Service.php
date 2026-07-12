<?php

namespace App\Models;
use App\Models\Staff;
use App\Models\Appointment;

use Illuminate\Database\Eloquent\Model;


class Service extends Model
{
    protected $fillable = [

    'name',
    'slug',
    'description',
    'price',
    'duration',
    'category',
    'image',
    'featured',
    'status'

];
public function staffs()
{
    return $this->belongsToMany(
        Staff::class,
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
