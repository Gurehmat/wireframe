/**
 * Member Registration Form Handler
 * Handles AJAX email validation and form submission
 */

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const emailInput = document.getElementById('email');
    const emailStatus = document.getElementById('emailStatus');
    const submitBtn = document.getElementById('submitBtn');
    const messageDiv = document.getElementById('message');

    // Email validation on blur
    if (emailInput) {
        emailInput.addEventListener('blur', validateEmail);
    }

    // Form submission
    if (form) {
        form.addEventListener('submit', handleSubmit);
    }

    /**
     * AJAX email validation
     */
    function validateEmail() {
        const email = emailInput.value.trim();
        
        if (!email) {
            emailStatus.textContent = '';
            return;
        }

        if (!isValidEmail(email)) {
            emailStatus.textContent = 'Invalid email format';
            emailStatus.style.color = 'red';
            return;
        }

        emailStatus.textContent = 'Checking...';
        emailStatus.style.color = '#666';

        fetch('validate-email.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'email=' + encodeURIComponent(email)
        })
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                emailStatus.textContent = '✓ ' + data.message;
                emailStatus.style.color = 'green';
            } else {
                emailStatus.textContent = '✗ ' + data.message;
                emailStatus.style.color = 'red';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            emailStatus.textContent = 'Error checking email';
            emailStatus.style.color = 'red';
        });
    }

    /**
     * Handle form submission
     */
    function handleSubmit(e) {
        e.preventDefault();

        // Validate form
        if (!validateForm()) {
            return;
        }

        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.textContent = 'Registering...';

        // Prepare form data
        const formData = new FormData(form);

        // Submit via AJAX
        fetch('register.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            messageDiv.innerHTML = '';
            
            if (data.success) {
                // Show success message
                messageDiv.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                
                // Reset form
                form.reset();
                emailStatus.textContent = '';
                
                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = '/';
                }, 2000);
            } else {
                // Show error message
                messageDiv.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.textContent = 'Register';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            messageDiv.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Something went wrong. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            submitBtn.disabled = false;
            submitBtn.textContent = 'Register';
        });
    }

    /**
     * Validate form before submission
     */
    function validateForm() {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const program = document.getElementById('program').value;
        const year = document.getElementById('year').value;

        if (!name) {
            showError('Please enter your name');
            return false;
        }

        if (!email || !isValidEmail(email)) {
            showError('Please enter a valid email');
            return false;
        }

        if (!program) {
            showError('Please select your program');
            return false;
        }

        if (!year) {
            showError('Please select your year');
            return false;
        }

        return true;
    }

    /**
     * Show error message
     */
    function showError(message) {
        messageDiv.innerHTML = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    /**
     * Simple email validation
     */
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});
