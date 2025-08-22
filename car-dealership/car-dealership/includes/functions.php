<?php
// Start session if not already started
function start_session_if_not_started() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Check if user is logged in
function is_logged_in() {
    start_session_if_not_started();
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    start_session_if_not_started();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Redirect to specified page
function redirect($location) {
    header("Location: $location");
    exit;
}

// Sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Get all cars from database
function get_all_cars($mysqli, $limit = null, $offset = 0, $filters = []) {
    $query = "SELECT * FROM cars WHERE 1=1";
    $params = [];
    $types = '';
    $values = [];
    
    // Apply filters if any
    if (!empty($filters['make'])) {
        $query .= " AND make = ?";
        $types .= 's';
        $values[] = $filters['make'];
    }
    
    if (!empty($filters['model'])) {
        $query .= " AND model = ?";
        $types .= 's';
        $values[] = $filters['model'];
    }
    
    if (!empty($filters['year_min'])) {
        $query .= " AND year >= ?";
        $types .= 'i';
        $values[] = $filters['year_min'];
    }
    
    if (!empty($filters['year_max'])) {
        $query .= " AND year <= ?";
        $types .= 'i';
        $values[] = $filters['year_max'];
    }
    
    if (!empty($filters['price_min'])) {
        $query .= " AND price >= ?";
        $types .= 'd';
        $values[] = $filters['price_min'];
    }
    
    if (!empty($filters['price_max'])) {
        $query .= " AND price <= ?";
        $types .= 'd';
        $values[] = $filters['price_max'];
    }
    
    // Order by
    $query .= " ORDER BY id DESC";
    
    // Apply limit if provided
    if ($limit !== null) {
        $query .= " LIMIT ? OFFSET ?";
        $types .= 'ii';
        $values[] = $limit;
        $values[] = $offset;
    }
    
    $stmt = mysqli_prepare($mysqli, $query);
    if ($types) {
        mysqli_stmt_bind_param($stmt, $types, ...$values);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cars = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $cars;
}

// Get car by ID
function get_car_by_id($mysqli, $car_id) {
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM cars WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $car_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $car = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $car;
}

// Get user by ID
function get_user_by_id($mysqli, $user_id) {
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user;
}

// Get user by email
function get_user_by_email($mysqli, $email) {
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user;
}

// Format price
function format_price($price) {
    return '₹' . number_format($price, 2);
}

// Generate a random string for references
function generate_reference() {
    return strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));
}

// Get car makes for filter
function get_car_makes($mysqli) {
    $query = "SELECT DISTINCT make FROM cars ORDER BY make";
    $result = mysqli_query($mysqli, $query);
    $makes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $makes[] = $row['make'];
    }
    return $makes;
}

// Get car models for filter
function get_car_models($mysqli, $make = null) {
    $query = "SELECT DISTINCT model FROM cars";
    if ($make) {
        $query .= " WHERE make = '" . mysqli_real_escape_string($mysqli, $make) . "'";
    }
    $query .= " ORDER BY model";
    $result = mysqli_query($mysqli, $query);
    $models = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $models[] = $row['model'];
    }
    return $models;
}

// Log activity for admin panel
function log_activity($mysqli, $user_id, $action, $description) {
    $stmt = mysqli_prepare($mysqli, "INSERT INTO activity_logs (user_id, action, description, created_at) VALUES (?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, 'iss', $user_id, $action, $description);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Create transaction record
function create_transaction($mysqli, $user_id, $car_id, $type, $amount, $reference, $status = 'pending') {
    $stmt = mysqli_prepare($mysqli, "INSERT INTO transactions (user_id, car_id, type, amount, reference, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, 'iisdss', $user_id, $car_id, $type, $amount, $reference, $status);
    mysqli_stmt_execute($stmt);
    $insert_id = mysqli_insert_id($mysqli);
    mysqli_stmt_close($stmt);
    return $insert_id;
}

// Update transaction status
function update_transaction_status($mysqli, $transaction_id, $status) {
    $stmt = mysqli_prepare($mysqli, "UPDATE transactions SET status = ?, updated_at = NOW() WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'si', $status, $transaction_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Calculate rental price
function calculate_rental_price($car_price, $days) {
    // Basic calculation - can be enhanced with more complex logic
    $daily_rate = $car_price * 0.001; // 0.1% of car price as daily rate
    return $daily_rate * $days;
}

// Count total cars
function count_total_cars($mysqli, $filters = []) {
    $query = "SELECT COUNT(*) as count FROM cars WHERE 1=1";
    $types = '';
    $values = [];
    
    // Apply filters if any
    if (!empty($filters['make'])) {
        $query .= " AND make = ?";
        $types .= 's';
        $values[] = $filters['make'];
    }
    
    if (!empty($filters['model'])) {
        $query .= " AND model = ?";
        $types .= 's';
        $values[] = $filters['model'];
    }
    
    if (!empty($filters['year_min'])) {
        $query .= " AND year >= ?";
        $types .= 'i';
        $values[] = $filters['year_min'];
    }
    
    if (!empty($filters['year_max'])) {
        $query .= " AND year <= ?";
        $types .= 'i';
        $values[] = $filters['year_max'];
    }
    
    if (!empty($filters['price_min'])) {
        $query .= " AND price >= ?";
        $types .= 'd';
        $values[] = $filters['price_min'];
    }
    
    if (!empty($filters['price_max'])) {
        $query .= " AND price <= ?";
        $types .= 'd';
        $values[] = $filters['price_max'];
    }
    
    $stmt = mysqli_prepare($mysqli, $query);
    if ($types) {
        mysqli_stmt_bind_param($stmt, $types, ...$values);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $count;
}

// Get recent transactions
function get_recent_transactions($mysqli, $limit = 10) {
    $query = "
        SELECT t.*, c.make, c.model, c.year, u.first_name, u.last_name, u.email
        FROM transactions t
        JOIN cars c ON t.car_id = c.id
        JOIN users u ON t.user_id = u.id
        ORDER BY t.created_at DESC
        LIMIT ?
    ";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, 'i', $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $transactions = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $transactions;
}

// Get sales statistics for admin dashboard
function get_sales_statistics($mysqli, $period = 'month') {
    $query = "";
    
    if ($period === 'day') {
        $query = "
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as count,
                SUM(amount) as total
            FROM transactions
            WHERE type = 'purchase' AND status = 'completed'
            AND created_at >= CURDATE() - INTERVAL 7 DAY
            GROUP BY DATE(created_at)
            ORDER BY date
        ";
    } elseif ($period === 'month') {
        $query = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as date,
                COUNT(*) as count,
                SUM(amount) as total
            FROM transactions
            WHERE type = 'purchase' AND status = 'completed'
            AND created_at >= CURDATE() - INTERVAL 12 MONTH
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY date
        ";
    } elseif ($period === 'year') {
        $query = "
            SELECT 
                YEAR(created_at) as date,
                COUNT(*) as count,
                SUM(amount) as total
            FROM transactions
            WHERE type = 'purchase' AND status = 'completed'
            GROUP BY YEAR(created_at)
            ORDER BY date
        ";
    }
    
    $result = mysqli_query($mysqli, $query);
    $stats = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stats[] = $row;
    }
    return $stats;
}

// Get rental statistics for admin dashboard
function get_rental_statistics($mysqli, $period = 'month') {
    $query = "";
    
    if ($period === 'day') {
        $query = "
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as count,
                SUM(amount) as total
            FROM transactions
            WHERE type = 'rental' AND status = 'completed'
            AND created_at >= CURDATE() - INTERVAL 7 DAY
            GROUP BY DATE(created_at)
            ORDER BY date
        ";
    } elseif ($period === 'month') {
        $query = "
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as date,
                COUNT(*) as count,
                SUM(amount) as total
            FROM transactions
            WHERE type = 'rental' AND status = 'completed'
            AND created_at >= CURDATE() - INTERVAL 12 MONTH
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY date
        ";
    } elseif ($period === 'year') {
        $query = "
            SELECT 
                YEAR(created_at) as date,
                COUNT(*) as count,
                SUM(amount) as total
            FROM transactions
            WHERE type = 'rental' AND status = 'completed'
            GROUP BY YEAR(created_at)
            ORDER BY date
        ";
    }
    
    $result = mysqli_query($mysqli, $query);
    $stats = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stats[] = $row;
    }
    return $stats;
}
?>
