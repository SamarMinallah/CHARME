<?php

namespace App\Http\Controllers;
use App\Models\staff_schedules;
use App\Models\Staff;
use App\Http\Controllers\Controller;
use App\Http\Controllers\StaffController;
use Illuminate\Http\Request;

class StaffSchedulesController extends Controller
{
   public function index(Staff $staff)
{
    $days = [
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
        'Sunday'
    ];

    foreach ($days as $day) {

        staff_schedules::firstOrCreate([
            'staff_id' => $staff->id,
            'day' => $day
        ]);
    }

    $schedules = $staff->schedules()->get();

    return view(
        'Admin.staff_Schedules.create',
        compact('staff','schedules')
    );
}
// update
public function update(Request $request, Staff $staff)
{
    foreach ($request->start_time as $scheduleId => $startTime) {

        $schedule = staff_schedules::findOrFail($scheduleId);

        $schedule->update([

            'start_time' => $startTime,

            'end_time' => $request->end_time[$scheduleId],

            'is_off' => isset($request->is_off[$scheduleId])

        ]);
    }

    return redirect()
        ->back()
        ->with(
            'success',
            'Schedule updated successfully.'
        );
}
}
