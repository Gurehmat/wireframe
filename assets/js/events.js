/**
 * Events Display Handler
 * Fetches and displays events from API
 */

document.addEventListener('DOMContentLoaded', function() {
    loadEvents();
});

function loadEvents() {
    fetch('events-api.php', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.events.length > 0) {
            displayEvents(data.events);
        } else {
            document.getElementById('eventsContainer').innerHTML = `
                <div class="col-12">
                    <div class="alert alert-info">No upcoming events at this time. Check back soon!</div>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('eventsContainer').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">Error loading events</div>
            </div>
        `;
    });
}

function displayEvents(events) {
    const container = document.getElementById('eventsContainer');
    container.innerHTML = '';

    events.forEach(event => {
        const eventDate = new Date(event.date);
        const formattedDate = eventDate.toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric'
        });
        const formattedTime = eventDate.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });

        const html = `
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">${event.title}</h5>
                        <p class="card-text">${event.description}</p>
                        <hr>
                        <p class="mb-2"><strong>📅 Date:</strong> ${formattedDate}</p>
                        <p class="mb-2"><strong>⏰ Time:</strong> ${formattedTime}</p>
                        <p class="mb-0"><strong>📍 Location:</strong> ${event.location || 'TBA'}</p>
                    </div>
                </div>
            </div>
        `;

        container.innerHTML += html;
    });
}
