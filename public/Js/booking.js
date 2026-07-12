/*
==========================================================
                CHARME BOOKING ENGINE
==========================================================
Version : 2.0
Author  : Samar Minallah
Architecture :
State → UI → API → Booking Flow
==========================================================
*/

document.addEventListener("DOMContentLoaded", () => {

    Booking.init();

});

const Booking = {

    /*
    ==========================================================
                        APPLICATION STATE
    ==========================================================
    */

    state: {

        service: null,

        staff: null,

        date: null,

        time: null,

        duration: 0,

        price: 0,

        deposit: 0,

        customer: {

            name: "",

            email: "",

            phone: ""

        }

    },



    /*
    ==========================================================
                        CACHE DOM ELEMENTS
    ==========================================================
    */

    elements: {},



    /*
    ==========================================================
                        INITIALIZE
    ==========================================================
    */

    init() {

        this.cacheElements();

        this.registerServiceEvents();

        this.registerReviewEvents();

        this.registerGuestEvents();

        this.registerDepositEvents();

    },


    /*
    ==========================================================
                        CACHE ELEMENTS
    ==========================================================
    */

    cacheElements() {

        this.elements = {

            staffContainer:
                document.getElementById("staffContainer"),

            calendarContainer:
                document.getElementById("calendarContainer"),

            timeSlotsContainer:
                document.getElementById("timeSlotsContainer"),

            reviewSection:
                document.getElementById("reviewSection"),

            guestSection:
                document.getElementById("guestSection"),

            paymentSection:
                document.getElementById("paymentSection"),

            summaryService:
                document.getElementById("summaryService"),

            summaryStaff:
                document.getElementById("summaryStaff"),

            summaryDate:
                document.getElementById("summaryDate"),

            summaryTime:
                document.getElementById("summaryTime"),

            summaryPrice:
                document.getElementById("summaryPrice"),

            summaryDeposit:
                document.getElementById("summaryDeposit"),

            summaryRemaining:
                document.getElementById("summaryRemaining")

        };

    },



    /*
    ==========================================================
                        SECTION NAVIGATION
    ==========================================================
    */

    showSection(id) {

        const section = document.getElementById(id);

        if (!section) return;

        if (!section.classList.contains("booking-hidden")) {

            return;

        }

        section.classList.remove("booking-hidden");

        section.classList.add("fade-up");

        section.scrollIntoView({

            behavior: "smooth",

            block: "start"

        });

    },



    /*
    ==========================================================
                        UPDATE STATE
    ==========================================================
    */

    updateState(key, value) {

        this.state[key] = value;
        this.state.deposit = this.state.price / 2;

    },



    /*
    ==========================================================
                        GET STATE
    ==========================================================
    */

    getState(key) {

        return this.state[key];

    },



    /*
    ==========================================================
                        RESET BOOKING
    ==========================================================
    */

    resetBooking() {

        this.state = {

            service: null,

            staff: null,

            date: null,

            time: null,

            duration: 0,

            price: 0,

            deposit: 0,

            customer: {

                name: "",

                email: "",

                phone: ""

            }

        };

    },





    /*
 ==========================================================
                 SERVICE MODULE
 ==========================================================
 */

    registerServiceEvents() {

        const services =
            document.querySelectorAll(".service-radio");

        services.forEach(service => {

            service.addEventListener("change", () => {

                this.updateState(
                    "service",
                    service.value
                );

                this.updateState(
                    "price",
                    parseFloat(service.dataset.price)
                );

                this.updateState(
                    "duration",
                    parseInt(service.dataset.duration)
                );

                this.updateState(
                    "deposit",
                    this.state.price / 2
                );

                this.updateSummary();

                this.showSection("staffSection");

                this.fetchStaff(
                    this.state.service
                );

            });

        });

    },



    /*
==========================================================
                UPDATE SUMMARY
==========================================================
*/

    updateSummary() {

        const selectedService = document.querySelector(
            ".service-radio:checked"
        );

        if (!selectedService) return;

        document.getElementById("depositAmount").value =
            this.state.deposit;

    },



    /*
    ==========================================
    SHOW NEXT SECTION
    ==========================================
    */

    /*
==========================================
SHOW BOOKING SECTION
==========================================
*/


    /*
    ==========================================
    LOAD STAFF
    ==========================================
    */

    async fetchStaff(serviceId) {

        const container =
            this.elements.staffContainer;

        container.innerHTML =
            '<div class="loader"></div>';

        try {

            const response = await fetch(`/booking/staff/${serviceId}`, {

                headers: {

                    "Accept": "application/json"

                }

            })

            const staffs = await response.json();

            this.renderStaff(staffs);

        }

        catch (error) {

            container.innerHTML =

                `
            <div class="empty-state">

                <h3>

                    Unable to load staff

                </h3>

            </div>
            `;

            console.error(error);

        }

    },



    /*
    ==========================================
    RENDER STAFF
    ==========================================
    */

    renderStaff(staffs) {

        const container =
            this.elements.staffContainer;

        container.innerHTML = "";

        if (staffs.length === 0) {

            container.innerHTML =

                `
            <div class="empty-state">

                <h3>

                    No professional available

                </h3>

            </div>
            `;

            return;

        }

        staffs.forEach(staff => {

            container.insertAdjacentHTML(
                "beforeend",
                `


<label class="staff-card">

<input

type="radio"

class="staff-radio"

name="staff"

value="${staff.id}"

data-name="${staff.name}"

>

<div class="staff-body">

<img

src="/storage/${staff.image}"

class="staff-image"

>

<h3>

${staff.name}

</h3>

<div class="staff-role">

${staff.position}

</div>

<p class="staff-description">

${staff.bio ?? ''}

</p>

</div>

</label>
`
            );


        });

        this.registerStaffEvents();

    },



    /*
    ==========================================
    STAFF CLICK
    ==========================================
    */
    /*
    ==========================================================
                    STAFF MODULE
    ==========================================================
    */

    /*
==========================================================
                STAFF MODULE
==========================================================
*/

    registerStaffEvents() {

        document
            .querySelectorAll(".staff-radio")
            .forEach(staff => {

                staff.addEventListener("change", () => {

                    // Save selected staff
                    this.updateState(
                        "staff",
                        staff.value
                    );

                    // Hidden input for booking
                    document.getElementById(
                        "selectedStaff"
                    ).value = staff.value;

                    // Show next step
                    this.showSection("dateSection");

                    // Load available calendar
                    this.loadCalendar(
                        this.state.staff
                    );

                });

            });

    },
    // calender
    /*
    ==========================================
    LOAD CALENDAR
    ==========================================
    */

    async loadCalendar(staffId) {

        const container =
            this.elements.calendarContainer;

        container.innerHTML =
            '<div class="loader"></div>';

        try {

            const response =
                await fetch(

                    `/booking/calendar/${staffId}`,

                    {
                        headers: {
                            "Accept": "application/json"
                        }
                    }

                );

            const dates =
                await response.json();

            this.renderCalendar(dates);

        }

        catch (error) {

            console.error(error);

            container.innerHTML = `
        <div class="empty-state">

            Unable to load time slots.

        </div>
    `;

        }
    },
    /*
    ==========================================
    RENDER CALENDAR
    ==========================================
    */

    renderCalendar(dates) {

        const container =
            this.elements.calendarContainer;

        container.innerHTML = "";

        if (dates.length === 0) {

            container.innerHTML = `
            <div class="empty-state">
                No available dates.
            </div>
        `;

            return;

        }

        dates.forEach(date => {

            container.insertAdjacentHTML(
                "beforeend",
                `
            <button
                class="calendar-day"
                data-date="${date.date}">

                <strong>${date.display}</strong>

                <small>${date.day}</small>

            </button>
            `
            );

        });

        this.registerCalendarEvents();

    },
    /*
    ==========================================
    DATE SELECT
    ==========================================
    */

    /*
    ==========================================================
                    CALENDAR MODULE
    ==========================================================
    */

    registerCalendarEvents() {

        document

            .querySelectorAll(".calendar-day")

            .forEach(day => {

                day.addEventListener("click", () => {

                    document

                        .querySelectorAll(".calendar-day")

                        .forEach(button => {

                            button.classList.remove("selected");

                        });

                    day.classList.add("selected");

                    this.updateState(

                        "date",

                        day.dataset.date

                    );

                    document.getElementById(
                        "selectedDate"
                    ).value = this.state.date;



                    this.showSection("timeSection");

                    this.loadTimeSlots();

                });

            });

    },
    /*
    ==========================================
    LOAD AVAILABLE TIME SLOTS
    ==========================================
    */
    /*
    ==========================================
    LOAD AVAILABLE TIME SLOTS
    ==========================================
    */
    async loadTimeSlots() {

        const container = this.elements.timeSlotsContainer;

        container.innerHTML = '<div class="loader"></div>';

        try {

            const response = await fetch("/booking/timeslots", {

                method: "POST",

                headers: {

                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .content

                },

                body: JSON.stringify({

                    service_id: this.state.service,
                    staff_id: this.state.staff,
                    appointment_date: this.state.date

                })

            });

            const data = await response.json();

            /*
            ==========================================
            NO SLOT AVAILABLE
            ==========================================
            */

            if (!data.success && data.waitlist) {

                container.innerHTML = `

<div class="waitlist-empty">

    <div class="waitlist-icon">
        ✨
    </div>

    <h3>No appointments available</h3>

    <p>
        Somebody may cancel.
        Join the waitlist and we'll notify you instantly.
    </p>

    <button
        id="joinWaitlistBtn"
        class="btn-primary">

        Join Waitlist

    </button>

</div>

`;

                document
                    .getElementById("joinWaitlistBtn")
                    .addEventListener("click", () => {

                        const form = document.getElementById("bookingForm");

                        if (!form.checkValidity()) {

                            this.showSection("guestSection");

                            form.reportValidity();

                            return;

                        }

                        this.showWaitlistModal();

                    });

                return;
            }

            this.renderTimeSlots(data.slots);

        } catch (error) {

            console.error(error);

            container.innerHTML = `
        <div class="empty-state">

            Unable to load time slots.

        </div>
    `;

        }
    },

    /*
    ==========================================
    RENDER TIME SLOTS
    ==========================================
    */

    renderTimeSlots(slots) {

        const container = this.elements.timeSlotsContainer;

        container.innerHTML = "";

        if (slots.length === 0) {

            container.innerHTML = `
            <div class="empty-state">

                No time available.

            </div>
        `;

            return;

        }

        slots.forEach(slot => {

            container.insertAdjacentHTML(
                "beforeend",
                `
            <button
                type="button"
                class="time-slot"
                data-time="${slot.time}">

                ${slot.display}

            </button>
            `
            );

        });

        this.registerTimeEvents();

    },
    showWaitlistModal() {

        document.getElementById("waitlistService").value =
            this.state.service;

        document.getElementById("waitlistStaff").value =
            this.state.staff;

        document.getElementById("waitlistDate").value =
            this.state.date;

        document.getElementById("waitlistCustomer").value =
            document.querySelector('[name="customer_name"]').value;

        document.getElementById("waitlistEmail").value =
            document.querySelector('[name="customer_email"]').value;

        document.getElementById("waitlistPhone").value =
            document.querySelector('[name="customer_phone"]').value;

        const waitlistModal = document.getElementById("waitlistModal");
        if (waitlistModal) {
            waitlistModal.style.display = 'flex';
            waitlistModal.classList.add("show");
            const firstInput = waitlistModal.querySelector('input, textarea, select');
            if (firstInput) firstInput.focus();
        }

    },
    /*
    ==========================================
    TIME SLOT CLICK
    ==========================================
    */

    registerTimeEvents() {

        const buttons = document.querySelectorAll(".time-slot");

        buttons.forEach(button => {

            button.addEventListener("click", (e) => {

                e.preventDefault();

                buttons.forEach(btn => {

                    btn.classList.remove("selected");

                });

                button.classList.add("selected");

                this.updateState(
                    "time",
                    button.dataset.time
                );

                document.getElementById("selectedTime").value =
                    this.state.time;

                this.populateReview();

                this.showSection("reviewSection");

            });

        });

    },
    /*
==========================================================
                REVIEW MODULE
==========================================================
*/

    /*
    ==========================================
    REVIEW → GUEST
    ==========================================
    */

    registerReviewEvents() {

        const button =
            document.getElementById("continueGuest");

        if (!button) return;

        button.addEventListener("click", (e) => {

            e.preventDefault();

            this.showSection("guestSection");

        });

    },
    /*
 ==========================================
 POPULATE REVIEW CARD
 ==========================================
 */

    populateReview() {

        const selectedService =
            document.querySelector(".service-radio:checked");

        const selectedStaff =
            document.querySelector(".staff-radio:checked");

        document.getElementById("reviewService").textContent =
            selectedService ? selectedService.dataset.name : "-";

        document.getElementById("reviewStaff").textContent =
            selectedStaff ? selectedStaff.dataset.name : "-";

        document.getElementById("reviewDate").textContent =
            this.state.date || "-";

        document.getElementById("reviewTime").textContent =
            this.state.time || "-";

        document.getElementById("reviewDuration").textContent =
            this.state.duration + " mins";

        document.getElementById("reviewPrice").textContent =
            "$" + this.state.price.toFixed(2);

        document.getElementById("reviewDeposit").textContent =
            "$" + this.state.deposit.toFixed(2);

        document.getElementById("reviewRemaining").textContent =
            "$" + (this.state.price - this.state.deposit).toFixed(2);

    },
    /*
    ==========================================
    GUEST SECTION EVENTS
    ==========================================
    */

    /*
    ==========================================
    REGISTER GUEST EVENTS
    ==========================================
    */

    /*
    ==========================================
    REGISTER GUEST EVENTS
    ==========================================
    */

    /*
 ==========================================
 GUEST → DEPOSIT
 ==========================================
 */

    registerGuestEvents() {

        const button =
            document.getElementById("continueDeposit");

        if (!button) return;

        button.addEventListener("click", (e) => {

            e.preventDefault();

            const form =
                document.getElementById("bookingForm");

            if (!form.checkValidity()) {

                form.reportValidity();

                return;

            }

            const isWaitlist =
                button.dataset.waitlist === "true";

            if (isWaitlist) {

                button.dataset.waitlist = "";

                this.showWaitlistModal();

                return;

            }

            this.populateDeposit();

            this.showSection("depositSection");

        });

    },
    /*
 ==========================================
 POPULATE DEPOSIT
 ==========================================
 */

    populateDeposit() {

        document.getElementById("depositService").textContent =
            document.getElementById("reviewService").textContent;

        document.getElementById("depositStaff").textContent =
            document.getElementById("reviewStaff").textContent;

        document.getElementById("depositDate").textContent =
            document.getElementById("reviewDate").textContent;

        document.getElementById("depositTime").textContent =
            document.getElementById("reviewTime").textContent;

        document.getElementById("depositAmountText").textContent =
            "$" + this.state.deposit.toFixed(2);

    },
    registerDepositEvents() {

        const button =
            document.getElementById("payDepositButton");

        if (!button) return;

        button.addEventListener("click", (e) => {

            e.preventDefault();

            this.submitBooking();

        });

    },
    /*
    ==========================================
    SUBMIT BOOKING
    ==========================================
    */
    /*
    ==========================================
    SUBMIT BOOKING
    ==========================================
    */

    async submitBooking() {

        const button =
            document.getElementById("payDepositButton");

        button.disabled = true;

        button.innerHTML = "Processing...";

        // Premium loading popup
        Swal.fire({

            title: "Confirming your appointment...",

            html: "Please wait while we reserve your booking.",

            allowOutsideClick: false,

            allowEscapeKey: false,

            didOpen: () => {

                Swal.showLoading();

            }

        });

        try {

            const response = await fetch("/booking/store", {

                method: "POST",

                headers: {

                    "Content-Type": "application/json",

                    "Accept": "application/json",

                    "X-CSRF-TOKEN":
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content

                },

                body: JSON.stringify({

                    service_id: this.state.service,

                    staff_id: this.state.staff,

                    appointment_date: this.state.date,

                    appointment_time: this.state.time,

                    customer_name:
                        document.querySelector('[name="customer_name"]').value,

                    customer_email:
                        document.querySelector('[name="customer_email"]').value,

                    customer_phone:
                        document.querySelector('[name="customer_phone"]').value,

                    notes:
                        document.querySelector('[name="notes"]')?.value

                })

            });

            const data = await response.json();

            Swal.close();

            if (data.success) {

                Swal.fire({

                    icon: "success",

                    width: 560,

                    background: "#FCFAF7",

                    color: "#2B2B2B",

                    confirmButtonColor: "#B89B5E",

                    confirmButtonText: "View Booking Details",

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    title: "✨ You're All Booked!",

                    html: `

                    <h3 style="margin-bottom:20px;">

                        Appointment Confirmed

                    </h3>

                    <p>

                        Thank you for choosing

                        <strong>CHARME</strong>

                    </p>

                `

                }).then(() => {

                    window.location.href =
                        `/booking/success/${data.appointment_id}`;

                });

            }

        }

        catch (error) {

            console.error(error);

            Swal.fire({

                icon: "error",

                title: "Booking Failed",

                text: "Something went wrong. Please try again.",

                confirmButtonColor: "#B89B5E"

            });

        }

        finally {

            button.disabled = false;

            button.innerHTML = "Pay Deposit";

        }

    },
}


// Global close handler for the waitlist modal (used by inline onclick)
function closeWaitlistModal() {
    const modal = document.getElementById("waitlistModal");
    if (!modal) return;
    modal.classList.remove("show");
    modal.style.display = "none";
}

// Waitlist form AJAX submit
(function () {
    const form = document.getElementById('waitlistForm');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
        }

        try {
            const payload = {
                service_id: document.getElementById('waitlistService')?.value,
                staff_id: document.getElementById('waitlistStaff')?.value,
                preferred_date: document.getElementById('waitlistDate')?.value,
                // preferred_start/preferred_end removed — not used
                customer_name: document.getElementById('waitlistCustomer')?.value,
                customer_email: document.getElementById('waitlistEmail')?.value,
                customer_phone: document.getElementById('waitlistPhone')?.value,
            };

            const response = await fetch('/waitlist', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (data.success) {
                closeWaitlistModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Joined Waitlist',
                    text: 'We will notify you if a slot opens.',
                    confirmButtonColor: '#B89B5E'
                });
                form.reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Unable to join',
                    text: data.message || 'Please try again.',
                    confirmButtonColor: '#B89B5E'
                });
            }

        } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An unexpected error occurred.',
                confirmButtonColor: '#B89B5E'
            });
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Join Waitlist';
            }
        }
    });

})();
