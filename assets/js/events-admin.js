/**
 * Events Admin Handler
 * Manages event CRUD operations via AJAX
 */

document.addEventListener('DOMContentLoaded', function() {
    loadEventsList();
    
    const form = document.getElementById('eventForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }
});

function loadEventsList() {
    fetch('events-api.php', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayEventsList(data.events);
        }
    })
    .catch(error => console.error('Error:', error));
}

function displayEventsList(events) {
    const container = document.getElementById('eventsList');
    container.innerHTML = '';

    if (events.length === 0) {
        container.innerHTML = '<p class="text-muted">No events yet</p>';
        return;
    }

    events.forEach(event => {
        const eventDate = new Date(event.date);
        const formattedDate = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });

        const html = `
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title mb-1">${event.title}</h6>
                            <small class="text-muted">${formattedDate}</small>
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-warning" onclick="editEvent(${event.id})">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteEvent(${event.id})">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function handleFormSubmit(e) {
    e.preventDefault();

    const eventId = document.getElementById('eventId').value;
    const title = document.getElementById('title').value;
    const description = document.getElementById('description').value;
    const date = document.getElementById('date').value;
    const location = document.getElementById('location').value;

    if (!title || !description || !date) {
        showFormMessage('Please fill in all required fields', 'danger');
        return;
    }

    const method = eventId ? 'PUT' : 'POST';
    let body = new FormData();
    body.append('title', title);
    body.append('description', description);
    body.append('date', date);
    body.append('location', location);
    
    if (eventId) {
        body.append('id', eventId);
    }

    document.getElementById('submitBtn').disabled = true;

    fetch('events-api.php', {
        method: method,
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showFormMessage(data.message, 'success');
            resetForm();
            loadEventsList();
        } else {
            showFormMessage(data.message, 'danger');
        }
        document.getElementById('submitBtn').disabled = false;
    })
    .catch(error => {
        console.error('Error:', error);
        showFormMessage('Error saving event', 'danger');
        document.getElementById('submitBtn').disabled = false;
    });
}

function editEvent(eventId) {
    fetch('events-api.php', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        const event = data.events.find(e => e.id == eventId);
        if (event) {
            document.getElementById('eventId').value = event.id;
            document.getElementById('title').value = event.title;
            document.getElementById('description').value = event.description;
            document.getElementById('date').value = event.date.replace(' ', 'T');
            document.getElementById('location').value = event.location || '';
            document.getElementById('submitBtn').textContent = 'Update Event';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
}

function deleteEvent(eventId) {
    if (!confirm('Are you sure you want to delete this event?')) {
        return;
    }

    let body = new FormData();
    body.append('id', eventId);

    fetch('events-api.php', {
        method: 'DELETE',
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadEventsList();
        } else {
            alert('Error deleting event');
        }
    })
    .catch(error => console.error('Error:', error));
}

function resetForm() {
    document.getElementById('eventForm').reset();
    document.getElementById('eventId').value = '';
    document.getElementById('submitBtn').textContent = 'Create Event';
    document.getElementById('formMessage').innerHTML = '';
}

function showFormMessage(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    document.getElementById('formMessage').innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}
