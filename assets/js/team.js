/**
 * Team & Partners Display Handler
 * Fetches and displays executives and partners
 */

document.addEventListener('DOMContentLoaded', function() {
    loadExecutives();
    loadPartners();
});

function loadExecutives() {
    fetch('http://localhost/pages/partners-exec/team-api.php?action=getExecutives', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.executives.length > 0) {
            displayExecutives(data.executives);
        } else {
            document.getElementById('executivesContainer').innerHTML = `
                <div class="col-12">
                    <div class="alert alert-info">No executives listed yet</div>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('executivesContainer').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">Error loading executives</div>
            </div>
        `;
    });
}

function displayExecutives(executives) {
    const container = document.getElementById('executivesContainer');
    container.innerHTML = '';

    executives.forEach(exec => {
        const photo = exec.photo_url || '/assets/img/placeholder.jpg';
        const html = `
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <img src="${photo}" class="card-img-top" alt="${exec.name}" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">${exec.name}</h5>
                        <p class="card-text" style="color: #7a003c; font-weight: bold; margin-bottom: 10px;">${exec.role}</p>
                        <p class="card-text">${exec.bio || 'No bio available'}</p>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

function loadPartners() {
    fetch('http://localhost/pages/partners-exec/team-api.php?action=getPartners', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.partners.length > 0) {
            displayPartners(data.partners);
        } else {
            document.getElementById('partnersContainer').innerHTML = `
                <div class="col-12">
                    <div class="alert alert-info">No partners listed yet</div>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('partnersContainer').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">Error loading partners</div>
            </div>
        `;
    });
}

function displayPartners(partners) {
    const container = document.getElementById('partnersContainer');
    container.innerHTML = '';

    partners.forEach(partner => {
        const logo = partner.logo_url || '/assets/img/placeholder.jpg';
        const link = partner.website_url ? `<a href="${partner.website_url}" target="_blank" class="btn btn-sm btn-mvcc">Visit Website</a>` : '';
        
        const html = `
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="${logo}" class="card-img-top" alt="${partner.name}" style="height: 150px; object-fit: contain; padding: 20px; background: #f8f9fa;">
                    <div class="card-body">
                        <h5 class="card-title">${partner.name}</h5>
                        <p class="card-text">${partner.description || 'Partner organization'}</p>
                    </div>
                    <div class="card-footer bg-light">
                        ${link}
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}
