<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Waitlist;
use App\Mail\WaitlistSlotAvailable;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
  public function index()
{
    $appointments = Appointment::with([
        'service',
        'staff'
    ])
    ->orderBy('appointment_date')
    ->orderBy('appointment_start')
    ->get();

    $staffs = Staff::orderBy('name')->get();

    return view(
        'Admin.appointments.calender',
        compact(
            'appointments',
            'staffs'
        )
    );
}
public function events()
{
    return Appointment::with(['service','staff'])
        ->get()
        ->map(function ($appointment) {

            return [

                'id' => $appointment->id,

                'resourceId' => $appointment->staff_id,

                'title' => $appointment->customer_name,

                'start' => $appointment->appointment_date.'T'.$appointment->appointment_start,

                'end' => $appointment->appointment_date.'T'.$appointment->appointment_end,

                'backgroundColor' => '#B89B5E',

                'borderColor' => '#B89B5E',

                'textColor' => '#ffffff',

                'extendedProps' => [

    'service' => $appointment->service->name,

    'staff' => $appointment->staff->name,

    'phone' => $appointment->customer_phone,

    'email' => $appointment->customer_email,

    'deposit' => $appointment->payment_status,

    'status' => $appointment->status,

]

            ];

        });
}
public function resources()
{
    return Staff::select(
        'id',
        'name'
    )->get()->map(function($staff){

        return [

            'id'=>$staff->id,

            'title'=>$staff->name

        ];

    });
}
public function updateAppointment(Request $request)
{
    $appointment = Appointment::findOrFail($request->appointment_id);

    $appointment->staff_id = $request->staff_id;

    $appointment->status = $request->status;

    $appointment->payment_status = $request->deposit;

    $appointment->save();
    if ($appointment->status === 'cancelled') {

    app(\App\Services\WaitlistService::class)
        ->findReplacement($appointment);

}

    return response()->json([
        'success' => true
    ]);
}

public function showReschedule($uuid)
{
    $appointment = Appointment::with('service','staff')
        ->where('uuid',$uuid)
        ->firstOrFail();

    $staffs = Staff::where('status','active')->get();

    return view(
        'User.reschedule',
        compact('appointment','staffs')
    );
}

public function updateReschedule(Request $request, $uuid)
{
    $request->validate([
    'staff_id'=>'required|exists:staffs,id',
    'appointment_date'=>'required|date',
    'appointment_start'=>'required'
]);
    $appointment = Appointment::with('service')
        ->where('uuid', $uuid)
        ->firstOrFail();

    $start = Carbon::parse(
        $request->appointment_date . ' ' . $request->appointment_start
    );

    $end = (clone $start)->addMinutes(
        $appointment->service->duration
    );

    /*
    |--------------------------------------------------------------------------
    | CHECK STAFF AVAILABILITY
    |--------------------------------------------------------------------------
    */

$conflict = Appointment::where('staff_id', $request->staff_id)
    ->where('id', '!=', $appointment->id)
    ->where('status', '!=', 'cancelled')
    ->whereDate('appointment_date', $start->toDateString())
    ->where(function ($q) use ($start, $end) {

        $q->where(function ($query) use ($start, $end) {

            $query
                ->where('appointment_start', '<', $end->format('H:i:s'))
                ->where('appointment_end', '>', $start->format('H:i:s'));

        });

    })
    ->exists();
    if ($conflict) {

    return back()
        ->withInput()
        ->withErrors([
            'appointment_start' => 'This staff member is already booked during that time.'
        ]);

}

    /*
    |--------------------------------------------------------------------------
    | UPDATE APPOINTMENT
    |--------------------------------------------------------------------------
    */

    $appointment->update([

    'staff_id'=>$request->staff_id,

    'appointment_date'=>$start->toDateString(),

    'appointment_start'=>$start->format('H:i:s'),

    'appointment_end'=>$end->format('H:i:s'),

    'reminder_24_sent'=>false,

    'reminder_1_sent'=>false

]);

    return redirect()

        ->route('appointment.reschedule', $appointment->uuid)

        ->with(
            'success',
            'Appointment Rescheduled Successfully.'
        );
}


public function cancel(Request $request)
{
    $appointment = Appointment::findOrFail($request->appointment_id);

    $appointment->update([
        'status' => 'cancelled'
    ]);

    // Trigger waitlist lookup
    app(\App\Services\WaitlistService::class)
        ->findReplacement($appointment);

    return response()->json([
        'success' => true
    ]);
}

public function deleteAppointment(Request $request)
{
    Appointment::findOrFail($request->appointment_id)->delete();

    return response()->json([
        'success'=>true
    ]);
}












public function claim($token)
{
    return "Slot Claimed";
}








}