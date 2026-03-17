<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$email = 'admin@clothingstore.com';
$password = 'Admin@123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Delete existing admin if any
$db->query("DELETE FROM admins WHERE email = :email");
$db->bind(':email', $email);
$db->execute();

// Insert new admin
$db->query("INSERT INTO admins (name, email, password) VALUES (:name, :email, :password)");
$db->bind(':name', 'Super Admin');
$db->bind(':email', $email);
$db->bind(':password', $hashed);

if ($db->execute()) {
    echo "New admin created successfully!<br>";
    echo "Email: $email<br>";
    echo "Password: $password";
} else {
    echo "Failed to create admin";
}
?>
