<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to write a review']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment = isset($_POST['comment']) ? sanitize($_POST['comment']) : '';
    
    if ($product_id <= 0 || $rating <= 0 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }
    
    if (empty($comment)) {
        echo json_encode(['success' => false, 'message' => 'Please write a comment']);
        exit;
    }
    
    // Check if product exists
    $db->query("SELECT id FROM products WHERE id = :id");
    $db->bind(':id', $product_id);
    if (!$db->single()) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check if user already reviewed
    $db->query("SELECT id FROM reviews WHERE user_id = :user_id AND product_id = :product_id");
    $db->bind(':user_id', $_SESSION['user_id']);
    $db->bind(':product_id', $product_id);
    if ($db->single()) {
        echo json_encode(['success' => false, 'message' => 'You have already reviewed this product']);
        exit;
    }
    
    // Insert review
    $db->query("INSERT INTO reviews (product_id, user_id, rating, comment, status) VALUES (:product_id, :user_id, :rating, :comment, 'pending')");
    $db->bind(':product_id', $product_id);
    $db->bind(':user_id', $_SESSION['user_id']);
    $db->bind(':rating', $rating);
    $db->bind(':comment', $comment);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Review submitted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit review']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
