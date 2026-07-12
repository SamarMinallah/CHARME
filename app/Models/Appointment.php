<?php

namespace App\Models;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [

    'service_id',

    'staff_id',

    'customer_name',

    'customer_email',

    'customer_phone',

    'appointment_date',

    'appointment_start',

    'appointment_end',

    'service_price',

    'deposit_amount',

    'payment_status',

    'status',

    'notes'

];

    public function service()
    {
        return $this->belongsTo(
            Service::class
        );
    }

    public function staff()
    {
        return $this->belongsTo(
            Staff::class
        );
    }


protected static function boot()
{
    parent::boot();

    static::creating(function ($appointment) {

        if (empty($appointment->uuid)) {
            $appointment->uuid = (string) Str::uuid();
        }

    });
}
}
