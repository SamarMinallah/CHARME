<?php

namespace App\Services;

use App\Mail\WaitlistSlotAvailable;
use App\Models\Appointment;
use App\Models\Waitlist;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class WaitlistService
{
    public function findReplacement(Appointment $appointment)
    {
        Log::info('Looking for waitlist replacements', [
            'appointment_id' => $appointment->id,
            'service_id' => $appointment->service_id,
            'staff_id' => $appointment->staff_id,
            'appointment_date' => $appointment->appointment_date,
        ]);

        $waitlist = Waitlist::where('status', 'waiting')
            ->where('service_id', $appointment->service_id)
            ->whereDate('preferred_date', $appointment->appointment_date)
            ->where(function ($q) use ($appointment) {
                $q->where('staff_id', $appointment->staff_id)
                    ->orWhereNull('staff_id');
            })
            ->oldest()
            ->first();
        if (! $waitlist) {
            Log::info('No matching waitlist entry found for appointment', ['appointment_id' => $appointment->id]);

            return false;
        }
            // ensure waitlist has a token for claim links (generate for legacy records)
            if (empty($waitlist->token)) {
                $waitlist->token = Str::random(40);
                $waitlist->save();
            }
        // send notification to the first waiting customer
        try {
            Log::info('Sending waitlist mail', ['waitlist_id' => $waitlist->id, 'mailer' => env('MAIL_MAILER', 'smtp')]);

            Mail::mailer(env('MAIL_MAILER', 'smtp'))
                ->to($waitlist->customer_email)
                ->send(new WaitlistSlotAvailable($waitlist, $appointment));

            $waitlist->update([
                'status' => 'offered',
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Waitlist mail send failed', [
                'waitlist_id' => $waitlist->id,
                'email' => $waitlist->customer_email,
                'error' => $e->getMessage(),
            ]);

            // Do not throw — return false so caller can continue
            return false;
        }
    }
}
