<?php
if(session_status()===PHP_SESSION_NONE) session_start();

require_once __DIR__.'/../includes/config.php';
require_once __DIR__.'/../includes/db.php';

header('Content-Type: application/json');
$session_id = session_id();

// Check if user is logged in
if(!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])){
    echo json_encode(['success'=>false,'login_required'=>true,'message'=>'Please login to add to wishlist']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    if($product_id <= 0) exit(json_encode(['success'=>false,'message'=>'Invalid product']));

    // Check if already exists
    if(isset($_SESSION['user_id'])){
        $db->query("SELECT id FROM wishlist WHERE user_id=:user_id AND product_id=:product_id");
        $db->bind(':user_id', $_SESSION['user_id']);
    } else {
        $db->query("SELECT id FROM wishlist WHERE session_id=:session_id AND product_id=:product_id");
        $db->bind(':session_id', $session_id);
    }
    $db->bind(':product_id', $product_id);
    $existing = $db->single();

    if($existing){
        // Remove
        if(isset($_SESSION['user_id'])){
            $db->query("DELETE FROM wishlist WHERE user_id=:user_id AND product_id=:product_id");
            $db->bind(':user_id', $_SESSION['user_id']);
        } else {
            $db->query("DELETE FROM wishlist WHERE session_id=:session_id AND product_id=:product_id");
            $db->bind(':session_id', $session_id);
        }
        $db->bind(':product_id', $product_id);
        $db->execute();
        echo json_encode(['success'=>true,'message'=>'Removed from wishlist','in_wishlist'=>false]);
    } else {
        // Add
        if(isset($_SESSION['user_id'])){
            $db->query("INSERT INTO wishlist (user_id, product_id) VALUES (:user_id,:product_id)");
            $db->bind(':user_id', $_SESSION['user_id']);
        } else {
            $db->query("INSERT INTO wishlist (session_id, product_id) VALUES (:session_id,:product_id)");
            $db->bind(':session_id', $session_id);
        }
        $db->bind(':product_id', $product_id);
        if($db->execute()){
            echo json_encode(['success'=>true,'message'=>'Added to wishlist','in_wishlist'=>true]);
        } else {
            echo json_encode(['success'=>false,'message'=>'Failed','in_wishlist'=>false]);
        }
    }
    exit;
}

echo json_encode(['success'=>false,'message'=>'Invalid request']);