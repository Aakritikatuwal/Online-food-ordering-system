<?php
session_start();
include __DIR__ . "/../database.php";

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    die("Invalid request. Go back and refresh the page.");
}
if (basename($_SERVER['PHP_SELF']) !== 'login.php' && empty($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

function e($text) { return htmlspecialchars((string)$text); }
function token_field() { echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }

function page_top($title) {
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . $title . '</title><link rel="stylesheet" href="../style.css"></head><body>';
    if (!empty($_SESSION['admin_id'])) {
        echo '<nav><a href="dashboard.php">Dashboard</a><a href="manage_food.php">Food</a><a href="manage_orders.php">Orders</a><a href="login.php?logout=1">Logout</a><a href="../index.php">View Site</a></nav>';
    }
    echo "<main class=\"form\"><h2>$title</h2>";
}