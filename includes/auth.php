<?php
require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(SITE_URL . '/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

function loginUser($email, $password) {
    global $db;
    
    $db->query("SELECT * FROM users WHERE email = :email");
    $db->bind(':email', $email);
    $user = $db->single();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        return true;
    }
    return false;
}

function registerUser($name, $email, $password, $phone = '') {
    global $db;
    
    $db->query("SELECT id FROM users WHERE email = :email");
    $db->bind(':email', $email);
    if ($db->single()) {
        return false;
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $db->query("INSERT INTO users (name, email, phone, password) VALUES (:name, :email, :phone, :password)");
    $db->bind(':name', $name);
    $db->bind(':email', $email);
    $db->bind(':phone', $phone);
    $db->bind(':password', $hashedPassword);
    
    if ($db->execute()) {
        $_SESSION['user_id'] = $db->lastInsertId();
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        return true;
    }
    return false;
}

function loginAdmin($email, $password) {
    global $db;
    
    $db->query("SELECT * FROM admins WHERE email = :email");
    $db->bind(':email', $email);
    $admin = $db->single();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
    redirect(SITE_URL . '/index.php');
}

function logoutAdmin() {
    session_destroy();
    redirect(SITE_URL . '/admin/login.php');
}

function getCartCount() {
    global $db;
    $session_id = session_id();
    
    if (isset($_SESSION['user_id'])) {
        $db->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id");
        $db->bind(':user_id', $_SESSION['user_id']);
    } else {
        $db->query("SELECT SUM(quantity) as total FROM cart WHERE session_id = :session_id");
        $db->bind(':session_id', $session_id);
    }
    
    $result = $db->single();
    return $result['total'] ?? 0;
}

function addToCart($product_id, $quantity = 1, $size = '', $color = '') {
    global $db;
    $session_id = session_id();
    
    $db->query("SELECT * FROM products WHERE id = :id AND status = 'active'");
    $db->bind(':id', $product_id);
    $product = $db->single();
    
    if (!$product) {
        return false;
    }
    
    if (isset($_SESSION['user_id'])) {
        $db->query("SELECT * FROM cart WHERE user_id = :user_id AND product_id = :product_id AND size = :size AND color = :color");
        $db->bind(':user_id', $_SESSION['user_id']);
        $db->bind(':product_id', $product_id);
        $db->bind(':size', $size);
        $db->bind(':color', $color);
    } else {
        $db->query("SELECT * FROM cart WHERE session_id = :session_id AND product_id = :product_id AND size = :size AND color = :color");
        $db->bind(':session_id', $session_id);
        $db->bind(':product_id', $product_id);
        $db->bind(':size', $size);
        $db->bind(':color', $color);
    }
    
    $existing = $db->single();
    
    if ($existing) {
        $new_quantity = $existing['quantity'] + $quantity;
        $db->query("UPDATE cart SET quantity = :quantity WHERE id = :id");
        $db->bind(':quantity', $new_quantity);
        $db->bind(':id', $existing['id']);
    } else {
        if (isset($_SESSION['user_id'])) {
            $db->query("INSERT INTO cart (user_id, product_id, quantity, size, color) VALUES (:user_id, :product_id, :quantity, :size, :color)");
            $db->bind(':user_id', $_SESSION['user_id']);
        } else {
            $db->query("INSERT INTO cart (session_id, product_id, quantity, size, color) VALUES (:session_id, :product_id, :quantity, :size, :color)");
            $db->bind(':session_id', $session_id);
        }
        $db->bind(':product_id', $product_id);
        $db->bind(':quantity', $quantity);
        $db->bind(':size', $size);
        $db->bind(':color', $color);
    }
    
    return $db->execute();
}

function getCartItems() {
    global $db;
    $session_id = session_id();
    
    if (isset($_SESSION['user_id'])) {
        $db->query("SELECT c.*, p.name, p.price, p.discount_price, p.slug,
                    COALESCE((SELECT pi.image FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 'yes' LIMIT 1), '') as image
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.user_id = :user_id");
        $db->bind(':user_id', $_SESSION['user_id']);
    } else {
        $db->query("SELECT c.*, p.name, p.price, p.discount_price, p.slug,
                    COALESCE((SELECT pi.image FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 'yes' LIMIT 1), '') as image
                    FROM cart c 
                    JOIN products p ON c.product_id = p.id 
                    WHERE c.session_id = :session_id");
        $db->bind(':session_id', $session_id);
    }
    
    $items = $db->resultSet();
    
    // If no image, use placeholder
    foreach ($items as &$item) {
        if (empty($item['image'])) {
            $item['image'] = 'https://via.placeholder.com/300x400?text=No+Image';
        }
    }
    
    return $items;
}

function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    
    foreach ($items as $item) {
        $price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
        $total += $price * $item['quantity'];
    }
    
    return $total;
}

function removeFromCart($cart_id) {
    global $db;
    $session_id = session_id();
    
    $db->query("DELETE FROM cart WHERE id = :id AND session_id = :session_id");
    $db->bind(':session_id', $session_id);
    $db->bind(':id', $cart_id);
    
    return $db->execute();
}

function updateCartQuantity($cart_id, $quantity) {
    global $db;
    $session_id = session_id();
    
    if ($quantity <= 0) {
        return removeFromCart($cart_id);
    }
    
    $db->query("UPDATE cart SET quantity = :quantity WHERE id = :id AND session_id = :session_id");
    $db->bind(':session_id', $session_id);
    $db->bind(':quantity', $quantity);
    $db->bind(':id', $cart_id);
    
    return $db->execute();
}

function clearCart() {
    global $db;
    $session_id = session_id();
    
    $db->query("DELETE FROM cart WHERE session_id = :session_id");
    $db->bind(':session_id', $session_id);
    
    return $db->execute();
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
}

function createOrder($order_data, $items) {
    global $db;
    
    try {
        $db->beginTransaction();
        
        $db->query("INSERT INTO orders (user_id, order_number, name, email, phone, address, city, state, zip_code, country, payment_method, subtotal, shipping_cost, total, status) 
                    VALUES (:user_id, :order_number, :name, :email, :phone, :address, :city, :state, :zip_code, :country, :payment_method, :subtotal, :shipping_cost, :total, :status)");
        
        $db->bind(':user_id', $order_data['user_id'] ?? null);
        $db->bind(':order_number', $order_data['order_number']);
        $db->bind(':name', $order_data['name']);
        $db->bind(':email', $order_data['email']);
        $db->bind(':phone', $order_data['phone']);
        $db->bind(':address', $order_data['address']);
        $db->bind(':city', $order_data['city']);
        $db->bind(':state', $order_data['state']);
        $db->bind(':zip_code', $order_data['zip_code']);
        $db->bind(':country', $order_data['country']);
        $db->bind(':payment_method', $order_data['payment_method']);
        $db->bind(':subtotal', $order_data['subtotal']);
        $db->bind(':shipping_cost', $order_data['shipping_cost']);
        $db->bind(':total', $order_data['total']);
        $db->bind(':status', 'pending');
        
        $db->execute();
        $order_id = $db->lastInsertId();
        
        foreach ($items as $item) {
            $price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
            $subtotal = $price * $item['quantity'];
            
            $db->query("INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, size, color, subtotal) 
                        VALUES (:order_id, :product_id, :product_name, :product_image, :price, :quantity, :size, :color, :subtotal)");
            
            $db->bind(':order_id', $order_id);
            $db->bind(':product_id', $item['product_id']);
            $db->bind(':product_name', $item['name']);
            $db->bind(':product_image', $item['image']);
            $db->bind(':price', $price);
            $db->bind(':quantity', $item['quantity']);
            $db->bind(':size', $item['size']);
            $db->bind(':color', $item['color']);
            $db->bind(':subtotal', $subtotal);
            
            $db->execute();
            
            $db->query("UPDATE products SET stock = stock - :quantity WHERE id = :id");
            $db->bind(':quantity', $item['quantity']);
            $db->bind(':id', $item['product_id']);
            $db->execute();
        }
        
        clearCart();
        
        $db->commit();
        return $order_id;
        
    } catch (Exception $e) {
        $db->rollback();
        return false;
    }
}
