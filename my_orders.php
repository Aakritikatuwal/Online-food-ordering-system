<?php
session_start();
include "./database.php";

// Customer must login first
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];

// Get all orders of this customer, newest first
$sql = "SELECT orders.*, payment.payment_method, payment.payment_status
        FROM orders
        JOIN payment ON orders.order_id = payment.order_id
        WHERE orders.customer_id = $customer_id
        ORDER BY orders.order_id DESC";
$orders = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>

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
    </style>
</head>

<body>

    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="customer_dashboard.php">Dashboard</a>
    </div>

    <h1>My Orders</h1>

    <?php if (mysqli_num_rows($orders) == 0) { ?>
        <div class="box">You have no orders yet.</div>
    <?php } ?>

    <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

        <div class="box">

            <h2>Order #<?php echo $order['order_id']; ?></h2>

            <p>Date: <?php echo $order['order_date']; ?></p>
            <p>Address: <?php echo htmlspecialchars($order['delivery_address']); ?></p>

            <?php
            // Get the food of this order
            $order_id = $order['order_id'];
            $items = mysqli_query($conn, "SELECT menu.menu_name, order_items.quantity
                                          FROM order_items
                                          JOIN menu ON order_items.menu_id = menu.menu_id
                                          WHERE order_items.order_id = $order_id");

            while ($item = mysqli_fetch_assoc($items)) {
                echo "<p>" . htmlspecialchars($item['menu_name']) . " x " . $item['quantity'] . "</p>";
            }
            ?>

            <p><b>Total: Rs. <?php echo $order['total_amount']; ?></b></p>
            <p>Order Status: <b><?php echo $order['order_status']; ?></b></p>
            <p>Payment: <?php echo $order['payment_method']; ?> (<?php echo $order['payment_status']; ?>)</p>

        </div>

    <?php } ?>

</body>
</html>
