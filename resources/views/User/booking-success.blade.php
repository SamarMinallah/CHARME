@extends('User.navbar')

@section('user')

<div class="success-page">

    <div class="success-card">

        <div class="success-icon">

            ✓

        </div>

        <h1>

            You're All Booked!

        </h1>

        <p>

            Thank you for choosing

            <strong>CHARME</strong>

        </p>

        <div class="booking-details">

            <div>

                <span>Service</span>

                <strong>

                    {{ $appointment->service->name }}

                </strong>

            </div>

            <div>

                <span>Professional</span>

                <strong>

                    {{ $appointment->staff->name }}

                </strong>

            </div>

            <div>

                <span>Date</span>

                <strong>

                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}

                </strong>

            </div>

            <div>

                <span>Time</span>

                <strong>

                    {{ \Carbon\Carbon::parse($appointment->appointment_start)->format('g:i A') }}

                </strong>

            </div>

            <div>

                <span>Deposit Paid</span>

                <strong>

                    ${{ number_format($appointment->deposit_amount,2) }}

                </strong>

            </div>

            <div>

                <span>Remaining Balance</span>

                <strong>

                    ${{ number_format($appointment->total_amount-$appointment->deposit_amount,2) }}

                </strong>

            </div>

        </div>

        <div class="success-actions">

            <a
                href="/"

                class="btn-primary">

                Return Home

            </a>

        </div>

    </div>

</div>

@endsection