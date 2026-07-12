@extends('Admin.layout.admin')

@section('content')

<div class="vacation-page">

    <div class="page-header">

        <div>
            <h1>Staff Vacations</h1>
            <p>Manage leave requests and staff availability.</p>
        </div>

        <a href="{{ route('staff_vacations.create') }}"
           class="btn-primary">

            Add Vacation

        </a>

    </div>

    <div class="vacation-table">

        <table>

            <thead>
                <tr>
                    <th>Staff</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($vacations as $vacation)

                <tr>

                    <td>

                        <div class="staff-cell">

                            <img
                                src="{{ asset('storage/'.$vacation->staff->image) }}"
                                alt="">

                            <div>
                                <strong>
                                    {{ $vacation->staff->name }}
                                </strong>

                                <span>
                                    {{ $vacation->staff->position }}
                                </span>
                            </div>

                        </div>

                    </td>

                    <td>{{ $vacation->start_date }}</td>

                    <td>{{ $vacation->end_date }}</td>

                    <td>

                        <span class="status-badge">

                            {{ ucfirst($vacation->status) }}

                        </span>

                    </td>

                    <td>

                        <div class="action-group">

                            <a href="{{ route('staff_vacations.edit',$vacation) }}"
                               class="btn-action">

                                Edit

                            </a>

                            <form
                                action="{{ route('staff_vacations.destroy',$vacation->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-delete">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5">

                        No vacation records found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
