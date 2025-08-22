/**
 * Car Dealership Website - Main JavaScript
 * Version: 1.0.0
 */

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS (Animate On Scroll)
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });

    // Back to top button functionality
    const backToTopButton = document.getElementById('backToTop');
    
    if (backToTopButton) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });

        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Initialize car image gallery if on car details page
    initCarGallery();

    // Initialize filter form
    initFilterForm();

    // Initialize buy/rent process
    initProcessSteps();
});

/**
 * Initialize car image gallery with thumbnails
 */
function initCarGallery() {
    const mainImage = document.getElementById('carMainImage');
    const thumbnails = document.querySelectorAll('.car-thumbnail');
    
    if (!mainImage || thumbnails.length === 0) return;
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Update main image source
            const newSrc = this.getAttribute('data-src');
            mainImage.style.backgroundImage = `url('${newSrc}')`;
            
            // Update active state
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
}

/**
 * Initialize filter form with dynamic model loading based on make
 */
function initFilterForm() {
    const makeSelect = document.getElementById('filterMake');
    const modelSelect = document.getElementById('filterModel');
    
    if (!makeSelect || !modelSelect) return;
    
    makeSelect.addEventListener('change', function() {
        const selectedMake = this.value;
        
        // Clear current models
        modelSelect.innerHTML = '<option value="">All Models</option>';
        
        if (!selectedMake) return;
        
        // Fetch models for selected make using AJAX
        fetch(`get_models.php?make=${encodeURIComponent(selectedMake)}`)
            .then(response => response.json())
            .then(models => {
                models.forEach(model => {
                    const option = document.createElement('option');
                    option.value = model;
                    option.textContent = model;
                    modelSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading models:', error));
    });
}

/**
 * Initialize process steps for buy/rent workflows
 */
function initProcessSteps() {
    const nextStepButtons = document.querySelectorAll('.btn-next-step');
    const prevStepButtons = document.querySelectorAll('.btn-prev-step');
    const processSteps = document.querySelectorAll('.process-step');
    const stepContents = document.querySelectorAll('.step-content');
    
    if (nextStepButtons.length === 0 || processSteps.length === 0) return;
    
    nextStepButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Get current and next step indices
            const currentStepIndex = parseInt(this.getAttribute('data-current-step'));
            const nextStepIndex = currentStepIndex + 1;
            
            // Validate current step if needed
            if (!validateStep(currentStepIndex)) {
                return false;
            }
            
            // Update steps and content visibility
            updateStepVisibility(currentStepIndex, nextStepIndex);
        });
    });
    
    prevStepButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Get current and previous step indices
            const currentStepIndex = parseInt(this.getAttribute('data-current-step'));
            const prevStepIndex = currentStepIndex - 1;
            
            // Update steps and content visibility
            updateStepVisibility(currentStepIndex, prevStepIndex);
        });
    });
    
    /**
     * Update step visibility and active states
     */
    function updateStepVisibility(currentIndex, newIndex) {
        // Update process steps
        processSteps.forEach((step, index) => {
            if (index < newIndex) {
                step.classList.add('completed');
                step.classList.remove('active');
            } else if (index === newIndex) {
                step.classList.add('active');
                step.classList.remove('completed');
            } else {
                step.classList.remove('active', 'completed');
            }
        });
        
        // Update step content visibility
        stepContents.forEach((content, index) => {
            if (index === newIndex) {
                content.style.display = 'block';
            } else {
                content.style.display = 'none';
            }
        });
    }
    
    /**
     * Validate form fields in the current step
     */
    function validateStep(stepIndex) {
        // Get all required fields in the current step
        const currentStepContent = stepContents[stepIndex];
        const requiredFields = currentStepContent.querySelectorAll('[required]');
        
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        return isValid;
    }
}

/**
 * Calculate rental price based on selected dates
 */
function calculateRentalPrice() {
    const pickupDate = document.getElementById('pickupDate').value;
    const returnDate = document.getElementById('returnDate').value;
    const pricePerDay = parseFloat(document.getElementById('pricePerDay').value);
    const totalPriceElement = document.getElementById('totalRentalPrice');
    
    if (!pickupDate || !returnDate || !pricePerDay) return;
    
    const pickupTime = new Date(pickupDate).getTime();
    const returnTime = new Date(returnDate).getTime();
    
    // Check if dates are valid
    if (isNaN(pickupTime) || isNaN(returnTime)) return;
    
    // Calculate number of days
    const daysDifference = Math.ceil((returnTime - pickupTime) / (1000 * 60 * 60 * 24));
    
    // Update total price if days are positive
    if (daysDifference > 0) {
        const totalPrice = (daysDifference * pricePerDay).toFixed(2);
        totalPriceElement.textContent = `$${totalPrice}`;
        document.getElementById('rentalDuration').value = daysDifference;
        document.getElementById('rentalAmount').value = totalPrice;
    } else {
        totalPriceElement.textContent = 'Please select valid dates';
    }
}

/**
 * Toggle favorite car status
 */
function toggleFavorite(carId, element) {
    fetch(`toggle_favorite.php?car_id=${carId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.status === 'added') {
                    element.classList.remove('far');
                    element.classList.add('fas', 'text-danger');
                } else {
                    element.classList.remove('fas', 'text-danger');
                    element.classList.add('far');
                }
            }
        })
        .catch(error => console.error('Error toggling favorite:', error));
}
