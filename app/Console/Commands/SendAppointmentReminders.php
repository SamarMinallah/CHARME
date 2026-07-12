<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use Carbon\Carbon;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:reminders';

    protected $description = 'Send appointment reminders';

    public function handle()
    {
        $appointments = Appointment::where('status', 'confirmed')->get();

        foreach ($appointments as $appointment) {

            $appointmentStart = Carbon::parse(
                $appointment->appointment_date . ' ' . $appointment->appointment_start
            );

            $minutesUntilAppointment = now()->diffInMinutes(
                $appointmentStart,
                false
            );

            /*
            |--------------------------------------------------------------------------
            | 24 Hour Reminder
            |--------------------------------------------------------------------------
            */

            if (
                $minutesUntilAppointment <= 1440 &&
                $minutesUntilAppointment > 0 &&
                !$appointment->reminder_24_sent
            ) {

                $this->info(
                    "24 Hour Reminder -> {$appointment->customer_name}"
                );

                /*
                |--------------------------------------------------------------------------
                | SEND EMAIL / SMS / WHATSAPP HERE
                |--------------------------------------------------------------------------
                */
\Mail::to($appointment->customer_email)
    ->send(
        new \App\Mail\AppointmentReminderMail($appointment)
    );
                $appointment->update([
                    'reminder_24_sent' => true
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 1 Hour Reminder
            |--------------------------------------------------------------------------
            */

            if (
                $minutesUntilAppointment <= 60 &&
                $minutesUntilAppointment > 0 &&
                !$appointment->reminder_1_sent
            ) {

            \Mail::to($appointment->customer_email)
    ->send(
        new \App\Mail\AppointmentReminderMail($appointment)
    );
                $this->info(
                    "1 Hour Reminder -> {$appointment->customer_name}"
                );

                /*
                |--------------------------------------------------------------------------
                | SEND EMAIL / SMS / WHATSAPP HERE
                |--------------------------------------------------------------------------
                */

                $appointment->update([
                    'reminder_1_sent' => true
                ]);
            }

        }

        $this->info('Reminder job completed.');

        return Command::SUCCESS;
    }
}