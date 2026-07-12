<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Appointment Confirmation</title>

</head>

<body style="background:#f8f5ef;font-family:Arial;padding:40px;">

<div
style="
max-width:650px;
margin:auto;
background:white;
padding:40px;
border-radius:20px;
">

<h1
style="
color:#B89B5E;
text-align:center;
">

CHARME

</h1>

<h2>

✨ You're All Booked!

</h2>

<p>

Hello

<strong>

{{ $appointment->customer_name }}

</strong>,

</p>

<p>

Thank you for choosing CHARME.

Your appointment has been confirmed.

</p>

<hr>

<h3>Appointment Details</h3>

<p>

💇 Service

<strong>

{{ $appointment->service->name }}

</strong>

</p>

<p>

👩 Professional

<strong>

{{ $appointment->staff->name }}

</strong>

</p>

<p>

📅 Date

<strong>

{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}

</strong>

</p>

<p>

🕑 Time

<strong>

{{ \Carbon\Carbon::parse($appointment->appointment_start)->format('g:i A') }}

</strong>

</p>

<p>

💳 Deposit Paid

<strong>

${{ number_format($appointment->deposit_amount,2) }}

</strong>

</p>

<hr>

<p>

We can't wait to welcome you ❤️

</p>

</div>

</body>

</html>