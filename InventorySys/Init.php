<?php
require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function check_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header('Location: ../Auth.php');
        exit();
    }
}

function check_employee() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
        header('Location: ../Auth.php');
        exit();
    }
}

?>
