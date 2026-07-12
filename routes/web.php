<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffSchedulesController;
use App\Http\Controllers\StaffVacationController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WaitlistController;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentReminderMail;
use App\Models\Appointment;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/welcome', function () {
        return view('welcome');
    })->name('welcome');
});
// ADMIN ROUTES
Route::get('/admin/dashboard',[adminController::class, 'index'])->name('admin');
// for dashboard
Route::get('/admin/dashboard/',[adminController::class, 'dashboard'])->name('dashboard');
// for services
Route::resource('services', ServiceController::class);
// for staffs
Route::resource('staffs', StaffController::class);
// for staff_schedules 
Route::resource('staffs_schedules', StaffSchedulesController::class);
// for schedule btn
Route::get('/staff/{staff}/schedule',[StaffSchedulesController::class, 'index'])->name('staff.schedule');
// for putting and storing
Route::put('/staff/{staff}/schedule',[StaffSchedulesController::class,'update'])->name('staff.schedule.update');
// for staff_vacation management
Route::resource('staff_vacations', StaffVacationController::class);
// for appointments
Route::resource('appointments',AppointmentController::class);
// for backend of selecting date ND time
Route::get('/booking/calendar/{staff}',[BookingController::class, 'getCalendar'])->name('booking.calendar');
Route::post('/booking/timeslots',[BookingController::class, 'getTimeSlots'])->name('booking.timeslots');
// for booking entry
Route::post('/booking/store',[BookingController::class, 'store'])->name('booking.store');
// for calender view
Route::get('/admin/calendar',[AppointmentController::class, 'index'] )->name('admin.calendar');
Route::get(
'/admin/calendar/events',
[AppointmentController::class,'events']
);

Route::get(
'/admin/calendar/resources',
[AppointmentController::class,'resources']
);

Route::post(
'/admin/calendar/update',
[AppointmentController::class,'updateSchedule']
);
// edit appointment
Route::post(
    '/admin/calendar/edit',
    [AppointmentController::class,'updateAppointment']
)->name('admin.calendar.edit');

// reminder email route
Route::get('/test-reminder-email', function () {

    $appointment = Appointment::with('service')->latest()->first();

    Mail::to($appointment->customer_email)
        ->send(new AppointmentReminderMail($appointment));

    return 'Reminder Email Sent';
});

Route::get(
    '/reschedule/{uuid}',
    [AppointmentController::class,'showReschedule']
)->name('appointment.reschedule');

Route::post(
    '/reschedule/{uuid}',
    [AppointmentController::class,'updateReschedule']
)->name('appointment.reschedule.update');

// waitlist
Route::post('/waitlist',[WaitlistController::class,'store'])
    ->name('waitlist.store');

Route::get(
    '/admin/waitlist',
    [WaitlistController::class,'index']
)->name('admin.waitlist');
// cancel appointments
Route::post(
    '/admin/calendar/cancel',
    [AppointmentController::class,'cancel']
)->name('admin.calendar.cancel');

// for waitlist claim email 
Route::get('/waitlist/claim/{token}',
    [WaitlistController::class,'claim']
)->name('waitlist.claim');

// for appointment delete form calender modal
Route::post('/admin/calendar/delete', [AppointmentController::class, 'deleteAppointment'])->name('admin.calendar.delete');






// USER ROUTES
// FOR BOOKING
Route::get('/book',[BookingController::class,'index'])->name('booking');
// for booking page
Route::get('/booking/staff/{service}',[BookingController::class,'getStaff'])->name('booking.staff');
// for successs msg show
Route::get('/booking/success/{appointment}', function ($appointment) {$appointment = \App\Models\Appointment::with(['service','staff'])->findOrFail($appointment);return 
view('User.booking-success',compact('appointment'));})->name('booking.success');
// waitlist
Route::post('/waitlist',[WaitlistController::class,'store'])
    ->name('waitlist.store');