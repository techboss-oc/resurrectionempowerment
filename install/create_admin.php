<?php
require_once '../config/config.php';

// Create Admin Script
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);

    $email = 'admin@resurrection.com';
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO admins (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Super Admin', $email, $hash, 'super_admin']);

    echo "Admin created successfully.<br>";
    echo "Email: $email<br>";
    echo "Password: $password";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
