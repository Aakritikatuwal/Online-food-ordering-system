<?php
session_start();
include "./database.php";

$message = "";

// When customer clicks Add to Cart
if (isset($_POST['add_to_cart'])) {

    $menu_id = (int) $_POST['menu_id'];
    $quantity = (int) $_POST['quantity'];

    if ($quantity < 1) {
        $quantity = 1;
    }

    // If food is already in cart, increase the quantity
    if (isset($_SESSION['cart'][$menu_id])) {
        $_SESSION['cart'][$menu_id] += $quantity;
    } else {
        $_SESSION['cart'][$menu_id] = $quantity;
    }

    $message = "Food added to cart.";
}

// Get all available food
$sql = "SELECT * FROM menu WHERE availability = 1";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>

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

        h1, .message {
            text-align: center;
            color: #8b2925;
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }

        .food {
            width: 250px;
            background-color: #fffaf0;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .food img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 8px;
        }

        .food input {
            width: 50px;
            padding: 8px;
        }

        .food button {
            background-color: #8b2925;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="customer_dashboard.php">Dashboard</a>
        <a href="checkout.php">Checkout</a>
    </div>

    <h1>Our Menu</h1>

    <p class="message"><?php echo $message; ?></p>

    <div class="menu">

        <?php while ($food = mysqli_fetch_assoc($result)) { ?>

            <div class="food">
                <img src="images/<?php echo htmlspecialchars($food['image'] ?? ""); ?>" alt="Food image">

                <h3><?php echo htmlspecialchars($food['menu_name']); ?></h3>
                <p><?php echo htmlspecialchars($food['menu_description'] ?? ""); ?></p>
                <p><b>Rs. <?php echo $food['menu_price']; ?></b></p>

                <form method="POST" action="">
                    <input type="hidden" name="menu_id" value="<?php echo $food['menu_id']; ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </div>

        <?php } ?>

    </div>

</body>
</html>
