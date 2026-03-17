<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$session_id = session_id();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
    
    if ($cart_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid cart ID']);
        exit;
    }
    
    $db->query("DELETE FROM cart WHERE id = :id AND session_id = :session_id");
    $db->bind(':id', $cart_id);
    $db->bind(':session_id', $session_id);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Item removed']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to remove']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
