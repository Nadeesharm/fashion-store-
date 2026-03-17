<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$email = 'admin@clothingstore.com';
$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

echo "Password hash: " . $hashed . "<br>";

$db->query("SELECT * FROM admins WHERE email = :email");
$db->bind(':email', $email);
$admin = $db->single();

if ($admin) {
    echo "Admin found: " . $admin['email'] . "<br>";
    echo "Stored hash: " . $admin['password'] . "<br>";
    echo "Verify result: " . (password_verify($password, $admin['password']) ? 'TRUE' : 'FALSE') . "<br>";
} else {
    echo "Admin not found. Creating admin...<br>";
    
    $db->query("INSERT INTO admins (name, email, password) VALUES (:name, :email, :password)");
    $db->bind(':name', 'Admin');
    $db->bind(':email', $email);
    $db->bind(':password', $hashed);
    
    if ($db->execute()) {
        echo "Admin created successfully!<br>";
    } else {
        echo "Failed to create admin<br>";
    }
}
?>
