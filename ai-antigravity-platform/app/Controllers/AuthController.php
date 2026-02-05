<?php
// app/Controllers/AuthController.php

require_once '../../config/database.php';

class AuthController {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $company_name = $_POST['company_name'];
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            try {
                $this->conn->beginTransaction();

                // 1. Create Tenant
                $stmt = $this->conn->prepare("INSERT INTO tenants (company_name) VALUES (:name)");
                $stmt->bindParam(':name', $company_name);
                $stmt->execute();
                $tenant_id = $this->conn->lastInsertId();

                // 2. Create User (Company Admin)
                $stmt = $this->conn->prepare("INSERT INTO users (tenant_id, username, email, password_hash, role) VALUES (:tenant_id, :username, :email, :password, 'company_admin')");
                $stmt->bindParam(':tenant_id', $tenant_id);
                $stmt->bindParam(':username', $full_name);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $password);
                $stmt->execute();

                // 3. Assign Default Free Plan
                $stmt = $this->conn->prepare("INSERT INTO tenant_subscriptions (tenant_id, plan_id, start_date) VALUES (:tenant_id, 1, CURDATE())");
                $stmt->bindParam(':tenant_id', $tenant_id);
                $stmt->execute();

                $this->conn->commit();

                session_start();
                $_SESSION['user_id'] = $this->conn->lastInsertId();
                $_SESSION['tenant_id'] = $tenant_id;
                $_SESSION['role'] = 'company_admin';
                
                header("Location: ../../views/dashboard/index.php");
            } catch (Exception $e) {
                $this->conn->rollBack();
                session_start();
                $_SESSION['error'] = "Registration failed: " . $e->getMessage();
                header("Location: ../../views/auth/register.php");
            }
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['tenant_id'] = $user['tenant_id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];

                header("Location: ../../views/dashboard/index.php");
            } else {
                session_start();
                $_SESSION['error'] = "Invalid email or password.";
                header("Location: ../../views/auth/login.php");
            }
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: ../../index.php");
    }
}

// Route the action
$auth = new AuthController();
$action = $_GET['action'] ?? '';

if ($action == 'register') {
    $auth->register();
} elseif ($action == 'login') {
    $auth->login();
} elseif ($action == 'logout') {
    $auth->logout();
}
?>
