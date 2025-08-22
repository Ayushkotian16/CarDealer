<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Transactions";
$current_page = "transactions";

// Ensure user is admin
require_admin();

// Process transaction status update if requested
if (isset($_GET['action']) && $_GET['action'] === 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $transaction_id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    // Validate status
    $valid_statuses = ['pending', 'completed', 'cancelled'];
    if (in_array($status, $valid_statuses)) {
        // Update transaction status
$stmt = mysqli_prepare($mysqli, "UPDATE transactions SET status = ?, updated_at = NOW() WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'si', $status, $transaction_id);
$result = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($result) {
    // If transaction is a purchase and status is completed, update car status to sold
    if ($status === 'completed') {
        $stmt = mysqli_prepare($mysqli, "SELECT type, car_id FROM transactions WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $transaction_id);
        mysqli_stmt_execute($stmt);
        $result2 = mysqli_stmt_get_result($stmt);
        $transaction = mysqli_fetch_assoc($result2);
        mysqli_free_result($result2);
        mysqli_stmt_close($stmt);
        
        if ($transaction && $transaction['type'] === 'purchase') {
            $stmt = mysqli_prepare($mysqli, "UPDATE cars SET status = 'sold', updated_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $transaction['car_id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } elseif ($transaction && $transaction['type'] === 'rental') {
            $stmt = mysqli_prepare($mysqli, "UPDATE cars SET status = 'rented', updated_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $transaction['car_id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    } elseif ($status === 'cancelled') {
        // If transaction is cancelled, update car status to available
        $stmt = mysqli_prepare($mysqli, "SELECT car_id FROM transactions WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $transaction_id);
        mysqli_stmt_execute($stmt);
        $result2 = mysqli_stmt_get_result($stmt);
        $transaction = mysqli_fetch_assoc($result2);
        mysqli_free_result($result2);
        mysqli_stmt_close($stmt);
        
        if ($transaction) {
            $stmt = mysqli_prepare($mysqli, "UPDATE cars SET status = 'available', updated_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $transaction['car_id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    
    // Log activity
    log_activity($mysqli, $_SESSION['user_id'], 'update_transaction', "Updated transaction ID: {$transaction_id} status to {$status}");
    
    $_SESSION['admin_alert_message'] = "Transaction status updated successfully.";
    $_SESSION['admin_alert_type'] = "success";
} else {
    $_SESSION['admin_alert_message'] = "Failed to update transaction status.";
    $_SESSION['admin_alert_type'] = "danger";
}
    } else {
        $_SESSION['admin_alert_message'] = "Invalid status.";
        $_SESSION['admin_alert_type'] = "danger";
    }
    
    // Redirect to prevent resubmission
    header("Location: transactions.php");
    exit;
}

// Process transaction deletion if requested
if (isset($_GET['delete'])) {
    $transaction_id = (int)$_GET['delete'];
    
    // Check if transaction exists
$stmt = mysqli_prepare($mysqli, "SELECT * FROM transactions WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $transaction_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$transaction = mysqli_fetch_assoc($result);
mysqli_free_result($result);
mysqli_stmt_close($stmt);

if ($transaction) {
    // Delete transaction
    $stmt = mysqli_prepare($mysqli, "DELETE FROM transactions WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $transaction_id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    if ($result) {
        // Log activity
        log_activity($mysqli, $_SESSION['user_id'], 'delete_transaction', "Deleted transaction ID: {$transaction_id}");
        
        $_SESSION['admin_alert_message'] = "Transaction deleted successfully.";
        $_SESSION['admin_alert_type'] = "success";
    } else {
        $_SESSION['admin_alert_message'] = "Failed to delete transaction.";
        $_SESSION['admin_alert_type'] = "danger";
    }
} else {
    $_SESSION['admin_alert_message'] = "Transaction not found.";
    $_SESSION['admin_alert_type'] = "danger";
}
    
    // Redirect to prevent resubmission
    header("Location: transactions.php");
    exit;
}

// Set filter variables
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Build query with filters
$query = "
    SELECT t.*, 
           c.make, c.model, c.year, 
           u.first_name, u.last_name, u.email
    FROM transactions t
    JOIN cars c ON t.car_id = c.id
    JOIN users u ON t.user_id = u.id
    WHERE 1=1
";

$params = [];

if (!empty($type_filter)) {
    $query .= " AND t.type = ?";
    $params[] = $type_filter;
}

if (!empty($status_filter)) {
    $query .= " AND t.status = ?";
    $params[] = $status_filter;
}

if (!empty($date_from)) {
    $query .= " AND DATE(t.created_at) >= ?";
    $params[] = $date_from;
}

if (!empty($date_to)) {
    $query .= " AND DATE(t.created_at) <= ?";
    $params[] = $date_to;
}

$query .= " ORDER BY t.created_at DESC";

// Execute query
$stmt = mysqli_prepare($mysqli, $query);

if (!empty($params)) {
    $types = str_repeat('s', count($params));
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$transactions = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $transactions[] = $row;
    }
    mysqli_free_result($result);
}
mysqli_stmt_close($stmt);

// Get transaction counts and totals by type and status
$stats_query = "
    SELECT 
        type, 
        status, 
        COUNT(*) as count,
        SUM(amount) as total
    FROM transactions
    GROUP BY type, status
";

$result = mysqli_query($mysqli, $stats_query);
$stats = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $stats[] = $row;
    }
    mysqli_free_result($result);
}

$transaction_stats = [
    'purchase' => [
        'completed' => ['count' => 0, 'total' => 0],
        'pending' => ['count' => 0, 'total' => 0],
        'cancelled' => ['count' => 0, 'total' => 0]
    ],
    'rental' => [
        'completed' => ['count' => 0, 'total' => 0],
        'pending' => ['count' => 0, 'total' => 0],
        'cancelled' => ['count' => 0, 'total' => 0]
    ]
];

foreach ($stats as $stat) {
    $transaction_stats[$stat['type']][$stat['status']] = [
        'count' => $stat['count'],
        'total' => $stat['total']
    ];
}

include '../includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Transactions</h1>
</div>

<!-- Transaction Stats -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Purchase Transactions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td><?php echo $transaction_stats['purchase']['completed']['count']; ?></td>
                                <td><?php echo format_price($transaction_stats['purchase']['completed']['total'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td><?php echo $transaction_stats['purchase']['pending']['count']; ?></td>
                                <td><?php echo format_price($transaction_stats['purchase']['pending']['total'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td><?php echo $transaction_stats['purchase']['cancelled']['count']; ?></td>
                                <td><?php echo format_price($transaction_stats['purchase']['cancelled']['total'] ?? 0); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Rental Transactions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td><?php echo $transaction_stats['rental']['completed']['count']; ?></td>
                                <td><?php echo format_price($transaction_stats['rental']['completed']['total'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td><?php echo $transaction_stats['rental']['pending']['count']; ?></td>
                                <td><?php echo format_price($transaction_stats['rental']['pending']['total'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td><?php echo $transaction_stats['rental']['cancelled']['count']; ?></td>
                                <td><?php echo format_price($transaction_stats['rental']['cancelled']['total'] ?? 0); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filter Transactions</h5>
    </div>
    <div class="card-body">
        <form action="transactions.php" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="type" class="form-label">Transaction Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="">All Types</option>
                    <option value="purchase" <?php echo $type_filter === 'purchase' ? 'selected' : ''; ?>>Purchase</option>
                    <option value="rental" <?php echo $type_filter === 'rental' ? 'selected' : ''; ?>>Rental</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label">From Date</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">To Date</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-12 text-end">
                <a href="transactions.php" class="btn btn-secondary me-2">Reset</a>
                <button type="submit" class="btn btn-primary">Apply Filters</button>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>User</th>
                        <th>Car</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No transactions found matching your criteria.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr data-transaction-id="<?php echo $transaction['id']; ?>">
                                <td><?php echo $transaction['id']; ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($transaction['created_at'])); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($transaction['first_name'] . ' ' . $transaction['last_name']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($transaction['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($transaction['year'] . ' ' . $transaction['make'] . ' ' . $transaction['model']); ?></td>
                                <td>
                                    <?php if ($transaction['type'] === 'purchase'): ?>
                                        <span class="badge bg-primary">Purchase</span>
                                    <?php elseif ($transaction['type'] === 'rental'): ?>
                                        <span class="badge bg-warning">Rental</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo format_price($transaction['amount']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['reference']); ?></td>
                                <td>
                                    <div class="dropdown">
                                        <?php
                                        $status_class = '';
                                        if ($transaction['status'] === 'completed') {
                                            $status_class = 'success';
                                        } elseif ($transaction['status'] === 'pending') {
                                            $status_class = 'warning';
                                        } elseif ($transaction['status'] === 'cancelled') {
                                            $status_class = 'danger';
                                        }
                                        ?>
                                        <button class="btn btn-sm btn-<?php echo $status_class; ?> dropdown-toggle transaction-status" type="button" id="dropdownStatus<?php echo $transaction['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?php echo ucfirst($transaction['status']); ?>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownStatus<?php echo $transaction['id']; ?>">
                                            <li><a class="dropdown-item <?php echo $transaction['status'] === 'pending' ? 'active' : ''; ?>" href="?action=update_status&id=<?php echo $transaction['id']; ?>&status=pending">Pending</a></li>
                                            <li><a class="dropdown-item <?php echo $transaction['status'] === 'completed' ? 'active' : ''; ?>" href="?action=update_status&id=<?php echo $transaction['id']; ?>&status=completed">Completed</a></li>
                                            <li><a class="dropdown-item <?php echo $transaction['status'] === 'cancelled' ? 'active' : ''; ?>" href="?action=update_status&id=<?php echo $transaction['id']; ?>&status=cancelled">Cancelled</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="#" class="btn btn-action btn-view" title="View" data-bs-toggle="modal" data-bs-target="#viewTransactionModal<?php echo $transaction['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="?delete=<?php echo $transaction['id']; ?>" class="btn btn-action btn-delete" title="Delete" data-confirm="Are you sure you want to delete this transaction? This action cannot be undone.">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- View Transaction Modal -->
                            <div class="modal fade" id="viewTransactionModal<?php echo $transaction['id']; ?>" tabindex="-1" aria-labelledby="viewTransactionModalLabel<?php echo $transaction['id']; ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="viewTransactionModalLabel<?php echo $transaction['id']; ?>">Transaction Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6 class="fw-bold">Transaction Information</h6>
                                                    <p><strong>ID:</strong> <?php echo $transaction['id']; ?></p>
                                                    <p><strong>Reference:</strong> <?php echo htmlspecialchars($transaction['reference']); ?></p>
                                                    <p><strong>Type:</strong> 
                                                        <?php if ($transaction['type'] === 'purchase'): ?>
                                                            <span class="badge bg-primary">Purchase</span>
                                                        <?php elseif ($transaction['type'] === 'rental'): ?>
                                                            <span class="badge bg-warning">Rental</span>
                                                        <?php endif; ?>
                                                    </p>
                                                    <p><strong>Amount:</strong> <?php echo format_price($transaction['amount']); ?></p>
                                                    <p><strong>Status:</strong> 
                                                        <?php if ($transaction['status'] === 'completed'): ?>
                                                            <span class="badge bg-success">Completed</span>
                                                        <?php elseif ($transaction['status'] === 'pending'): ?>
                                                            <span class="badge bg-warning">Pending</span>
                                                        <?php elseif ($transaction['status'] === 'cancelled'): ?>
                                                            <span class="badge bg-danger">Cancelled</span>
                                                        <?php endif; ?>
                                                    </p>
                                                    <p><strong>Created:</strong> <?php echo date('F j, Y g:i A', strtotime($transaction['created_at'])); ?></p>
                                                    <?php if ($transaction['updated_at']): ?>
                                                        <p><strong>Last Updated:</strong> <?php echo date('F j, Y g:i A', strtotime($transaction['updated_at'])); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="fw-bold">User Information</h6>
                                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($transaction['first_name'] . ' ' . $transaction['last_name']); ?></p>
                                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($transaction['email']); ?></p>
                                                    
                                                    <h6 class="fw-bold mt-4">Car Information</h6>
                                                    <p><strong>Car:</strong> <?php echo htmlspecialchars($transaction['year'] . ' ' . $transaction['make'] . ' ' . $transaction['model']); ?></p>
                                                    
                                                    <?php
                                                    // Get additional rental info if this is a rental
                                                    if ($transaction['type'] === 'rental') {
                                                        $stmt = $pdo->prepare("
                                                            SELECT * FROM rentals WHERE transaction_id = ?
                                                        ");
                                                        $stmt->execute([$transaction['id']]);
                                                        $rental = $stmt->fetch();
                                                        
                                                        if ($rental):
                                                    ?>
                                                        <h6 class="fw-bold mt-4">Rental Information</h6>
                                                        <p><strong>Pickup Date:</strong> <?php echo date('F j, Y', strtotime($rental['pickup_date'])); ?></p>
                                                        <p><strong>Return Date:</strong> <?php echo date('F j, Y', strtotime($rental['return_date'])); ?></p>
                                                        <p><strong>Duration:</strong> <?php echo $rental['duration']; ?> days</p>
                                                    <?php 
                                                        endif;
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <div class="dropdown">
                                                <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Update Status
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <li><a class="dropdown-item" href="?action=update_status&id=<?php echo $transaction['id']; ?>&status=pending">Mark as Pending</a></li>
                                                    <li><a class="dropdown-item" href="?action=update_status&id=<?php echo $transaction['id']; ?>&status=completed">Mark as Completed</a></li>
                                                    <li><a class="dropdown-item" href="?action=update_status&id=<?php echo $transaction['id']; ?>&status=cancelled">Mark as Cancelled</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
