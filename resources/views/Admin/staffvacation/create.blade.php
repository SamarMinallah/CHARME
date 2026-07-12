@extends('Admin.layout.admin')

@section('content')

<div class="vacation-form-page">

    <div class="page-header">

        <div>
            <h1>Add Vacation</h1>
            <p>Create a leave period for a staff member.</p>
        </div>

    </div>

    <form
        action="{{ route('staff_vacations.store') }}"
        method="POST"
        class="vacation-form">

        @csrf

        <div class="form-grid">

            <div class="field">

                <label>Staff Member</label>

                <select name="staff_id">

                    @foreach($staffs as $staff)

                    <option value="{{ $staff->id }}">
                        {{ $staff->name }}
                    </option>

                    @endforeach

                </select>

            </div>

            <div class="field">

                <label>Start Date</label>

                <input
                    type="date"
                    name="start_date">

            </div>

            <div class="field">

                <label>End Date</label>

                <input
                    type="date"
                    name="end_date">

            </div>

            <div class="field">

                <label>Status</label>

                <select name="status">

                    <option value="approved">
                        Approved
                    </option>

                    <option value="pending">
                        Pending
                    </option>

                    <option value="rejected">
                        Rejected
                    </option>

                </select>

            </div>

        </div>

        <div class="field">

            <label>Reason</label>

            <textarea
                rows="5"
                name="reason"></textarea>

        </div>

        <button
            type="submit"
            class="btn-primary">

            Save Vacation

        </button>

    </form>

</div>

@endsection