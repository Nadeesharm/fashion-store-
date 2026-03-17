<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

echo "=== DEBUG CART ===<br>";
echo "Session ID: " . session_id() . "<br><br>";

$session_id = session_id();

// Show cart table
$db->query("SELECT * FROM cart");
$all_cart = $db->resultSet();
echo "=== ALL CART ITEMS ===<br>";
if (count($all_cart) == 0) {
    echo "Cart table is empty<br>";
} else {
    foreach ($all_cart as $c) {
        echo "Session: " . $c['session_id'] . " | Product ID: " . $c['product_id'] . " | Qty: " . $c['quantity'] . "<br>";
    }
}

echo "<br>=== YOUR CART (session_id: $session_id) ===<br>";
$db->query("SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = :sid");
$db->bind(':sid', $session_id);
$my_items = $db->resultSet();

if (count($my_items) == 0) {
    echo "No items in your cart<br>";
} else {
    foreach ($my_items as $item) {
        echo $item['name'] . " - $" . $item['price'] . " x " . $item['quantity'] . "<br>";
    }
}
