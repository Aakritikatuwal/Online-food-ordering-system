<?php
include "auth.php";
$result = mysqli_query($conn, "SELECT * FROM menu ORDER BY menu_id");
page_top("Manage Food");
?>
<p><a href="add_food.php">+ Add Food</a></p>
<table>
    <tr><th>ID</th><th>Name</th><th>Price</th><th>Available</th><th>Action</th></tr>
    <?php while ($f = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $f['menu_id'] ?></td>
        <td><?= e($f['menu_name']) ?></td>
        <td>Rs. <?= e($f['menu_price']) ?></td>
        <td><?= $f['availability'] ? 'Yes' : 'No' ?></td>
        <td>
            <a href="edit_food.php?id=<?= $f['menu_id'] ?>">Edit</a>
            <form method="post" action="delete_food.php" style="display:inline">
                <?php token_field(); ?>
                <input type="hidden" name="menu_id" value="<?= $f['menu_id'] ?>">
                <button>Delete</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body></html>