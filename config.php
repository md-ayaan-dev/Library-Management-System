<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to get user role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to sanitize input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars($data));
}

// Fine calculation: Rs 5 per day late
function calculateFine($due_date) {
    $due = new DateTime($due_date);
    $today = new DateTime();
    if ($today > $due) {
        $diff = $today->diff($due);
        return $diff->days * 5; // Rs 5 per day
    }
    return 0;
}
?>
