<?php
// Force include the database connection which will auto-create the rider user
include_once 'db_connect.php';

// Check if rider exists
$check_rider = "SELECT * FROM users WHERE username = 'rider'";a
$result = $conn->query($check_rider);

if ($result && $result->num_rows > 0) {
    echo "✅ <strong>Rider account already exists!</strong><br>";
    echo "Username: <strong>rider</strong><br>";
    echo "Password: <strong>rider123</strong><br><br>";
    echo "<a href='login.php'>← Back to Login</a>";
} else {
    echo "⚠️ Creating rider account...<br>";
    
    // Create rider account
    $rider_password = password_hash("rider123", PASSWORD_DEFAULT);
    $insert_rider = "INSERT INTO users (username, password, email, role) 
                    VALUES ('rider', '$rider_password', 'rider@cafe.com', 'rider')";
    
    if($conn->query($insert_rider)) {
        echo "✅ <strong>Rider account created successfully!</strong><br>";
        echo "Username: <strong>rider</strong><br>";
        echo "Password: <strong>rider123</strong><br><br>";
        echo "<a href='login.php'>← Go to Login</a>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
