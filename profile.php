
<?php
session_start();
include "./database.php";

// Check customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get logged-in customer information
$customer_id = $_SESSION['user_id'];

$sql = "SELECT * FROM customer WHERE customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$result = $stmt->get_result();
$customer = $result->fetch_assoc();

if (!$customer) {
    die("Customer information not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(204, 173, 115);
            margin: 0;
        }

        .navbar {
            background-color: #8b2925;
            padding: 18px 40px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: 450px;
            max-width: 85%;
            margin: 50px auto;
            background-color: #fffaf0;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #8b2925;
            margin-bottom: 25px;
        }

        .info {
            margin-bottom: 20px;
            color: #512b20;
        }

        .info p {
            margin: 7px 0;
        }

        .btn {
            display: block;
            text-align: center;
            background-color: #8b2925;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <a href="customer_dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">

        <h2>My Profile</h2>

        <div class="info">
            <p><strong>Customer Name:</strong></p>
            <p><?php echo htmlspecialchars($customer['name']); ?></p>
        </div>

        <div class="info">
            <p><strong>Email:</strong></p>
            <p><?php echo htmlspecialchars($customer['email']); ?></p>
        </div>

        <div class="info">
            <p><strong>Phone Number:</strong></p>
            <p><?php echo htmlspecialchars($customer['phone']); ?></p>
        </div>

        <div class="info">
            <p><strong>Address:</strong></p>
            <p><?php echo htmlspecialchars($customer['address']); ?></p>
        </div>

        <a href="customer_dashboard.php" class="btn">
            Back to Dashboard
        </a>

    </div>

</body>
</html>
