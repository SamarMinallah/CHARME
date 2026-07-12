@extends('Admin.layout.admin')

@section('content')

<div class="schedule-page">

    <a href="{{ route('staffs.index') }}"
       class="back-link">

        ← Back to Staff

    </a>

    <div class="staff-header">

        <div class="staff-avatar">

            @if($staff->image)

                <img
                    src="{{ asset('storage/'.$staff->image) }}"
                    alt="">

            @endif

        </div>

        <div>

            <h1>{{ $staff->name }}</h1>

            <p>{{ $staff->position }}</p>

        </div>

    </div>

    <form
        action="{{ route('staffs_schedules.update',$staff) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="schedule-card">

            <div class="section-header">

                <h2>Weekly Availability</h2>

                <span>
                    Configure working days & hours
                </span>

            </div>

            @foreach($schedules as $schedule)

            <div class="day-row">

                <div class="day-name">

                    {{ $schedule->day }}

                </div>

                <div class="day-controls">

                    <input
                        type="time"
                        name="start_time[{{ $schedule->id }}]"
                        value="{{ $schedule->start_time }}">

                    <span>to</span>

                    <input
                        type="time"
                        name="end_time[{{ $schedule->id }}]"
                        value="{{ $schedule->end_time }}">

                </div>

                <div class="working-toggle">

                    <input
                        type="checkbox"
                        name="is_off[{{ $schedule->id }}]"
                        value="1"
                        {{ $schedule->is_off ? 'checked' : '' }}>

                    <label>

                        Day Off

                    </label>

                </div>

            </div>

            @endforeach

        </div>

        <div class="save-wrapper">

            <button
                type="submit"
                class="btn-save">

                Save Schedule

            </button>

        </div>

    </form>

</div>

@endsection