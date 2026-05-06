<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type == 'user') {
    deleteUser($conn, $id);
    header('Location: index.php?msg=deleted');
} elseif ($type == 'product') {
    deleteProduct($conn, $id);
    header('Location: products.php?msg=deleted');
} else {
    header('Location: index.php');
}
exit();
?>