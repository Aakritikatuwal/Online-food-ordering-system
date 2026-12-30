<?php
include "auth.php";

function count_rows($conn, $sql) {
    return mysqli_fetch_row(mysqli_query($conn, $sql))[0];
}
page_top("Dashboard");
?>
<p>Total food items: <?= count_rows($conn, "SELECT COUNT(*) FROM menu") ?></p>
<p>Total orders: <?= count_rows($conn, "SELECT COUNT(*) FROM orders") ?></p>
<p>Pending orders: <?= count_rows($conn, "SELECT COUNT(*) FROM orders WHERE status = 'Pending'") ?></p>
</body></html>