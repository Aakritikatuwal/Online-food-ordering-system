<?php
include "auth.php";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['menu_name']);
    $desc  = trim($_POST['menu_description']);
    $price = (float)$_POST['menu_price'];
    $image = "";

    // Optional picture upload
    if (!empty($_FILES['image']['name'])) {
        $ext  = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $info = @getimagesize($_FILES['image']['tmp_name']);
        if (!$info || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $error = "Upload a JPG, PNG or WEBP picture.";
        } else {
            if (!is_dir("../images")) mkdir("../images");
            $image = uniqid() . "." . $ext;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image)) {
                $error = "Picture upload failed.";
            }
        }
    }

    if (!$error && ($name === "" || $price <= 0)) {
        $error = "Enter a name and a valid price.";
    }
    if (!$error) {
        $stmt = mysqli_prepare($conn, "INSERT INTO menu (menu_name, menu_description, menu_price, image) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssds", $name, $desc, $price, $image);
        mysqli_stmt_execute($stmt);
        header("Location: manage_food.php");
        exit;
    }
}
page_top("Add Food");
?>
<p><?= e($error) ?></p>
<form method="post" enctype="multipart/form-data">
    <?php token_field(); ?>
    <input type="text" name="menu_name" placeholder="Food name" required><br>
    <textarea name="menu_description" placeholder="Description"></textarea><br>
    <input type="number" name="menu_price" placeholder="Price" step="0.01" min="1" required><br>
    <input type="file" name="image"><br>
    <button>Add Food</button>
</form>
</body></html>