/**
 * Car Dealership Website - Form Validation
 * Version: 1.0.0
 */

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all forms with validation
    const forms = document.querySelectorAll('.needs-validation');
    
    // Add validation event listeners to all forms
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!validateForm(form)) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });

    // Add input event listeners for password confirmation
    const passwordInputs = document.querySelectorAll('input[type="password"][data-match]');
    passwordInputs.forEach(input => {
        const targetId = input.getAttribute('data-match');
        if (targetId) {
            input.addEventListener('input', function() {
                validatePasswordMatch(this, document.getElementById(targetId));
            });
            
            document.getElementById(targetId).addEventListener('input', function() {
                validatePasswordMatch(input, this);
            });
        }
    });

    // Add input event listeners for email validation
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('input', function() {
            validateEmail(this);
        });
    });

    // Add input event listeners for phone validation
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            validatePhone(this);
        });
    });

    // Add input event listeners for date validation
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        input.addEventListener('change', function() {
            validateDate(this);
        });
    });
});

/**
 * Validate the entire form
 */
function validateForm(form) {
    let isValid = true;
    
    // Check required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Check email fields
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value.trim() && !validateEmail(field)) {
            isValid = false;
        }
    });
    
    // Check password match
    const passwordInputs = form.querySelectorAll('input[type="password"][data-match]');
    passwordInputs.forEach(input => {
        const targetId = input.getAttribute('data-match');
        if (targetId) {
            const target = document.getElementById(targetId);
            if (!validatePasswordMatch(input, target)) {
                isValid = false;
            }
        }
    });
    
    // Check phone fields
    const phoneFields = form.querySelectorAll('input[type="tel"]');
    phoneFields.forEach(field => {
        if (field.value.trim() && !validatePhone(field)) {
            isValid = false;
        }
    });
    
    // Check date fields
    const dateFields = form.querySelectorAll('input[type="date"]');
    dateFields.forEach(field => {
        if (field.value.trim() && !validateDate(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Validate email format
 */
function validateEmail(input) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const isValid = emailRegex.test(input.value.trim());
    
    if (!isValid && input.value.trim()) {
        input.classList.add('is-invalid');
        
        // Update or create feedback message
        let feedback = input.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input.parentNode.insertBefore(feedback, input.nextSibling);
        }
        feedback.textContent = 'Please enter a valid email address.';
    } else {
        input.classList.remove('is-invalid');
    }
    
    return isValid;
}

/**
 * Validate password match
 */
function validatePasswordMatch(input1, input2) {
    const isValid = input1.value === input2.value;
    
    if (!isValid) {
        input1.classList.add('is-invalid');
        
        // Update or create feedback message
        let feedback = input1.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input1.parentNode.insertBefore(feedback, input1.nextSibling);
        }
        feedback.textContent = 'Passwords do not match.';
    } else {
        input1.classList.remove('is-invalid');
    }
    
    return isValid;
}

/**
 * Validate phone number format
 */
function validatePhone(input) {
    // Basic phone validation - adjust regex as needed for your specific requirements
    const phoneRegex = /^[\d\s\(\)\-\+]{10,15}$/;
    const isValid = phoneRegex.test(input.value.trim());
    
    if (!isValid && input.value.trim()) {
        input.classList.add('is-invalid');
        
        // Update or create feedback message
        let feedback = input.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input.parentNode.insertBefore(feedback, input.nextSibling);
        }
        feedback.textContent = 'Please enter a valid phone number.';
    } else {
        input.classList.remove('is-invalid');
    }
    
    return isValid;
}

/**
 * Validate date format and logic
 */
function validateDate(input) {
    const selectedDate = new Date(input.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    let isValid = true;
    let errorMessage = '';
    
    // Check if date is valid
    if (isNaN(selectedDate.getTime())) {
        isValid = false;
        errorMessage = 'Please enter a valid date.';
    } 
    // Check if date is in the past (for future dates like pickup date)
    else if (input.hasAttribute('data-future-only') && selectedDate < today) {
        isValid = false;
        errorMessage = 'Please select a future date.';
    }
    // Check if date is in the future (for past dates like birth date)
    else if (input.hasAttribute('data-past-only') && selectedDate > today) {
        isValid = false;
        errorMessage = 'Please select a past date.';
    }
    // Check if date is within minimum range
    else if (input.hasAttribute('data-min-date')) {
        const minDate = new Date(input.getAttribute('data-min-date'));
        if (selectedDate < minDate) {
            isValid = false;
            errorMessage = `Date must be on or after ${minDate.toLocaleDateString()}.`;
        }
    }
    // Check if date is within maximum range
    else if (input.hasAttribute('data-max-date')) {
        const maxDate = new Date(input.getAttribute('data-max-date'));
        if (selectedDate > maxDate) {
            isValid = false;
            errorMessage = `Date must be on or before ${maxDate.toLocaleDateString()}.`;
        }
    }
    
    // Update validation state
    if (!isValid) {
        input.classList.add('is-invalid');
        
        // Update or create feedback message
        let feedback = input.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input.parentNode.insertBefore(feedback, input.nextSibling);
        }
        feedback.textContent = errorMessage;
    } else {
        input.classList.remove('is-invalid');
    }
    
    // If this is a pickup or return date, recalculate rental price
    if (input.id === 'pickupDate' || input.id === 'returnDate') {
        calculateRentalPrice();
    }
    
    return isValid;
}

/**
 * Validate credit card information
 */
function validateCreditCard(input) {
    // Basic credit card validation - this is a simple check
    const cardNumber = input.value.replace(/\s+/g, '');
    
    // Check if it's all digits and a valid length
    const isValid = /^\d{13,19}$/.test(cardNumber) && luhnCheck(cardNumber);
    
    if (!isValid) {
        input.classList.add('is-invalid');
        
        // Update or create feedback message
        let feedback = input.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input.parentNode.insertBefore(feedback, input.nextSibling);
        }
        feedback.textContent = 'Please enter a valid credit card number.';
    } else {
        input.classList.remove('is-invalid');
    }
    
    return isValid;
}

/**
 * Luhn algorithm for credit card validation
 */
function luhnCheck(cardNumber) {
    let sum = 0;
    let doubleUp = false;
    
    for (let i = cardNumber.length - 1; i >= 0; i--) {
        let digit = parseInt(cardNumber.charAt(i));
        
        if (doubleUp) {
            digit *= 2;
            if (digit > 9) {
                digit -= 9;
            }
        }
        
        sum += digit;
        doubleUp = !doubleUp;
    }
    
    return (sum % 10) === 0;
}
