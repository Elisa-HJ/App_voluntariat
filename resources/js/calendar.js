import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'
import interactionPlugin from '@fullcalendar/interaction'

const calendarEl = document.getElementById('calendar')

if (calendarEl) {
    const createUrl = calendarEl.dataset.createUrl || null

    const blueShades = [
        '#2563eb', '#1d4ed8', '#3b82f6', '#60a5fa', '#0ea5e9', '#0284c7', '#38bdf8', '#1e40af',
    ]

    const coloredEvents = (window.calendarEvents || []).map((event, index) => {
        const eventId = event.id_eveniment || event.id || index
        const color = blueShades[eventId % blueShades.length]

        return {
            ...event,
            backgroundColor: color,
            borderColor: color,
            textColor: '#ffffff',
        }
    })

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        locale: 'ro',
        buttonText: {
            today: 'Astăzi'
        },
        headerToolbar: {
            left: 'prev',
            center: 'title',
            right: 'next'
        },
        events: coloredEvents,
        height: 'auto',

        dateClick: function(info) {
            if (createUrl) {
                window.location.href = `${createUrl}?date=${info.dateStr}`
            }
        }
    })

    calendar.render()
}