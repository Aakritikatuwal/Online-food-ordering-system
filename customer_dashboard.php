
<?php
session_start();

// Check whether customer is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: rgb(235, 209, 160);
        }

        /* Navbar */
        .navbar {
            background-color: #b51c17;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            color: white;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        /* Dashboard */
        .container {
            width: 85%;
            margin: 50px auto;
            text-align: center;
        }

        .welcome {
            margin-bottom: 35px;
        }

        .welcome h1 {
            color: #512b20;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #593c2b;
        }

        /* Dashboard cards */
        .dashboard {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 750px;
            margin: auto;
        }

        .card {
            background-color: #fffaf0;
            padding: 35px 20px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .card h3 {
            color: #8b2925;
            margin-bottom: 12px;
        }

        .card p {
            color: #555;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            background-color: #8b2925;
            color: white;
            padding: 10px 22px;
            text-decoration: none;
            border-radius: 5px;
        }

        .card a:hover {
            background-color: #64201d;
        }

        /* Responsive design */
        @media (max-width: 600px) {
            .dashboard {
                grid-template-columns: 1fr;
            }

            .navbar {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <h2>Foodie</h2>

        <div>
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="container">

        <div class="welcome">
            <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
            <p>What would you like to eat today?</p>
        </div>

        <!-- Dashboard Options -->
        <div class="dashboard">

            <div class="card">
                <h3>View Menu</h3>
                <p>Explore our delicious food items.</p>
                <a href="menu.php">Explore Menu</a>
            </div>

            <div class="card">
                <h3>My Orders</h3>
                <p>View your previous food orders.</p>
                <a href="my_orders.php">View Orders</a>
            </div>

            <div class="card">
                <h3>My Profile</h3>
                <p>View your personal information.</p>
                <a href="profile.php">View Profile</a>
            </div>

            <div class="card">
                <h3>Logout</h3>
                <p>Logout from your account.</p>
                <a href="logout.php">Logout</a>
            </div>

        </div>
    </div>

</body>
</html>
