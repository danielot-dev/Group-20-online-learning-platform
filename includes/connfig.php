<?php
// Start session for user login tracking
session_start();

// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default is empty password
define('DB_NAME', 'learning_platform');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to prevent encoding issues
mysqli_set_charset($conn, "utf8mb4");

// Helper function to execute queries safely
function db_query($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        // Log error but don't show to users
        error_log("Database Error: " . mysqli_error($conn));
        return false;
    }
    
    return $result;
}

// Helper function to fetch single row
function db_fetch_single($sql) {
    $result = db_query($sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return false;
}

// Helper function to fetch all rows
function db_fetch_all($sql) {
    $result = db_query($sql);
    $rows = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    
    return $rows;
}

// Sanitize user input to prevent SQL injection
function sanitize($input) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($input));
}
?>