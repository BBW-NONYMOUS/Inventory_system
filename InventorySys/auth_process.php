<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    $_SESSION['error'] = 'Database connection failed: ' . $conn->connect_error;
    header('Location: Auth.php');
    exit();
}
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Auth.php');
    exit();
}

$username = sanitize($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$login_role = sanitize($_POST['login_role'] ?? 'employee');

if (empty($username) || empty($password)) {
    $_SESSION['error'] = 'Username and password are required!';
    header('Location: Auth.php');
    exit();
}

// Validate login role
if (!in_array($login_role, ['admin', 'employee'])) {
    $_SESSION['error'] = 'Invalid role selected!';
    header('Location: Auth.php');
    exit();
}

$stmt = $conn->prepare("SELECT id, username, password, role, is_active FROM users WHERE username = ?");
if (!$stmt) {
    $_SESSION['error'] = 'Database error occurred: ' . $conn->error;
    header('Location: Auth.php');
    exit();
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (!$user['is_active']) {
        $_SESSION['error'] = 'Your account has been disabled. Please contact administrator.';
        header('Location: Auth.php');
        exit();
    }

    // Check if user's role matches the selected login role
    if ($user['role'] !== $login_role) {
        $_SESSION['error'] = 'Your account role (' . ucfirst($user['role']) . ') does not match the selected login role!';
        header('Location: Auth.php');
        exit();
    }

    if (verify_password($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_activity'] = time();

        if ($user['role'] === 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: employee/dashboard.php');
        }
        exit();
    } else {
        $_SESSION['error'] = 'Incorrect password!';
        header('Location: Auth.php');
        exit();
    }
} else {
    $_SESSION['error'] = 'Username not found!';
    header('Location: Auth.php');
    exit();
}

?>
