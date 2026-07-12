@extends('Admin.layout.admin')

@section('content')

<div class="page-header">

    <div>
        <h1>Dashboard</h1>
        <p>Welcome back to CHARME.</p>
    </div>

</div>

<div class="stats-grid">

    <div class="stat-card">
        <span>Today's Bookings</span>
        <h2></h2>
    </div>

    <div class="stat-card">
        <span>Revenue</span>
        <h2>$</h2>
    </div>

    <div class="stat-card">
        <span>Active Staff</span>
        <h2></h2>
    </div>

    <div class="stat-card">
        <span>Waitlist</span>
        <h2></h2>
    </div>

</div>

<div class="dashboard-grid">

    <section class="panel">

        <div class="panel-header">
            <h3>Today's Appointments</h3>
        </div>

        <table>

            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Staff</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                {{-- @foreach( as )

                <tr>

                    <td>{{  }}</td>

                    <td>{{  }}</td>

                    <td>{{  }}</td>

                    <td>

                        <span class="status {{ strtolower() }}">
                            {{  }}
                        </span>

                    </td>

                </tr>

                @endforeach --}}

            </tbody>

        </table>

    </section>

</div>

@endsection