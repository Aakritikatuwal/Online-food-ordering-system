<?php

// Shared by checkout.php and place_order.php.
// The cart is stored as: $_SESSION['cart'][menu_id] = quantity
// Names and prices always come from the database, never from the form.
function getCartItems($conn)
{
    $cart = $_SESSION['cart'] ?? [];
    $items = [];

    $stmt = $conn->prepare("SELECT menu_id, menu_name, menu_price FROM menu WHERE menu_id = ? AND availability = 1");

    foreach ($cart as $menu_id => $quantity) {

        $menu_id = (int) $menu_id;
        $quantity = (int) $quantity;

        if ($quantity < 1) {
            continue;
        }

        $stmt->bind_param("i", $menu_id);
        $stmt->execute();
        $food = $stmt->get_result()->fetch_assoc();

        // Skip food that was deleted or is not available
        if (!$food) {
            continue;
        }

        $food['quantity'] = $quantity;
        $food['subtotal'] = $food['menu_price'] * $quantity;
        $items[] = $food;
    }

    return $items;
}

function getCartTotal($items)
{
    return round(array_sum(array_column($items, 'subtotal')), 2);
}
