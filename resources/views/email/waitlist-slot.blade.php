<h2>🎉 Good News!</h2>

<p>Hello {{ $waitlist->customer_name }},</p>

<p>
A slot has become available for your requested appointment.
</p>

<p>

<strong>Service:</strong> {{ $appointment->service->name }}<br>

<strong>Staff:</strong> {{ $appointment->staff->name }}<br>

<strong>Date:</strong> {{ $appointment->appointment_date }}<br>

<strong>Time:</strong> {{ $appointment->appointment_start }}

</p>

<a href="{{ route('waitlist.claim',$waitlist->token) }}">

Claim Appointment

</a>

<p>

This reservation is first-come, first-served.

</p>