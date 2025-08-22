// Simple animation for booking form inputs and submission

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    const inputs = form.querySelectorAll('input, textarea');

    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.style.backgroundColor = '#fff8dc'; // light classic highlight
        });
        input.addEventListener('blur', () => {
            input.style.backgroundColor = '';
        });
    });

    form.addEventListener('submit', () => {
        // Simple fade out effect on submit button
        const submitBtn = form.querySelector('.btn-submit');
        submitBtn.style.transition = 'opacity 0.5s ease';
        submitBtn.style.opacity = '0.5';
        submitBtn.disabled = true;
    });
});
