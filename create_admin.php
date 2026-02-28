<?php
// create_admin.php
require_once 'config/database.php';

// New Admin Credentials
$name = 'Restaurant Owner';
$email = 'owner@restoo.com'; 
$password = 'owner123'; 

// Check if email already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo "<h1>Admin account '$email' already exists!</h1>";
} else {
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert Admin
    // Using 'admin' role
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    
    if ($stmt->execute([$name, $email, $hashed_password])) {
        echo "<div style='font-family: sans-serif; padding: 20px; background: #e0f7fa; border-radius: 8px;'>";
        echo "<h1 style='color: #006064;'>New Admin Created!</h1>";
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Password:</strong> $password</p>";
        echo "<br><a href='auth/login.php' style='background: #00838f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>Login Now</a>";
        echo "</div>";
    } else {
        echo "<h1>Error creating account.</h1>";
        print_r($stmt->errorInfo());
    }
}
?>
