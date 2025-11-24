<?php
require_once __DIR__ . '/init.php';

session_unset();
session_destroy();

$_SESSION = [];
header('Location: index.php');
exit();
?>
