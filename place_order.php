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

$items = getCartItems($conn);
$total = getCartTotal($items);

// Stop if the form was not submitted or the cart is empty
if (!isset($_POST['place_order']) || empty($items)) {
    header("Location: menu.php");
    exit;
}

$address = trim($_POST['address']);
$payment_method = "Cash on Delivery";

if ($address == "") {
    die("Please enter your address. <a href='checkout.php'>Go back</a>");
}

// Transaction: save everything together, or save nothing
$conn->begin_transaction();

try {

    // 1. Save the order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, delivery_address, total_amount) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $customer_id, $address, $total);
    $stmt->execute();

    // Get the id of the new order
    $order_id = $conn->insert_id;

    // 2. Save each food of the order
    foreach ($items as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item['menu_id'], $item['quantity'], $item['menu_price']);
        $stmt->execute();
    }

    // 3. Save the payment
    $stmt = $conn->prepare("INSERT INTO payment (order_id, payment_amount, payment_method) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $order_id, $total, $payment_method);
    $stmt->execute();

    $conn->commit();

} catch (Exception $e) {

    // Something failed, so cancel everything
    $conn->rollback();
    die("Order failed. <a href='checkout.php'>Try again</a>");
}

// Empty the cart
unset($_SESSION['cart']);

header("Location: my_orders.php");
exit;
?>
