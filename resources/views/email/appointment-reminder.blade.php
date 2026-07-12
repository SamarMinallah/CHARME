<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>

<body style="font-family:Arial;background:#f8f8f8;padding:40px;">

<div style="max-width:600px;background:#fff;margin:auto;padding:40px;border-radius:16px;">

<h2 style="color:#B89B5E;">
✨ Appointment Reminder
</h2>

<p>

Hi <strong>{{ $appointment->customer_name }}</strong>,

</p>

<p>

This is a friendly reminder about your upcoming appointment.

</p>

<hr>

<p>

<strong>Service:</strong>

{{ $appointment->service->name }}

</p>

<p>

<strong>Date:</strong>

{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}

</p>

<p>

<strong>Time:</strong>

{{ \Carbon\Carbon::parse($appointment->appointment_start)->format('g:i A') }}

</p>

<hr>

<p>

Need another time?

</p>

<a
href="{{ route('appointment.reschedule',$appointment->uuid) }}"
style="
background:#B89B5E;
color:#fff;
padding:14px 28px;
text-decoration:none;
border-radius:10px;
display:inline-block;
">

Reschedule Appointment

</a>

<br><br>

Thank you,

<br>

<strong>CHARME Salon</strong>

</div>

</body>
</html>