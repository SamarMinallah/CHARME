import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import Toastify from 'toastify-js';
import 'toastify-js/src/toastify.css';

document.addEventListener('DOMContentLoaded', function () {

    const calendarEl = document.getElementById('calendar');

    if (!calendarEl) return;

    window.calendar = new Calendar(calendarEl, {

        plugins: [
            dayGridPlugin,
            timeGridPlugin,
            interactionPlugin
        ],

        initialView: 'timeGridDay',

        initialDate: '2026-07-15',

        editable: true,

        selectable: true,

        nowIndicator: true,

        allDaySlot: false,

        slotMinTime: '08:00:00',

        slotMaxTime: '20:00:00',

        expandRows: true,

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridDay,timeGridWeek'
        },

        events: '/admin/calendar/events',

        eventClick(info) {

            const e = info.event;

            document.getElementById('appointmentId').value = e.id;

            document.getElementById('modalCustomer').value = e.title;

            document.getElementById('modalService').value = e.extendedProps.service;

            document.getElementById('modalPhone').value = e.extendedProps.phone;

            document.getElementById('modalEmail').value = e.extendedProps.email;

            document.getElementById('modalStatus').value = e.extendedProps.status;

            document.getElementById('modalDeposit').value = e.extendedProps.deposit;
            const modal = document.querySelector('.appointment-modal-content');

modal.classList.remove(
    'modal-confirmed',
    'modal-pending',
    'modal-completed',
    'modal-cancelled'
);

const title = document.getElementById('modalTitle');

title.classList.remove(
    'title-confirmed',
    'title-pending',
    'title-completed',
    'title-cancelled'
);

const status = e.extendedProps.status;

modal.classList.add('modal-' + status);

title.classList.add('title-' + status);

title.innerHTML = {

    confirmed: '✅ Confirmed Appointment',

    pending: '🟡 Pending Appointment',

    completed: '🎉 Completed Appointment',

    cancelled: '❌ Cancelled Appointment'

}[status] || 'Appointment Details';

            const staffSelect = document.getElementById('modalStaff');

            for (let option of staffSelect.options) {

                if (option.text.trim() === e.extendedProps.staff.trim()) {

                    staffSelect.value = option.value;
                    break;

                }

            }

            document.getElementById('appointmentModal').classList.add('show');

        }

    });

    window.calendar.render();

    setInterval(() => {
        calendar.refetchEvents();
    }, 30000);

    calendar.on('eventDrop', async (info) => {

        await fetch('/admin/calendar/update', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content

            },

            body: JSON.stringify({

                id: info.event.id,

                start: info.event.start.toISOString(),

                end: info.event.end.toISOString()

            })

        });

    });

    calendar.on('eventResize', async (info) => {

        await fetch('/admin/calendar/update', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content

            },

            body: JSON.stringify({

                id: info.event.id,

                start: info.event.start.toISOString(),

                end: info.event.end.toISOString()

            })

        });

    });

   // ==========================================
// SAVE APPOINTMENT
// ==========================================

document.getElementById("saveAppointment").addEventListener("click", async () => {

    const response = await fetch("/admin/calendar/edit", {

        method: "POST",

        headers: {

            "Content-Type": "application/json",

            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content

        },

        body: JSON.stringify({

            appointment_id: document.getElementById("appointmentId").value,

            staff_id: document.getElementById("modalStaff").value,

            status: document.getElementById("modalStatus").value,

            deposit: document.getElementById("modalDeposit").value

        })

    });

    const result = await response.json();

    if (result.success) {

        calendar.refetchEvents();

        closeAppointmentModal();

    }

});

// ==========================================
// DELETE APPOINTMENT
// ==========================================

document.getElementById("deleteAppointment").onclick = async function () {

    const confirmDelete = await Swal.fire({

        title: "Delete Appointment?",

        text: "This action cannot be undone.",

        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "#dc2626",

        cancelButtonColor: "#6b7280",

        confirmButtonText: "Delete"

    });

    if (!confirmDelete.isConfirmed) return;

    const response = await fetch("/admin/calendar/delete", {

        method: "POST",

        headers: {

            "Content-Type": "application/json",

            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content

        },

        body: JSON.stringify({

            appointment_id: document.getElementById("appointmentId").value

        })

    });

    const result = await response.json();

    if (result.success) {

        calendar.refetchEvents();

        closeAppointmentModal();

        Toastify({

            text: "🗑 Appointment deleted successfully",

            duration: 2500,

            gravity: "top",

            position: "right",

            style: {

                background: "linear-gradient(135deg,#dc2626,#ef4444)"

            }

        }).showToast();

    }

};

}); // END DOMContentLoaded

window.closeAppointmentModal = function () {

    document.getElementById("appointmentModal").classList.remove("show");

};