document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('grievanceForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Phone number validation
            const phone = document.getElementById('phone');
            if (phone.value && !/^\d{10}$/.test(phone.value)) {
                showError(phone, 'Please enter a valid 10-digit phone number');
                isValid = false;
            }
            
            // Email validation
            const email = document.getElementById('email');
            if (email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                showError(email, 'Please enter a valid email address');
                isValid = false;
            }
            
            // File size validation
            const fileInput = document.getElementById('attachment');
            if (fileInput.files.length > 0) {
                const fileSize = fileInput.files[0].size / 1024 / 1024; // in MB
                if (fileSize > 5) {
                    showError(fileInput, 'File size should not exceed 5MB');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
    
    function showError(element, message) {
        element.classList.add('is-invalid');
        
        let errorDiv = element.nextElementSibling;
        if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            element.parentNode.insertBefore(errorDiv, element.nextSibling);
        }
        errorDiv.textContent = message;
        
        element.addEventListener('input', function() {
            this.classList.remove('is-invalid');
        }, { once: true });
    }
    
    // Character counter for description
    const description = document.getElementById('description');
    if (description) {
        const counter = document.createElement('small');
        counter.className = 'text-muted float-end';
        description.parentNode.appendChild(counter);
        
        description.addEventListener('input', function() {
            const remaining = 2000 - this.value.length;
            counter.textContent = `${remaining} characters remaining`;
            
            if (remaining < 0) {
                this.value = this.value.substring(0, 2000);
                counter.textContent = '0 characters remaining';
            }
        });
    }
});