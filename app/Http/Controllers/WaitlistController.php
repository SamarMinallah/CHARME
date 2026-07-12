<?php

namespace App\Http\Controllers;

use App\Models\Waitlist;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class WaitlistController extends Controller
{
    public function index()
    {
        $waitlists = Waitlist::with('service', 'staff')
            ->latest()
            ->get();

        return view(
            'Admin.waitlist.index',
            compact('waitlists')
        );
    }

    public function store(Request $request)
    {
        Waitlist::create([

        'customer_name' => $request->customer_name,

        'customer_email' => $request->customer_email,

        'customer_phone' => $request->customer_phone,

        'service_id' => $request->service_id,

        'staff_id' => $request->staff_id,

        'preferred_date' => $request->preferred_date,

        'status' => 'waiting',

        'token' => Str::random(40),

    ]);

        return response()->json([
            'success' => true,

        ]);
    }
}
