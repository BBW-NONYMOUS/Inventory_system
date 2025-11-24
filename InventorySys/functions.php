<?php
// functions.php - Helper Functions

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function show_error($message) {
    return '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">' . sanitize($message) . '</div>';
}

function show_success($message) {
    return '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">' . sanitize($message) . '</div>';
}

function show_info($message) {
    return '<div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">' . sanitize($message) . '</div>';
}

function get_user($id, $conn) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    if (!$stmt) return null;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_all_users($conn) {
    $result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_all_products($conn) {
    $result = $conn->query("SELECT * FROM products WHERE is_active = 1 ORDER BY product_name ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_product($id, $conn) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    if (!$stmt) return null;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_all_transactions($conn, $limit = null) {
    $query = "SELECT t.*, p.product_name, u.username FROM transactions t 
              JOIN products p ON t.product_id = p.id 
              LEFT JOIN users u ON t.user_id = u.id 
              ORDER BY t.created_at DESC";
    if ($limit) $query .= " LIMIT " . intval($limit);
    
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_audit_logs($conn, $limit = 50) {
    $stmt = $conn->prepare("SELECT l.*, u.username FROM audit_logs l 
                           LEFT JOIN users u ON l.user_id = u.id 
                           ORDER BY l.created_at DESC LIMIT ?");
    if (!$stmt) return [];
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function log_audit($user_id, $action, $table_name, $record_id, $old_values, $new_values, $conn) {
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) return false;
    
    $old_json = json_encode($old_values);
    $new_json = json_encode($new_values);
    $stmt->bind_param("issiiss", $user_id, $action, $table_name, $record_id, $old_json, $new_json);
    return $stmt->execute();
}

function format_currency($amount) {
    return '$' . number_format($amount, 2);
}

function format_date($date) {
    return date('M d, Y', strtotime($date));
}

function format_datetime($datetime) {
    return date('M d, Y H:i A', strtotime($datetime));
}

function redirect($url, $message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header('Location: ' . $url);
    exit();
}

function get_session_message() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        
        if ($type === 'success') return show_success($message);
        elseif ($type === 'error') return show_error($message);
        else return show_info($message);
    }
    return '';
}

function generate_unique_id($prefix = '') {
    return $prefix . time() . mt_rand(1000, 9999);
}

function value_exists($table, $column, $value, $conn, $exclude_id = null) {
    $query = "SELECT COUNT(*) as count FROM $table WHERE $column = ?";
    if ($exclude_id) {
        $query .= " AND id != ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $value, $exclude_id);
    } else {
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $value);
    }
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['count'] > 0;
}

function get_low_stock_products($conn) {
    $result = $conn->query("SELECT * FROM products WHERE quantity <= reorder_level AND is_active = 1 ORDER BY quantity ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?>
