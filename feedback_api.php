<?php
// Database connection
$host = "localhost";
$user = "root";   // default Laragon username
$pass = "";       // default Laragon password is empty
$db   = "openaipero";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO feedbacks (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Feedback submitted successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    echo "⚠️ Invalid request method.";
}

$conn->close();
?>
