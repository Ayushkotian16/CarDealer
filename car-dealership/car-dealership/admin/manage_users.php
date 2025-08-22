<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Manage Users";
$current_page = "manage_users";

// Ensure user is admin
require_admin();

// Process user deletion if requested
if (isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    
    // Don't allow deleting yourself
    if ($user_id === (int)$_SESSION['user_id']) {
        $_SESSION['admin_alert_message'] = "You cannot delete your own account.";
        $_SESSION['admin_alert_type'] = "danger";
    } else {
// Check if user exists
$user = get_user_by_id($mysqli, $user_id);

if ($user) {
    // Delete user
    $stmt = mysqli_prepare($mysqli, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    if ($result) {
        // Log activity
        log_activity($mysqli, $_SESSION['user_id'], 'delete_user', "Deleted user: {$user['email']}");
        
        $_SESSION['admin_alert_message'] = "User deleted successfully.";
        $_SESSION['admin_alert_type'] = "success";
    } else {
        $_SESSION['admin_alert_message'] = "Failed to delete user.";
        $_SESSION['admin_alert_type'] = "danger";
    }
} else {
    $_SESSION['admin_alert_message'] = "User not found.";
    $_SESSION['admin_alert_type'] = "danger";
}
    }
    
    // Redirect to prevent resubmission
    header("Location: manage_users.php");
    exit;
}

// Process role update if requested
if (isset($_GET['action']) && $_GET['action'] === 'update_role' && isset($_GET['id']) && isset($_GET['role'])) {
    $user_id = (int)$_GET['id'];
    $role = $_GET['role'];
    
    // Don't allow changing your own role
    if ($user_id === (int)$_SESSION['user_id']) {
        $_SESSION['admin_alert_message'] = "You cannot change your own role.";
        $_SESSION['admin_alert_type'] = "danger";
    } else {
        // Validate role
        $valid_roles = ['admin', 'user'];
        if (in_array($role, $valid_roles)) {
// Update user role
$stmt = mysqli_prepare($mysqli, "UPDATE users SET role = ?, updated_at = NOW() WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'si', $role, $user_id);
$result = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($result) {
    // Log activity
    log_activity($mysqli, $_SESSION['user_id'], 'update_user_role', "Updated user ID: {$user_id} role to {$role}");
    
    $_SESSION['admin_alert_message'] = "User role updated successfully.";
    $_SESSION['admin_alert_type'] = "success";
} else {
    $_SESSION['admin_alert_message'] = "Failed to update user role.";
    $_SESSION['admin_alert_type'] = "danger";
}
        } else {
            $_SESSION['admin_alert_message'] = "Invalid role.";
            $_SESSION['admin_alert_type'] = "danger";
        }
    }
    
    // Redirect to prevent resubmission
    header("Location: manage_users.php");
    exit;
}

// Get all users with transaction count and total spent (removed last_login due to missing column)
$query = "
    SELECT 
        u.*, 
        COUNT(t.id) as transaction_count,
        SUM(CASE WHEN t.status = 'completed' THEN t.amount ELSE 0 END) as total_spent
    FROM users u
    LEFT JOIN transactions t ON u.id = t.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
";
$result = mysqli_query($mysqli, $query);
$users = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_free_result($result);
}

// Include admin header
include '../includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Manage Users</h1>
    <!-- Add User button removed as per request -->
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered</th>
                        <th>Last Login</th>
                        <th>Transactions</th>
                        <th>Total Spent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No users found in the database.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if (!empty($user['last_login'])): ?>
                                        <?php echo date('M d, Y H:i', strtotime($user['last_login'])); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $user['transaction_count']; ?></td>
                                <td><?php echo format_price($user['total_spent'] ?? 0); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<!-- Modal removed as per request -->

<script>
// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            // Check if password confirmation matches
            const password = form.querySelector('input[name="password"]');
            const confirmPassword = form.querySelector('input[name="confirm_password"]');
            
            if (password && confirmPassword && password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
                event.preventDefault();
                event.stopPropagation();
            } else if (confirmPassword) {
                confirmPassword.setCustomValidity('');
            }
            
            form.classList.add('was-validated');
        }, false);
    });
});
</script>

<?php include '../includes/admin_footer.php'; ?>
