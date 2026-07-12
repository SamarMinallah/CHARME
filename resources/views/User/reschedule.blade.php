
<!DOCTYPE html>
<html>

<head>

<title>Reschedule Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">

<div class="container py-5">

<div class="card shadow">

<div class="card-body">

<h2 class="mb-4">

Reschedule Appointment

</h2>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<p>

<strong>Customer:</strong>

{{ $appointment->customer_name }}

</p>

<p>

<strong>Service:</strong>

{{ $appointment->service->name }}

</p>
@if($errors->has('appointment_start'))

<div class="alert alert-danger">

    {{ $errors->first('appointment_start') }}

</div>

@endif
<form method="POST"
action="{{ route('appointment.reschedule.update',$appointment->uuid) }}">

@csrf
<div class="mb-3">

    <label>Staff</label>

    <select
        name="staff_id"
        class="form-control"
        required>

        @foreach($staffs as $staff)

            <option
                value="{{ $staff->id }}"
                {{ $appointment->staff_id==$staff->id ? 'selected':'' }}>

                {{ $staff->name }}

            </option>

        @endforeach

    </select>

</div>

<div class="mb-3">

<label>Date</label>

<input
type="date"
name="appointment_date"
class="form-control"
value="{{ $appointment->appointment_date }}"
required>

</div>

<div class="mb-3">

<label>Time</label>

<input
type="time"
name="appointment_start"
class="form-control"
value="{{ substr($appointment->appointment_start,0,5) }}"
required>

</div>

<button class="btn btn-dark w-100">

Reschedule Appointment

</button>

</form>

</div>

</div>

</div>

</body>

</html>