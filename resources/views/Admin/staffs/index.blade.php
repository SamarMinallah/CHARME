@extends('Admin.layout.admin')

@section('content')

<div class="page-header">

    <div>

        <h1>Staff Management</h1>

        <p>
            Manage CHARME beauty professionals.
        </p>

    </div>

    <div class="header-actions">

        <a href="{{ route('staffs.index') }}"
           class="btn-light">

            Refresh

        </a>

        <a href="{{ route('staffs.create') }}"
           class="btn-primary">

            + Add Staff

        </a>

    </div>

</div>

<div class="stats-row">

    <div class="stat-box">

        <span>Total Staff</span>

        <h3>{{ $totalStaff }}</h3>

    </div>

    <div class="stat-box">

        <span>Active</span>

        <h3>{{ $activeStaff }}</h3>

    </div>

    <div class="stat-box">

        <span>On Vacation</span>

        <h3>{{ $vacationStaff }}</h3>

    </div>

    <div class="stat-box">

        <span>Available Today</span>

        <h3>{{ $availableStaff }}</h3>

    </div>

</div>

<div class="toolbar">

    <input
        type="text"
        placeholder="Search Staff...">

</div>

<div class="staff-grid">

@foreach($staff as $member)

<div class="staff-card">

    <div class="staff-image">

        <img
            src="{{ asset('storage/'.$member->image) }}"
            alt="">

    </div>

    <div class="staff-content">

        <div class="status-dot
             {{ $member->status }}">
        </div>

        <h3>
            {{ $member->name }}
        </h3>

        <p class="role">
            {{ $member->position }}
        </p>

        <div class="availability
    {{ $member->todaySchedule &&
       !$member->todaySchedule->is_off
        ? 'available'
        : 'unavailable' }}">

    @if(
        $member->todaySchedule &&
        !$member->todaySchedule->is_off
    )

        Available Today

    @else

        Day Off

    @endif

</div>

        <div class="card-actions">

            <a href="{{ route('staffs.edit',$member) }}">
                Edit
            </a>

            <a href="{{ route('staff.schedule',$member->id) }}">
                Schedule
            </a>

            <form
                action="{{ route('staffs.destroy',$member) }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button>
                    Delete
                </button>

            </form>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection