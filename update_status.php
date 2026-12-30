<?php
include "auth.php";
$allowed = ['Pending', 'Preparing', 'Delivered', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['status'] ?? '', $allowed)) {
    $id = (int)$_POST['order_id'];
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE order_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $_POST['status'], $id);
    mysqli_stmt_execute($stmt);
}
header("Location: manage_orders.php");
exit;