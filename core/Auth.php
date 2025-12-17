<?php
require_once __DIR__ . '/../config/database.php';

class Auth
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function register($data)
    {
        // Validate
        if (empty($data['email']) || empty($data['password']) || empty($data['full_name'])) {
            return ['status' => false, 'message' => 'All fields are required.'];
        }

        // Check if email exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            return ['status' => false, 'message' => 'Email already registered.'];
        }

        // Hash password
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

        // Insert user
        $stmt = $this->pdo->prepare("INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$data['full_name'], $data['email'], $hashed_password, $data['phone'] ?? null])) {
            return ['status' => true, 'message' => 'Registration successful. Please login.'];
        }

        return ['status' => false, 'message' => 'Registration failed. Please try again.'];
    }

    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                return ['status' => false, 'message' => 'Account is suspended.'];
            }

            // Set Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = 'user'; // Default role

            // Check if admin (simple check, ideally we have separate table or role column)
            // The schema has a separate 'admins' table. 
            // So if we are logging in as user, we check users table.
            // If we are logging in as admin, we should check admins table.
            // For now, let's assume this is user login.

            return ['status' => true, 'message' => 'Login successful.'];
        }

        return ['status' => false, 'message' => 'Invalid email or password.'];
    }

    public function adminLogin($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['role'] = $admin['role'];
            return ['status' => true, 'message' => 'Admin login successful.'];
        }

        return ['status' => false, 'message' => 'Invalid admin credentials.'];
    }

    public function logout()
    {
        session_destroy();
        return ['status' => true, 'message' => 'Logged out successfully.'];
    }
}
