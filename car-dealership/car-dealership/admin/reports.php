<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Reports";
$current_page = "reports";

// Ensure user is admin
require_admin();

// Set charts flag for header
$include_charts = true;

// Get report type and date range
$report_type = isset($_GET['type']) ? $_GET['type'] : 'sales';
$period = isset($_GET['period']) ? $_GET['period'] : 'month';
$start_date = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d', strtotime('-12 months'));
$end_date = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');

// Get data for the selected report
$report_data = [];
$chart_labels = [];
$chart_values = [];
$chart_values2 = [];

if ($report_type === 'sales') {
    // Sales report
    $query = "
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m-01') as month,
            COUNT(*) as count,
            SUM(amount) as total
        FROM transactions
        WHERE type = 'purchase' AND status = 'completed'
        AND created_at BETWEEN ? AND ?
        GROUP BY DATE_FORMAT(created_at, '%Y-%m-01')
        ORDER BY month
    ";
    
$stmt = mysqli_prepare($mysqli, $query);
mysqli_stmt_bind_param($stmt, 'ss', $start_date, $end_date_with_time);
$end_date_with_time = $end_date . ' 23:59:59';
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report_data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $report_data[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_stmt_close($stmt);

foreach ($report_data as $row) {
    $chart_labels[] = date('M Y', strtotime($row['month']));
    $chart_values[] = $row['total'];
    $chart_values2[] = $row['count'];
}
} elseif ($report_type === 'rentals') {
    // Rentals report
    $query = "
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m-01') as month,
            COUNT(*) as count,
            SUM(amount) as total
        FROM transactions
        WHERE type = 'rental' AND status = 'completed'
        AND created_at BETWEEN ? AND ?
        GROUP BY DATE_FORMAT(created_at, '%Y-%m-01')
        ORDER BY month
    ";
    
$stmt = mysqli_prepare($mysqli, $query);
mysqli_stmt_bind_param($stmt, 'ss', $start_date, $end_date_with_time);
$end_date_with_time = $end_date . ' 23:59:59';
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report_data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $report_data[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_stmt_close($stmt);

foreach ($report_data as $row) {
    $chart_labels[] = date('M Y', strtotime($row['month']));
    $chart_values[] = $row['total'];
    $chart_values2[] = $row['count'];
}
} elseif ($report_type === 'users') {
    // User registrations report
    $query = "
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m-01') as month,
            COUNT(*) as count
        FROM users
        WHERE created_at BETWEEN ? AND ?
        GROUP BY DATE_FORMAT(created_at, '%Y-%m-01')
        ORDER BY month
    ";
    
$stmt = mysqli_prepare($mysqli, $query);
mysqli_stmt_bind_param($stmt, 'ss', $start_date, $end_date_with_time);
$end_date_with_time = $end_date . ' 23:59:59';
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report_data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $report_data[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_stmt_close($stmt);

foreach ($report_data as $row) {
    $chart_labels[] = date('M Y', strtotime($row['month']));
    $chart_values[] = $row['count'];
}
} elseif ($report_type === 'car_inventory') {
    // Car inventory report
    $query = "
        SELECT 
            make,
            COUNT(*) as count,
            COUNT(CASE WHEN status = 'available' THEN 1 END) as available,
            COUNT(CASE WHEN status = 'sold' THEN 1 END) as sold,
            COUNT(CASE WHEN status = 'rented' THEN 1 END) as rented
        FROM cars
        WHERE created_at BETWEEN ? AND ?
        GROUP BY make
        ORDER BY count DESC
    ";
    
$stmt = mysqli_prepare($mysqli, $query);
mysqli_stmt_bind_param($stmt, 'ss', $start_date, $end_date_with_time);
$end_date_with_time = $end_date . ' 23:59:59';
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$report_data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $report_data[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_stmt_close($stmt);

foreach ($report_data as $row) {
    $chart_labels[] = $row['make'];
    $chart_values[] = $row['available'];
    $chart_values2[] = $row['sold'] + $row['rented'];
}
}

// Get summary statistics
$sales_summary = mysqli_prepare($mysqli, "
    SELECT 
        COUNT(*) as count,
        SUM(amount) as total,
        AVG(amount) as average
    FROM transactions
    WHERE type = 'purchase' AND status = 'completed'
    AND created_at BETWEEN ? AND ?
");
mysqli_stmt_bind_param($sales_summary, 'ss', $start_date, $end_date_with_time);
$end_date_with_time = $end_date . ' 23:59:59';
mysqli_stmt_execute($sales_summary);
$result = mysqli_stmt_get_result($sales_summary);
$sales_stats = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_stmt_close($sales_summary);

$rentals_summary = mysqli_prepare($mysqli, "
    SELECT 
        COUNT(*) as count,
        SUM(amount) as total,
        AVG(amount) as average
    FROM transactions
    WHERE type = 'rental' AND status = 'completed'
    AND created_at BETWEEN ? AND ?
");
mysqli_stmt_bind_param($rentals_summary, 'ss', $start_date, $end_date_with_time);
mysqli_stmt_execute($rentals_summary);
$result = mysqli_stmt_get_result($rentals_summary);
$rentals_stats = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_stmt_close($rentals_summary);

$users_summary = mysqli_prepare($mysqli, "
    SELECT COUNT(*) as count
    FROM users
    WHERE created_at BETWEEN ? AND ?
");
mysqli_stmt_bind_param($users_summary, 'ss', $start_date, $end_date_with_time);
mysqli_stmt_execute($users_summary);
$result = mysqli_stmt_get_result($users_summary);
$users_stats = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_stmt_close($users_summary);

// Include admin header
include '../includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Reports</h1>
</div>

<!-- Report Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Report Options</h5>
    </div>
    <div class="card-body">
        <form action="reports.php" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="type" class="form-label">Report Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="sales" <?php echo $report_type === 'sales' ? 'selected' : ''; ?>>Sales Report</option>
                    <option value="rentals" <?php echo $report_type === 'rentals' ? 'selected' : ''; ?>>Rentals Report</option>
                    <option value="users" <?php echo $report_type === 'users' ? 'selected' : ''; ?>>User Registrations</option>
                    <option value="car_inventory" <?php echo $report_type === 'car_inventory' ? 'selected' : ''; ?>>Car Inventory</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="period" class="form-label">Period</label>
                <select class="form-select" id="period" name="period">
                    <option value="month" <?php echo $period === 'month' ? 'selected' : ''; ?>>Monthly</option>
                    <option value="quarter" <?php echo $period === 'quarter' ? 'selected' : ''; ?>>Quarterly</option>
                    <option value="year" <?php echo $period === 'year' ? 'selected' : ''; ?>>Yearly</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="dateRange" class="form-label">Date Range</label>
                <div class="input-group">
                    <input type="date" class="form-control" name="start" value="<?php echo $start_date; ?>">
                    <span class="input-group-text">to</span>
                    <input type="date" class="form-control" name="end" value="<?php echo $end_date; ?>">
                </div>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary">Generate Report</button>
                <a href="#" class="btn btn-secondary" onclick="window.print()">Print Report</a>
            </div>
        </form>
    </div>
</div>

<!-- Report Summary -->
<div class="row mb-4">
    <div class="col-md-4 mb-4">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-title">Total Sales</div>
            <div class="stat-value"><?php echo $sales_stats['count']; ?></div>
            <div class="stat-description">
                <?php echo format_price($sales_stats['total'] ?? 0); ?> (<?php echo format_price($sales_stats['average'] ?? 0); ?> avg)
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-key"></i>
            </div>
            <div class="stat-title">Total Rentals</div>
            <div class="stat-value"><?php echo $rentals_stats['count']; ?></div>
            <div class="stat-description">
                <?php echo format_price($rentals_stats['total'] ?? 0); ?> (<?php echo format_price($rentals_stats['average'] ?? 0); ?> avg)
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-title">New Users</div>
            <div class="stat-value"><?php echo $users_stats['count']; ?></div>
            <div class="stat-description">
                From <?php echo date('M d, Y', strtotime($start_date)); ?> to <?php echo date('M d, Y', strtotime($end_date)); ?>
            </div>
        </div>
    </div>
</div>

<!-- Report Chart -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <?php
            switch ($report_type) {
                case 'sales':
                    echo 'Sales Report';
                    break;
                case 'rentals':
                    echo 'Rentals Report';
                    break;
                case 'users':
                    echo 'User Registrations';
                    break;
                case 'car_inventory':
                    echo 'Car Inventory by Make';
                    break;
            }
            ?>
        </h5>
    </div>
    <div class="card-body">
        <div style="height: 400px;">
            <canvas id="reportChart"></canvas>
        </div>
    </div>
</div>

<!-- Report Data Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Report Data</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <?php if ($report_type === 'sales' || $report_type === 'rentals'): ?>
                            <th>Month</th>
                            <th>Transactions</th>
                            <th>Total Amount</th>
                            <th>Average Amount</th>
                        <?php elseif ($report_type === 'users'): ?>
                            <th>Month</th>
                            <th>New Users</th>
                        <?php elseif ($report_type === 'car_inventory'): ?>
                            <th>Make</th>
                            <th>Total</th>
                            <th>Available</th>
                            <th>Sold</th>
                            <th>Rented</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($report_data)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No data available for the selected period.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($report_data as $row): ?>
                            <tr>
                                <?php if ($report_type === 'sales' || $report_type === 'rentals'): ?>
                                    <td><?php echo date('F Y', strtotime($row['month'])); ?></td>
                                    <td><?php echo $row['count']; ?></td>
                                    <td><?php echo format_price($row['total']); ?></td>
                                    <td><?php echo format_price($row['total'] / $row['count']); ?></td>
                                <?php elseif ($report_type === 'users'): ?>
                                    <td><?php echo date('F Y', strtotime($row['month'])); ?></td>
                                    <td><?php echo $row['count']; ?></td>
                                <?php elseif ($report_type === 'car_inventory'): ?>
                                    <td><?php echo $row['make']; ?></td>
                                    <td><?php echo $row['count']; ?></td>
                                    <td><?php echo $row['available']; ?></td>
                                    <td><?php echo $row['sold']; ?></td>
                                    <td><?php echo $row['rented']; ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Chart
    const ctx = document.getElementById('reportChart').getContext('2d');
    
    <?php if ($report_type === 'sales' || $report_type === 'rentals'): ?>
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [
                    {
                        label: 'Total Amount ($)',
                        data: <?php echo json_encode($chart_values); ?>,
                        backgroundColor: 'rgba(52, 152, 219, 0.5)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 1,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Number of Transactions',
                        data: <?php echo json_encode($chart_values2); ?>,
                        type: 'line',
                        fill: false,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 2,
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        type: 'linear',
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Amount ($)'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        type: 'linear',
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        },
                        title: {
                            display: true,
                            text: 'Number of Transactions'
                        }
                    }
                }
            }
        });
    <?php elseif ($report_type === 'users'): ?>
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'New User Registrations',
                    data: <?php echo json_encode($chart_values); ?>,
                    backgroundColor: 'rgba(255, 159, 64, 0.5)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Users'
                        }
                    }
                }
            }
        });
    <?php elseif ($report_type === 'car_inventory'): ?>
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [
                    {
                        label: 'Available',
                        data: <?php echo json_encode($chart_values); ?>,
                        backgroundColor: 'rgba(46, 204, 113, 0.5)',
                        borderColor: 'rgba(46, 204, 113, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Sold/Rented',
                        data: <?php echo json_encode($chart_values2); ?>,
                        backgroundColor: 'rgba(231, 76, 60, 0.5)',
                        borderColor: 'rgba(231, 76, 60, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Cars'
                        }
                    }
                }
            }
        });
    <?php endif; ?>
});
</script>

<?php include '../includes/admin_footer.php'; ?>
