/**
 * Team & Partners Admin Handler
 * Manages executives and partners via AJAX
 */

document.addEventListener('DOMContentLoaded', function() {
    loadExecutivesList();
    loadPartnersList();

    const execForm = document.getElementById('execForm');
    if (execForm) {
        execForm.addEventListener('submit', handleExecSubmit);
    }

    const partnerForm = document.getElementById('partnerForm');
    if (partnerForm) {
        partnerForm.addEventListener('submit', handlePartnerSubmit);
    }
});

// ========== EXECUTIVES ==========

function loadExecutivesList() {
    fetch('team-api.php?action=getExecutives', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayExecList(data.executives);
        }
    });
}

function displayExecList(executives) {
    const container = document.getElementById('executivesList');
    container.innerHTML = '';

    if (executives.length === 0) {
        container.innerHTML = '<p class="text-muted">No executives yet</p>';
        return;
    }

    executives.forEach(exec => {
        const html = `
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">${exec.name} - ${exec.role}</h6>
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-warning" onclick="editExec(${exec.id})">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteExec(${exec.id})">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function handleExecSubmit(e) {
    e.preventDefault();

    const execId = document.getElementById('execId').value;
    const name = document.getElementById('execName').value;
    const role = document.getElementById('execRole').value;
    const bio = document.getElementById('execBio').value;
    const photo_url = document.getElementById('execPhoto').value;
    const display_order = document.getElementById('execOrder').value;

    if (!name || !role) {
        showExecMessage('Please fill in all required fields', 'danger');
        return;
    }

    const action = execId ? 'updateExecutive' : 'createExecutive';
    let body = new FormData();
    body.append('action', action);
    body.append('name', name);
    body.append('role', role);
    body.append('bio', bio);
    body.append('photo_url', photo_url);
    body.append('display_order', display_order);
    
    if (execId) {
        body.append('id', execId);
    }

    document.getElementById('execSubmitBtn').disabled = true;

    fetch('team-api.php', {
        method: 'POST',
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showExecMessage(data.message, 'success');
            resetExecForm();
            loadExecutivesList();
        } else {
            showExecMessage(data.message, 'danger');
        }
        document.getElementById('execSubmitBtn').disabled = false;
    })
    .catch(error => {
        console.error('Error:', error);
        showExecMessage('Error saving executive', 'danger');
        document.getElementById('execSubmitBtn').disabled = false;
    });
}

function editExec(id) {
    fetch('team-api.php?action=getExecutive&id=' + id, {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.executive) {
            const exec = data.executive;
            document.getElementById('execId').value = exec.id;
            document.getElementById('execName').value = exec.name;
            document.getElementById('execRole').value = exec.role;
            document.getElementById('execBio').value = exec.bio || '';
            document.getElementById('execPhoto').value = exec.photo_url || '';
            document.getElementById('execOrder').value = exec.display_order || 0;
            document.getElementById('execSubmitBtn').textContent = 'Update Executive';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
}

function deleteExec(id) {
    if (!confirm('Are you sure you want to delete this executive?')) {
        return;
    }

    let body = new FormData();
    body.append('action', 'deleteExecutive');
    body.append('id', id);

    fetch('team-api.php', {
        method: 'POST',
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadExecutivesList();
        }
    });
}

function resetExecForm() {
    document.getElementById('execForm').reset();
    document.getElementById('execId').value = '';
    document.getElementById('execSubmitBtn').textContent = 'Add Executive';
    document.getElementById('execMessage').innerHTML = '';
}

function showExecMessage(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    document.getElementById('execMessage').innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

// ========== PARTNERS ==========

function loadPartnersList() {
    fetch('team-api.php?action=getPartners', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayPartnersList(data.partners);
        }
    });
}

function displayPartnersList(partners) {
    const container = document.getElementById('partnersList');
    container.innerHTML = '';

    if (partners.length === 0) {
        container.innerHTML = '<p class="text-muted">No partners yet</p>';
        return;
    }

    partners.forEach(partner => {
        const html = `
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">${partner.name}</h6>
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-warning" onclick="editPartner(${partner.id})">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deletePartner(${partner.id})">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function handlePartnerSubmit(e) {
    e.preventDefault();

    const partnerId = document.getElementById('partnerId').value;
    const name = document.getElementById('partnerName').value;
    const logo_url = document.getElementById('partnerLogo').value;
    const website_url = document.getElementById('partnerWebsite').value;
    const description = document.getElementById('partnerDesc').value;

    if (!name) {
        showPartnerMessage('Partner name is required', 'danger');
        return;
    }

    const action = partnerId ? 'updatePartner' : 'createPartner';
    let body = new FormData();
    body.append('action', action);
    body.append('name', name);
    body.append('logo_url', logo_url);
    body.append('website_url', website_url);
    body.append('description', description);
    
    if (partnerId) {
        body.append('id', partnerId);
    }

    document.getElementById('partnerSubmitBtn').disabled = true;

    fetch('team-api.php', {
        method: 'POST',
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showPartnerMessage(data.message, 'success');
            resetPartnerForm();
            loadPartnersList();
        } else {
            showPartnerMessage(data.message, 'danger');
        }
        document.getElementById('partnerSubmitBtn').disabled = false;
    })
    .catch(error => {
        console.error('Error:', error);
        showPartnerMessage('Error saving partner', 'danger');
        document.getElementById('partnerSubmitBtn').disabled = false;
    });
}

function editPartner(id) {
    fetch('team-api.php?action=getPartner&id=' + id, {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.partner) {
            const partner = data.partner;
            document.getElementById('partnerId').value = partner.id;
            document.getElementById('partnerName').value = partner.name;
            document.getElementById('partnerLogo').value = partner.logo_url || '';
            document.getElementById('partnerWebsite').value = partner.website_url || '';
            document.getElementById('partnerDesc').value = partner.description || '';
            document.getElementById('partnerSubmitBtn').textContent = 'Update Partner';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
}

function deletePartner(id) {
    if (!confirm('Are you sure you want to delete this partner?')) {
        return;
    }

    let body = new FormData();
    body.append('action', 'deletePartner');
    body.append('id', id);

    fetch('team-api.php', {
        method: 'POST',
        body: body
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadPartnersList();
        }
    });
}

function resetPartnerForm() {
    document.getElementById('partnerForm').reset();
    document.getElementById('partnerId').value = '';
    document.getElementById('partnerSubmitBtn').textContent = 'Add Partner';
    document.getElementById('partnerMessage').innerHTML = '';
}

function showPartnerMessage(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    document.getElementById('partnerMessage').innerHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}
