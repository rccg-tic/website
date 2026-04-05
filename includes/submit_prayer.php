<?php
// includes/submit_prayer.php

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

// Get prayer text from the form
if (isset($_POST['prayer_text'])) {
    $prayer_text = $_POST['prayer_text'];

    // Insert prayer into the database
    $sql = "INSERT INTO prayer_requests (prayer_text) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $prayer_text);

    if ($stmt->execute()) {
        echo "Thank you for sharing your prayer!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Prayer text is required.";
}

$conn->close();
?>