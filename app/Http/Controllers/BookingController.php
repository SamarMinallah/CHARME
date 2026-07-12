<?php

namespace App\Http\Controllers;
use App\Mail\AppointmentConfirmation;
use Illuminate\Support\Facades\Mail;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;


class BookingController extends Controller
{
    public function index()
    {
        $services = Service::where(
            'status',
            'published'
        )->get();

        return view(
            'User.Booking.index',
            compact('services')
        );
    }

    /*
    ============================================
        AJAX
        GET STAFF FOR SERVICE
    ============================================
    */

    public function getStaff(Service $service)
    {

        $staffs = $service->staffs()

            ->where(
                'status',
                'active'
            )

            ->select(
                'staffs.id',
                'staffs.name',
                'staffs.position',
                'staffs.image',
                'staffs.bio'
            )

            ->get();

        return response()->json($staffs);

    }
    // generating date

    public function getCalendar(Staff $staff)
    {
        $availableDates = [];

        for ($i = 0; $i < 30; $i++) {

            $date = Carbon::today()->addDays($i);

            $day = $date->format('l');

            $schedule = $staff->schedules()
                ->where('day', $day)
                ->first();

            if (! $schedule) {
                continue;
            }

            if ($schedule->is_off) {
                continue;
            }

            $vacation = $staff->vacations()

                ->where('status', 'approved')

                ->whereDate('start_date', '<=', $date)

                ->whereDate('end_date', '>=', $date)

                ->exists();

            if ($vacation) {
                continue;
            }

            $availableDates[] = [

                'date' => $date->format('Y-m-d'),

                'day' => $day,

                'display' => $date->format('M d'),

            ];

        }

        return response()->json($availableDates);
    }

    // get time slots
    public function getTimeSlots(Request $request)
    {
        $request->validate([

            'service_id' => 'required|exists:services,id',

            'staff_id' => 'required|exists:staffs,id',

            'appointment_date' => 'required|date',

        ]);

        $service = Service::findOrFail(
            $request->service_id
        );

        $staff = Staff::with('schedules')
            ->findOrFail($request->staff_id);

        $date = Carbon::parse(
            $request->appointment_date
        );

        $day = $date->format('l');

        $schedule = $staff->schedules()

            ->where('day', $day)

            ->first();

        if (! $schedule || $schedule->is_off) {

            return response()->json([]);

        }

        $vacation = $staff->vacations()

            ->where('status', 'approved')

            ->whereDate('start_date', '<=', $date)

            ->whereDate('end_date', '>=', $date)

            ->exists();

        if ($vacation) {

            return response()->json([]);

        }

        $appointments = Appointment::where(

            'staff_id',
            $staff->id

        )

            ->whereDate(
                'appointment_date',
                $date
            )

            ->where(
                'status',
                '!=',
                'cancelled'
            )

            ->orderBy(
                'appointment_start'
            )

            ->get();

        $slots = [];

        $duration = $service->duration;

        $current = Carbon::parse(
            $schedule->start_time
        );

        $end = Carbon::parse(
            $schedule->end_time
        );

        while (

            $current->copy()

                ->addMinutes($duration)

                ->lte($end)

        ) {

            $available = true;

            foreach ($appointments as $appointment) {

                $appointmentStart = Carbon::parse(
                    $appointment->appointment_start
                );

                $appointmentEnd = Carbon::parse(
                    $appointment->appointment_end
                );

                $slotEnd = $current->copy()

                    ->addMinutes($duration);

                if (

                    $current < $appointmentEnd &&

                    $slotEnd > $appointmentStart

                ) {

                    $available = false;

                    break;

                }

            }

            if ($available) {

                $slots[] = [

                    'time' => $current->format('H:i'),

                    'display' => $current->format('g:i A'),

                ];

            }

            $current->addMinutes(30);

        }

       if (count($slots) === 0) {

    return response()->json([
        'success' => false,
        'waitlist' => true,
        'message' => 'No appointments available.'
    ]);

}

return response()->json([
    'success' => true,
    'slots' => $slots
]);

    }
    // booking entries
    public function store(Request $request)
{
    $request->validate([

        'service_id' => 'required|exists:services,id',

        'staff_id' => 'required|exists:staffs,id',

        'appointment_date' => 'required|date',

        'appointment_time' => 'required',

        'customer_name' => 'required|string|max:255',

        'customer_email' => 'required|email',

        'customer_phone' => 'required|string|max:30',

        'notes' => 'nullable|string'

    ]);

    $service = Service::findOrFail(
        $request->service_id
    );
    $start = Carbon::parse(
        $request->appointment_time
    );
    $end = $start->copy()->addMinutes(
        $service->duration
    );
    $appointment = Appointment::create([

        'service_id' => $service->id,

        'staff_id' => $request->staff_id,

        'customer_name' => $request->customer_name,

        'customer_email' => $request->customer_email,

        'customer_phone' => $request->customer_phone,

        'appointment_date' => $request->appointment_date,

        'appointment_start' => $start->format('H:i:s'),

        'appointment_end' => $end->format('H:i:s'),

        'service_price' => $service->price,

        'deposit_amount' => $service->price / 2,

        'payment_status' => 'pending',

        'status' => 'confirmed',

        'notes' => $request->notes

    ]);
    Mail::to(

    $appointment->customer_email

)->send(

    new AppointmentConfirmation($appointment)

);

return response()->json(['success' => true,'appointment_id' => $appointment->id]);
}

































}

