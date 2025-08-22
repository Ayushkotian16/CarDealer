/**
 * Car Dealership Admin Panel - JavaScript
 * Version: 1.0.0
 */

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize datatables if present
    initDataTables();
    
    // Initialize delete confirmations
    initDeleteConfirmations();
    
    // Initialize image preview for file uploads
    initImagePreview();
    
    // Initialize date range picker if present
    initDateRangePicker();
});

/**
 * Initialize DataTables for better table functionality
 */
function initDataTables() {
    const tables = document.querySelectorAll('.datatable');
    
    if (tables.length === 0) return;
    
    tables.forEach(table => {
        $(table).DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                infoFiltered: "(filtered from _MAX_ total entries)"
            }
        });
    });
}

/**
 * Initialize delete confirmation functionality
 */
function initDeleteConfirmations() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const confirmMessage = this.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            const deleteUrl = this.getAttribute('href');
            
            if (confirm(confirmMessage)) {
                window.location.href = deleteUrl;
            }
        });
    });
}

/**
 * Initialize image preview for file uploads
 */
function initImagePreview() {
    const imageInputs = document.querySelectorAll('.image-upload');
    
    imageInputs.forEach(input => {
        const previewId = input.getAttribute('data-preview');
        if (!previewId) return;
        
        const previewElement = document.getElementById(previewId);
        if (!previewElement) return;
        
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewElement.style.backgroundImage = `url('${e.target.result}')`;
                    previewElement.style.display = 'block';
                };
                
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
}

/**
 * Initialize date range picker for reports
 */
function initDateRangePicker() {
    const dateRangeInput = document.getElementById('dateRange');
    
    if (!dateRangeInput) return;
    
    $(dateRangeInput).daterangepicker({
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate: moment(),
        locale: {
            format: 'YYYY-MM-DD'
        }
    }, function(start, end, label) {
        console.log("A date range was chosen: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
    });
}

/**
 * Filter data in reports by date range
 */
function filterByDateRange() {
    const dateRange = document.getElementById('dateRange').value;
    const reportType = document.getElementById('reportType').value;
    
    if (!dateRange || !reportType) return;
    
    const [startDate, endDate] = dateRange.split(' - ');
    
    window.location.href = `reports.php?type=${reportType}&start=${startDate}&end=${endDate}`;
}

/**
 * Update car status (available/sold/rented)
 */
function updateCarStatus(carId, newStatus) {
    // Use GET request to match backend in manage_cars.php
    window.location.href = `manage_cars.php?action=update_status&id=${carId}&status=${newStatus}`;
}

/**
 * Get the appropriate CSS class for a car status
 */
function getStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'available':
            return 'success';
        case 'sold':
            return 'danger';
        case 'rented':
            return 'warning';
        default:
            return 'secondary';
    }
}

/**
 * Update transaction status
 */
function updateTransactionStatus(transactionId, newStatus) {
    fetch(`update_transaction.php?id=${transactionId}&status=${newStatus}`, {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI
            const statusCell = document.querySelector(`tr[data-transaction-id="${transactionId}"] .transaction-status`);
            if (statusCell) {
                statusCell.textContent = newStatus;
                statusCell.className = `transaction-status badge bg-${getTransactionStatusClass(newStatus)}`;
            }
            
            // Show success message
            alert(`Transaction status updated to ${newStatus}`);
        } else {
            alert(`Error: ${data.message}`);
        }
    })
    .catch(error => {
        console.error('Error updating transaction status:', error);
        alert('An error occurred while updating the transaction status');
    });
}

/**
 * Get the appropriate CSS class for a transaction status
 */
function getTransactionStatusClass(status) {
    switch (status.toLowerCase()) {
        case 'completed':
            return 'success';
        case 'pending':
            return 'warning';
        case 'cancelled':
            return 'danger';
        default:
            return 'secondary';
    }
}
