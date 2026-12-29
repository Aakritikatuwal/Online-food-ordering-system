<?php
session_start();
include "./database.php";
include "./order_functions.php";

// Customer must login first
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];

// Get cart food and total price
$items = getCartItems($conn);
$total = getCartTotal($items);

// If cart is empty, go back to menu
if (empty($items)) {
    header("Location: menu.php");
    exit;
}

// Get customer address and phone
$result = mysqli_query($conn, "SELECT * FROM customer WHERE customer_id = $customer_id");
$customer = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: rgb(235, 209, 160);
        }

        .navbar {
            background-color: #b51c17;
            padding: 18px 30px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .box {
            width: 85%;
            max-width: 500px;
            margin: 25px auto;
            padding: 25px;
            background-color: #fffaf0;
            border-radius: 12px;
            box-sizing: border-box;
        }

        h1, h2 {
            text-align: center;
            color: #8b2925;
        }

        textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #8b2925;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="customer_dashboard.php">Dashboard</a>
    </div>

    <div class="box">

        <h1>Checkout</h1>

        <?php foreach ($items as $item) { ?>
            <p>
                <?php echo htmlspecialchars($item['menu_name']); ?>
                x <?php echo $item['quantity']; ?>
                = Rs. <?php echo $item['subtotal']; ?>
            </p>
        <?php } ?>

        <h3>Total: Rs. <?php echo $total; ?></h3>

        <form method="POST" action="place_order.php">

            <p>Phone: <?php echo htmlspecialchars($customer['phone'] ?? ""); ?></p>

            <label>Delivery Address</label>
            <textarea name="address" maxlength="150" required><?php echo htmlspecialchars($customer['address'] ?? ""); ?></textarea>

            <label>Payment Method</label>
            <select name="payment_method">
                <option>Cash on Delivery</option>
            </select>

            <button type="submit" name="place_order">Place Order</button>

        </form>

    </div>

</body>
</html>
