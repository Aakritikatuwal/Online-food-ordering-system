<?php
session_start();
include "../database.php";

// Only admin can open this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category = trim($_POST['category']);

    // Image details
    $image = time() . "_" . basename($_FILES['image']['name']);
    $tmp_name = $_FILES['image']['tmp_name'];
    $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

    if ($name == "" || !is_numeric($price) || $price <= 0) {

        $message = "Please enter a food name and a correct price.";

    } elseif (!in_array($extension, ["jpg", "jpeg", "png"])) {

        $message = "Only JPG and PNG images are allowed.";

    // Save the image in the images folder
    } elseif (!move_uploaded_file($tmp_name, "../images/" . $image)) {

        $message = "Image upload failed. Please try a smaller image.";

    } else {

        // Save the food in the menu table
        $stmt = $conn->prepare("INSERT INTO menu (menu_name, menu_description, menu_price, category, image)
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $description, $price, $category, $image);
        $stmt->execute();

        $message = "Food added successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food</title>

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

        <h2>Add Food</h2>
        <p><?php echo $message; ?></p>

        <form method="POST" action="" enctype="multipart/form-data">
            <label>Food Name</label>
            <input type="text" name="name" maxlength="50" required>

            <label>Description</label>
            <textarea name="description" maxlength="150"></textarea>

            <label>Price (Rs.)</label>
            <input type="number" name="price" min="1" step="0.01" required>

            <label>Category</label>
            <input type="text" name="category" maxlength="50">

            <label>Image</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png" required>

            <input type="submit" name="submit" value="Add Food">
        </form>

        <a href="../menu.php">View Menu</a>

    </div>
</body>
</html>
