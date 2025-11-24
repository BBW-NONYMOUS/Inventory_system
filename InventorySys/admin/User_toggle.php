<?php
require_once __DIR__ . '/../Config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../functions.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../Auth.php');
    exit();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed');
}
$conn->set_charset("utf8mb4");

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    $user = get_user($user_id, $conn);

    if ($user) {
        $new_status = $user['is_active'] ? 0 : 1;
        $stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_status, $user_id);
        $stmt->execute();
    }
}

header('Location: users.php');
exit();
?>
