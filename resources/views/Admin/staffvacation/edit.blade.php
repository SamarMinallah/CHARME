
@extends('Admin.layout.admin')

@section('content')

<div class="vacation-form-page">

    <div class="page-header">

        <div>
            <h1>Edit Vacation</h1>
            <p>Update leave details.</p>
        </div>

    </div>

    <form
    action="{{ route('staff_vacations.update', $vacation) }}"
    method="POST"
    class="vacation-form">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="field">

                <label>Staff Member</label>

                <select name="staff_id">

                    @foreach($staffs as $staff)

                    <option
                        value="{{ $staff->id }}"
                        {{ $vacation->staff_id == $staff->id ? 'selected' : '' }}>

                        {{ $staff->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="field">

                <label>Start Date</label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ $vacation->start_date }}">

            </div>

            <div class="field">

                <label>End Date</label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ $vacation->end_date }}">

            </div>

            <div class="field">

                <label>Status</label>

                <select name="status">

                    <option
                        value="approved"
                        {{ $vacation->status == 'approved' ? 'selected' : '' }}>

                        Approved

                    </option>

                    <option
                        value="pending"
                        {{ $vacation->status == 'pending' ? 'selected' : '' }}>

                        Pending

                    </option>

                    <option
                        value="rejected"
                        {{ $vacation->status == 'rejected' ? 'selected' : '' }}>

                        Rejected

                    </option>

                </select>

            </div>

        </div>

        <div class="field">

            <label>Reason</label>

            <textarea
                rows="5"
                name="reason">{{ $vacation->reason }}</textarea>

        </div>

        <button
            type="submit"
            class="btn-primary">

            Update Vacation

        </button>

    </form>

</div>

@endsection