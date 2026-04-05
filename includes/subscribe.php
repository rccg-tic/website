<?php
// includes/subscribe.php

// Database configuration
$servername = "your_server_name";
$username = "your_username";
$password = "your_password";
$dbname = "your_database_name";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get email from the form
if (isset($_POST['email'])) {
    $email = $_POST['email'];

    // Insert email into the database
    $sql = "INSERT INTO subscribers (email) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        echo "Thank you for subscribing!";
    } else {
        if ($conn->errno == 1062) {
            echo "You are already subscribed.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
} else {
    echo "Email is required.";
}

$conn->close();
?>