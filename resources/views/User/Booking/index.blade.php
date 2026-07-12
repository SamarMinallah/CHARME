@extends('User.navbar')

@section('user')

<link rel="stylesheet" href="{{ asset('assets/user/css/booking.css') }}">
<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<section class="booking-page">

    <div class="booking-container">

        <!--====================================
                HERO
        =====================================-->

        <div class="booking-hero">

            <span class="booking-eyebrow">
                CHARME BEAUTY STUDIO
            </span>

            <h1>
                Reserve Your Experience
            </h1>

            <p>

                Every appointment is carefully
                prepared before you arrive.

                Select your desired service and we'll
                guide you through a seamless booking
                experience.

            </p>

        </div>



        <!--====================================
                BOOKING FORM
        =====================================-->

        <form
id="bookingForm"
    action="{{ route('appointments.store') }}"
    method="POST"
onsubmit="return false;"

        >

            @csrf



            <!--====================================
                    PROGRESS BAR
            =====================================-->

            <div class="booking-progress">

                <div class="step active">

                    <span>1</span>

                    <small>Service</small>

                </div>

                <div class="progress-line"></div>

                <div class="step">

                    <span>2</span>

                    <small>Professional</small>

                </div>

                <div class="progress-line"></div>

                <div class="step">

                    <span>3</span>

                    <small>Date</small>

                </div>

                <div class="progress-line"></div>

                <div class="step">

                    <span>4</span>

                    <small>Time</small>

                </div>

                <div class="progress-line"></div>

                <div class="step">

                    <span>5</span>

                    <small>Details</small>

                </div>

                <div class="progress-line"></div>

                <div class="step">

                    <span>6</span>

                    <small>Deposit</small>

                </div>

            </div>



            <!--====================================
                    SERVICE SECTION
            =====================================-->

            <div

                class="booking-card"

                id="serviceSection"

            >

                <div class="card-header">

                    <span>

                        STEP 01

                    </span>

                    <h2>

                        Choose Your Service

                    </h2>

                    <p>

                        Select the experience you would
                        like to book.

                    </p>

                </div>



                <div class="service-grid">

                    @foreach($services as $service)

                        <label

                            class="service-card"

                        >

                            <input

                                type="radio"

                                name="service_id"

                                value="{{ $service->id }}"

                                class="service-radio"

                                data-name="{{ $service->name }}"

                                data-price="{{ $service->price }}"

                                data-duration="{{ $service->duration }}"

                            >

                            <div class="service-content">

                                <div class="service-top">

                                    <h3>

                                        {{ $service->name }}

                                    </h3>

                                    @if($service->featured)

                                        <span class="featured">

                                            Featured

                                        </span>

                                    @endif

                                </div>



                                <p>

                                    {{ $service->description }}

                                </p>



                                <div class="service-meta">

                                    <span>

                                        {{ $service->duration }} mins

                                    </span>

                                    <strong>

                                        ${{ number_format($service->price,2) }}

                                    </strong>

                                </div>

                            </div>

                        </label>

                    @endforeach

                </div>

            </div>



            <!--====================================
                HIDDEN VALUES
            =====================================-->

            <input

                type="hidden"

                id="selectedStaff"

                name="staff_id"

            >

            <input

                type="hidden"

                id="selectedDate"

                name="appointment_date"

            >

            <input

                type="hidden"

                id="selectedTime"

                name="appointment_start"

            >

            <input

                type="hidden"

                id="appointmentEnd"

                name="appointment_end"

            >

            <input

                type="hidden"

                id="depositAmount"

                name="deposit_amount"

            >
<!--====================================
        STEP 02
        PROFESSIONAL
=====================================-->

<div

    class="booking-card booking-hidden"

    id="staffSection"

>

    <div class="card-header">

        <span>

            STEP 02

        </span>

        <h2>

            Choose Your Professional

        </h2>

        <p>

            Only professionals trained for your
            selected service will appear here.

        </p>

    </div>

    <div

        id="staffContainer"

        class="staff-grid"

    >

        <!-- AJAX Staff Cards -->

    </div>

</div>



<!--====================================
        STEP 03
        DATE
=====================================-->

<div

    class="booking-card booking-hidden"

    id="dateSection"

>


    <div class="card-header">

        <span>

            STEP 03

        </span>

        <h2>

            Select Your Date

        </h2>

        <p>

            Choose a preferred appointment date.

        </p>

    </div>

    <div

        id="calendarWrapper"

    >

        <div

            id="bookingCalendar"

            class="booking-calendar"

        >
        <div id="calendarContainer" class="calendar-grid">

    <div class="loader"></div>

</div>

            <!-- Calendar Generated Here -->

        </div>

    </div>

</div>



<!--====================================
        STEP 04
        TIME SLOT
=====================================-->

<div


    class="booking-card booking-hidden"

    id="timeSection"

>

    <div class="card-header">

        <span>

            STEP 04

        </span>

        <h2>

            Available Time Slots

        </h2>

        <p>

            Available appointment times for
            your selected professional.

        </p>

    </div>

    <div

        id="timeSlots"

        class="time-grid"

    >
<div
    id="timeSlotsContainer"
    class="time-slots">

</div>
        <!-- AJAX Time Slots -->

    </div>

</div>
{{-- step 5 review --}}
<div
    id="reviewSection"
    class="booking-section booking-hidden">

    <div class="section-heading">

        <span class="step-number">
            04
        </span>

        <div>

            <h2>
                Review Your Appointment
            </h2>

            <p>
                Please review everything before continuing.
            </p>

        </div>

    </div>

    <div class="review-card">

        <div class="review-row">

            <span>Service</span>

            <strong id="reviewService">
                —
            </strong>

        </div>

        <div class="review-row">

            <span>Professional</span>

            <strong id="reviewStaff">
                —
            </strong>

        </div>

        <div class="review-row">

            <span>Date</span>

            <strong id="reviewDate">
                —
            </strong>

        </div>

        <div class="review-row">

            <span>Time</span>

            <strong id="reviewTime">
                —
            </strong>

        </div>

        <div class="review-row">

            <span>Duration</span>

            <strong id="reviewDuration">
                —
            </strong>

        </div>

        <hr>

        <div class="review-row">

            <span>Total Price</span>

            <strong id="reviewPrice">
                —
            </strong>

        </div>

        <div class="review-row">

            <span>Deposit Due Today</span>

            <strong
                class="deposit"

                id="reviewDeposit">

                —

            </strong>

        </div>

        <div class="review-row">

            <span>Remaining At Appointment</span>

            <strong id="reviewRemaining">

                —

            </strong>

        </div>

    </div>

    <div class="review-actions">

        <button

            type="button"

            class="btn-secondary"

            id="editAppointment">

            ← Edit Appointment

        </button>

        <button
    type="button"
    class="btn-primary"
    id="continueGuest">

    Continue →

</button>

    </div>

</div>
<div
    id="guestSection"
    class="booking-section booking-hidden">

    <div class="section-heading">

        <span class="step-number">
            05
        </span>

        <div>

            <h2>

                Your Details

            </h2>

            <p>

                We only need a few details to reserve your appointment.

            </p>

        </div>

    </div>

    <div class="guest-card">

        <div class="form-grid">

            <div class="form-group">

                <label>

                    Full Name

                </label>

                <input

                    type="text"

                    name="customer_name"

                    id="customerName"

                    placeholder="John Smith"

                >

            </div>

            <div class="form-group">

                <label>

                    Email Address

                </label>

                <input

                    type="email"

                    name="customer_email"

                    id="customerEmail"

                    placeholder="john@email.com"

                >

            </div>

            <div class="form-group">

                <label>

                    Phone Number

                </label>

                <input

                    type="text"

                    name="customer_phone"

                    id="customerPhone"

                    placeholder="+1 (555) 123-4567"

                >

            </div>

            <div class="form-group full-width">

                <label>

                    Special Notes (Optional)

                </label>

                <textarea

                    name="notes"

                    rows="4"

                    placeholder="Allergies, preferred stylist requests, anything you'd like us to know...">

                </textarea>

            </div>

        </div>

        <label class="policy-check">

            <input

                type="checkbox"

                id="agreePolicy">

            <span>

                I agree to the cancellation policy and booking terms.

            </span>

        </label>

        <div class="guest-actions">

            <button

                type="button"

                class="btn-secondary"

                id="backToReview">

                ← Back

            </button>

            <button

                type="button"

                class="btn-primary"

                id="continueDeposit">

                Continue to Deposit →

            </button>

        </div>

    </div>

</div>
<div id="depositSection" class="booking-section booking-hidden">
<div class="payment-card">

    <h3>Deposit Required</h3>

    <p>
        To confirm your appointment,
        pay the deposit below.
    </p>

    <div class="payment-summary">

        <div>
            <span>Service</span>
            <strong id="depositService"></strong>
        </div>

        <div>
            <span>Professional</span>
            <strong id="depositStaff"></strong>
        </div>

        <div>
            <span>Date</span>
            <strong id="depositDate"></strong>
        </div>

        <div>
            <span>Time</span>
            <strong id="depositTime"></strong>
        </div>

        <div class="deposit-total">

            Deposit

            <strong id="depositAmountText"></strong>

        </div>

    </div>

    <button
        type="button"
        id="payDepositButton"
        class="btn-primary">

        Pay Deposit

    </button>

</div>

</div>


</form>

</div>
<div
    id="waitlistModal"
    class="appointment-modal"
    style="display:none;">

    <div class="appointment-modal-content">

        <h2>✨ Join Waitlist</h2>

        <p>
            No appointments are available.
            Join the waitlist and we'll notify you instantly if a slot opens.
        </p>
<span class="close-modal" onclick="closeWaitlistModal()">&times;</span>
       <form
    id="waitlistForm"
    action="{{ route('waitlist.store') }}"
    method="POST"
    onsubmit="return false;"
>

            @csrf

            <input type="hidden" name="service_id" id="waitlistService">

            <input type="hidden" name="staff_id" id="waitlistStaff">

            <input type="hidden" name="preferred_date" id="waitlistDate">

            {{-- Time preference fields removed --}}

            <div class="form-group">

                <label>Name</label>
<input
type="text"
name="customer_name"
id="waitlistCustomer"
required>


            </div>

            <div class="form-group">

                <label>Email</label>
<input
type="email"
id="waitlistEmail"
name="customer_email"
required>

            </div>

            <div class="form-group">

                <label>Phone</label>
<input
type="text"
id="waitlistPhone"
name="customer_phone"
required>

            </div>

            <button class="btn-primary" type="submit">

                Join Waitlist

            </button>

        </form>

    </div>

</div>

</section>
<script src="{{ asset('Js/booking.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection