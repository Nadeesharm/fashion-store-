<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'login_required' => true, 'message' => 'Please login to add to cart']);
    exit;
}

$session_id = session_id();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $size = isset($_POST['size']) ? $_POST['size'] : '';
    $color = isset($_POST['color']) ? $_POST['color'] : '';
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    // Check product exists
    $db->query("SELECT * FROM products WHERE id = :id AND status = 'active'");
    $db->bind(':id', $product_id);
    $product = $db->single();
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check existing cart item with same size/color
    $db->query("SELECT * FROM cart WHERE user_id = :user_id AND product_id = :product_id AND (size = :size OR (size = '' AND :size = '')) AND (color = :color OR (color = '' AND :color = ''))");
    $db->bind(':user_id', $_SESSION['user_id']);
    $db->bind(':product_id', $product_id);
    $db->bind(':size', $size);
    $db->bind(':color', $color);
    $existing = $db->single();
    
    if ($existing) {
        $new_qty = $existing['quantity'] + $quantity;
        $db->query("UPDATE cart SET quantity = :quantity WHERE id = :id");
        $db->bind(':quantity', $new_qty);
        $db->bind(':id', $existing['id']);
    } else {
        $db->query("INSERT INTO cart (user_id, session_id, product_id, quantity, size, color) VALUES (:user_id, :session_id, :product_id, :quantity, :size, :color)");
        $db->bind(':user_id', $_SESSION['user_id']);
        $db->bind(':session_id', $session_id);
        $db->bind(':product_id', $product_id);
        $db->bind(':quantity', $quantity);
        $db->bind(':size', $size);
        $db->bind(':color', $color);
    }
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Added to cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
