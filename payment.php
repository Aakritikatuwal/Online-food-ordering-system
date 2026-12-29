<?php
session_start();
include "../database.php";

// Only admin can open this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// When admin clicks Mark as Paid
if (isset($_POST['paid'])) {

    $payment_id = (int) $_POST['payment_id'];

    mysqli_query($conn, "UPDATE payment SET payment_status = 'Paid', payment_date = NOW()
                         WHERE payment_id = $payment_id");
}

// Get all payments, newest first
$sql = "SELECT payment.*, customer.name
        FROM payment
        JOIN orders ON payment.order_id = orders.order_id
        JOIN customer ON orders.customer_id = customer.customer_id
        ORDER BY payment.payment_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="navbar">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_food.php">Food</a>
        <a href="manage_orders.php">Orders</a>
        <a href="payment.php">Payments</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">

        <h1>Payments</h1>

        <table>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($payment = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td>#<?php echo $payment['order_id']; ?></td>
                    <td><?php echo htmlspecialchars($payment['name']); ?></td>
                    <td><?php echo $payment['payment_method']; ?></td>
                    <td>Rs. <?php echo $payment['payment_amount']; ?></td>
                    <td><?php echo $payment['payment_status']; ?></td>
                    <td>
                        <?php if ($payment['payment_status'] != "Paid") { ?>
                            <form method="POST" action="">
                                <input type="hidden" name="payment_id" value="<?php echo $payment['payment_id']; ?>">
                                <button type="submit" name="paid">Mark as Paid</button>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>

    </div>

</body>
</html>
