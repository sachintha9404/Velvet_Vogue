<?php
// config.php - Database configuration only
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'velvet';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Initialize cart if not exists
if (!isset($_SESSION['user_id']) && !isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Your existing functions remain the same...
function validateUserSession($required_role = null) {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || !isset($_SESSION['login_time'])) {
        return false;
    }
    
    if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 86400)) {
        session_destroy();
        return false;
    }
    
    if ($required_role && $_SESSION['user_role'] !== $required_role) {
        return false;
    }
    
    return true;
}

function getCurrentUserRole() {
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'guest';
}

function checkAndUpdateDatabase($conn) {
    $check_sql = "SHOW COLUMNS FROM customer LIKE 'user_role'";
    $result = $conn->query($check_sql);
    
    if ($result->num_rows == 0) {
        $alter_sql = "ALTER TABLE customer ADD COLUMN user_role ENUM('customer', 'admin') DEFAULT 'customer'";
        if ($conn->query($alter_sql)) {
            $update_sql = "UPDATE customer SET user_role = 'admin' WHERE Customer_ID = 1 LIMIT 1";
            $conn->query($update_sql);
        }
    }
}

checkAndUpdateDatabase($conn);
?>