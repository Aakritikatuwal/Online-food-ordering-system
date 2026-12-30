<?php
session_start();

include "./database.php";   // same connection as menu.php

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];   // format: food_id => quantity
}

// Add, update and remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['food_id'] ?? 0);
    $qty    = (int)($_POST['quantity'] ?? 1);

    if ($id > 0) {
        if ($action === 'add' && $qty > 0) {
            $_SESSION['cart'][$id] = min(($_SESSION['cart'][$id] ?? 0) + $qty, 20);
        } elseif ($action === 'update' && isset($_SESSION['cart'][$id])) {
            if ($qty > 0) {
                $_SESSION['cart'][$id] = min($qty, 20);
            } else {
                unset($_SESSION['cart'][$id]);
            }
        } elseif ($action === 'remove') {
            unset($_SESSION['cart'][$id]);
        }
    }

    header("Location: cart.php");   // stops re-adding on page refresh
    exit;
}

// Get details of the food items in the cart
$items = [];
$total = 0;
$stmt = mysqli_prepare($conn, "SELECT menu_name AS name, menu_price AS price FROM menu WHERE menu_id = ?");

foreach ($_SESSION['cart'] as $id => $qty) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $food = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$food) {                    // food was deleted by admin
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $subtotal = $food['price'] * $qty;
    $total += $subtotal;
    $items[] = [
        'id' => $id,
        'name' => $food['name'],
        'price' => $food['price'],
        'qty' => $qty,
        'subtotal' => $subtotal
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Cart</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 750px; margin: 30px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        input[type=number] { width: 60px; }
    </style>
</head>
<body>
    <h2>My Cart</h2>

    <?php if (empty($items)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <table>
            <tr><th>Food</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td>Rs. <?= number_format($item['price'], 2) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="food_id" value="<?= $item['id'] ?>">
                        <input type="number" name="quantity" value="<?= $item['qty'] ?>" min="0" max="20">
                        <button type="submit">Update</button>
                    </form>
                </td>
                <td>Rs. <?= number_format($item['subtotal'], 2) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="food_id" value="<?= $item['id'] ?>">
                        <button type="submit">Remove</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <h3>Total: Rs. <?= number_format($total, 2) ?></h3>
    <?php endif; ?>

    <p><a href="menu.php">Back to Menu</a></p>
</body>
</html>