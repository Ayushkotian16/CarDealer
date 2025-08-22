/**
 * Car Dealership Admin Panel - Chart Configurations
 * Version: 1.0.0
 */

// Color configuration
const chartColors = {
    primary: '#3498db',
    success: '#2ecc71',
    warning: '#f39c12',
    danger: '#e74c3c',
    info: '#3498db',
    light: '#ecf0f1',
    dark: '#2c3e50',
    gray: '#95a5a6',
    primaryLight: 'rgba(52, 152, 219, 0.2)',
    successLight: 'rgba(46, 204, 113, 0.2)',
    warningLight: 'rgba(243, 156, 18, 0.2)',
    dangerLight: 'rgba(231, 76, 60, 0.2)'
};

// Chart defaults
Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
Chart.defaults.font.size = 12;
Chart.defaults.color = '#95a5a6';

/**
 * Initialize sales chart (line chart)
 */
function initSalesChart(elementId, labels, salesData, rentalData) {
    const ctx = document.getElementById(elementId).getContext('2d');
    
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Car Sales',
                    data: salesData,
                    backgroundColor: chartColors.primaryLight,
                    borderColor: chartColors.primary,
                    borderWidth: 2,
                    pointBackgroundColor: chartColors.primary,
                    pointRadius: 4,
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Car Rentals',
                    data: rentalData,
                    backgroundColor: chartColors.successLight,
                    borderColor: chartColors.success,
                    borderWidth: 2,
                    pointBackgroundColor: chartColors.success,
                    pointRadius: 4,
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += '$' + context.parsed.y.toFixed(2);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });
}

/**
 * Initialize car inventory chart (pie chart)
 */
function initInventoryChart(elementId, availableCount, soldCount, rentedCount) {
    const ctx = document.getElementById(elementId).getContext('2d');
    
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Available', 'Sold', 'Rented'],
            datasets: [{
                data: [availableCount, soldCount, rentedCount],
                backgroundColor: [
                    chartColors.success,
                    chartColors.primary,
                    chartColors.warning
                ],
                borderColor: [
                    chartColors.success,
                    chartColors.primary,
                    chartColors.warning
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

/**
 * Initialize popular cars chart (horizontal bar chart)
 */
function initPopularCarsChart(elementId, labels, viewsData, purchasesData) {
    const ctx = document.getElementById(elementId).getContext('2d');
    
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Views',
                    data: viewsData,
                    backgroundColor: chartColors.primaryLight,
                    borderColor: chartColors.primary,
                    borderWidth: 1
                },
                {
                    label: 'Purchases/Rentals',
                    data: purchasesData,
                    backgroundColor: chartColors.successLight,
                    borderColor: chartColors.success,
                    borderWidth: 1
                }
            ]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    }
                },
                y: {
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }
            }
        }
    });
}

/**
 * Initialize monthly revenue comparison chart (bar chart)
 */
function initMonthlyComparisonChart(elementId, labels, currentYearData, previousYearData) {
    const ctx = document.getElementById(elementId).getContext('2d');
    
    if (!ctx) return;
    
    const currentYear = new Date().getFullYear();
    const previousYear = currentYear - 1;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: `${currentYear}`,
                    data: currentYearData,
                    backgroundColor: chartColors.primary,
                    borderColor: chartColors.primary,
                    borderWidth: 1
                },
                {
                    label: `${previousYear}`,
                    data: previousYearData,
                    backgroundColor: chartColors.gray,
                    borderColor: chartColors.gray,
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += '$' + context.parsed.y.toFixed(2);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });
}
