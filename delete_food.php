<?php
include "auth.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['menu_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM menu WHERE menu_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
header("Location: manage_food.php");
exit;