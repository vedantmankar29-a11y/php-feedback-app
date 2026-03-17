<?php
// config.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "feedback_db"; // [cite: 203]

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection [cite: 159-160]
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>