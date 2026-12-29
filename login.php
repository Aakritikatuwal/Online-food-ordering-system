<?php
session_start();
include "../database.php";

$message = "";

if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        header("Location: add_food.php");
        exit;
    } else {
        $message = "Wrong username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: rgb(235, 209, 160);
        }

        .form-container {
            width: 350px;
            max-width: 80%;
            margin: 40px auto;
            padding: 30px;
            background-color: #fffaf0;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        h2, a {
            color: #8b2925;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 6px 0 16px;
            box-sizing: border-box;
        }

        input[type="submit"] {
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
    <div class="form-container">

        <h2>Admin Login</h2>
        <p><?php echo $message; ?></p>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <input type="submit" name="submit" value="Login">
        </form>

    </div>
</body>
</html>
