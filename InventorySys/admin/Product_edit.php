<?php
header('Location: product_add.php' . (isset($_GET['id']) ? '?id=' . $_GET['id'] : ''));
exit();
?>
