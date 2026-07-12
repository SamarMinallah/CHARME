@extends('Admin.layout.admin')

@section('content')

<div class="page-header">

    <h1>Appointment Calendar</h1>

</div>

<div class="calendar-wrapper">

    <div id="calendar"></div>
    <div id="appointmentModal" class="appointment-modal">

    <div class="appointment-modal-content">

    <span class="close-modal" onclick="closeAppointmentModal()">&times;</span>

   <h2 id="modalTitle">Edit Appointment Details</h2>

    <input type="hidden" id="appointmentId">

    <div class="form-group">
        <label>Customer</label>
        <input type="text" id="modalCustomer" class="form-control" readonly>
    </div>

    <div class="form-group">
        <label>Service</label>
        <input type="text" id="modalService" class="form-control" readonly>
    </div>

    <div class="form-group">
        <label>Staff</label>

        <select id="modalStaff" class="form-control">
            @foreach($staffs as $staff)
                <option value="{{ $staff->id }}">
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>

    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" id="modalPhone" class="form-control" readonly>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="text" id="modalEmail" class="form-control" readonly>
    </div>

    <div class="form-group">
        <label>Status</label>

        <select id="modalStatus" class="form-control">

            <option value="pending">🟡 Pending</option>

            <option value="confirmed">🟢 Confirmed</option>

            <option value="completed">🔵 Completed</option>

            <option value="cancelled">🔴 Cancelled</option>

        </select>

    </div>

    <div class="form-group">
        <label>Deposit</label>

        <select id="modalDeposit" class="form-control">

            <option value="pending">⌛ Pending</option>

            <option value="paid">💳 Paid</option>

            <option value="refunded">↩ Refunded</option>

        </select>

    </div>

   <div class="modal-actions">

    <button id="deleteAppointment" class="btn-danger">
        🗑 Delete
    </button>

    <button id="saveAppointment" class="btn-primary">
        Save Changes
    </button>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection