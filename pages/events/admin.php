<?php include '../../includes/header.php'; ?>

<div class="hero">
    <h1>Events Management</h1>
    <p>Admin Panel - Create, Edit, Delete Events</p>
</div>

<div class="container container-main">
    <div class="row mb-4">
        <div class="col-12">
            <a href="/" class="btn btn-mvcc-outline">Back to Home</a>
            <a href="index.html" class="btn btn-mvcc-outline">View Events</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Create New Event</h4>
                </div>
                <div class="card-body">
                    <form id="eventForm" method="POST">
                        <input type="hidden" id="eventId" name="eventId" value="">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Event Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="date" class="form-label">Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="date" name="date" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="location" name="location">
                        </div>

                        <button type="submit" class="btn btn-mvcc" id="submitBtn">Create Event</button>
                        <button type="button" class="btn btn-secondary" id="resetBtn" onclick="resetForm()">Reset</button>
                    </form>

                    <div id="formMessage" class="mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Events List</h4>
                </div>
                <div class="card-body">
                    <div id="eventsList">
                        <p class="text-muted">Loading events...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../../assets/js/events-admin.js"></script>

<?php include '../../includes/footer.php'; ?>
