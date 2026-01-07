<?php
include 'includes/config.php';

echo "<h2>Database Connection Test</h2>";

if ($conn) {
    echo "✅ Connected to database successfully!<br>";
    
    // Test query
    $result = mysqli_query($conn, "SELECT COUNT(*) as user_count FROM users");
    $row = mysqli_fetch_assoc($result);
    
    echo "✅ Found " . $row['user_count'] . " users in database<br>";
    
    // List all tables
    $tables = mysqli_query($conn, "SHOW TABLES");
    echo "✅ Tables in database:<br>";
    while ($table = mysqli_fetch_array($tables)) {
        echo "- " . $table[0] . "<br>";
    }
} else {
    echo "❌ Connection failed!";
}
?>