<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Waitlist extends Model
{
     protected $fillable = [

        'service_id',

        'staff_id',

        'customer_name',

        'customer_email',

        'customer_phone',

        'preferred_date',

        'status',

        'offer_expires_at',
        'token'

    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
