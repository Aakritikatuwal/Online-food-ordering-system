<?php
include "auth.php";
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_id DESC");
page_top("Customer Orders");
?>
<table>
    <tr><th>ID</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr>
    <?php while ($o = mysqli_fetch_assoc($orders)): ?>
    <tr>
        <td><?= $o['order_id'] ?></td>
        <td><?= e($o['customer_name']) ?><br><?= e($o['phone']) ?><br><?= e($o['address']) ?></td>
        <td>
            <?php
            $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = " . (int)$o['order_id']);
            while ($i = mysqli_fetch_assoc($items)) {
                echo e($i['menu_name']) . " x " . (int)$i['quantity'] . "<br>";
            }
            ?>
        </td>
        <td>Rs. <?= e($o['total']) ?></td>
        <td>
            <form method="post" action="update_status.php">
                <?php token_field(); ?>
                <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                <select name="status">
                    <?php foreach (['Pending', 'Preparing', 'Delivered', 'Cancelled'] as $s): ?>
                        <option <?= $o['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <button>Update</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body></html>