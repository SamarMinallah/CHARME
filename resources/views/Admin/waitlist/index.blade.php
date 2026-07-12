@extends('Admin.layout.admin')

@section('content')

<div class="page-header">

    <h1 class="page-title">Waitlist</h1>

</div>

<div class="waitlist-card">

<table class="waitlist-table">

<thead>

<tr>

<th>Customer</th>

<th>Service</th>

<th>Staff</th>

<th>Date</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@forelse($waitlists as $waitlist)

<tr>

<td>{{ $waitlist->customer_name }}</td>

<td>{{ $waitlist->service->name }}</td>

<td>

<span class="staff-tag">

{{ optional($waitlist->staff)->name ?? 'Any Staff' }}

</span>

</td>

<td>{{ $waitlist->preferred_date }}</td>

{{-- Time preferences removed --}}

<td>

<span class="badge badge-{{ $waitlist->status }}">

{{ ucfirst($waitlist->status) }}

</span>

</td>

</tr>

@empty

<tr>

<td colspan="5">

<div class="empty-state">

No customers are currently on the waitlist.

</div>

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

@endsection