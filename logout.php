<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Store cart data temporarily if exists (for guest users)
$cart_data = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Unset all session variables
$_SESSION = array();

// Restore cart data for guest users
$_SESSION['cart'] = $cart_data;

// If it's desired to kill the session, also delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Start a new session for guest users with cart
session_start();
$_SESSION['cart'] = $cart_data;

// Clear any cached pages
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect to home page
header("Location: home.php");
exit();
?>