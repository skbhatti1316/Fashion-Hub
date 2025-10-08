<?php
$servername = "localhost";
$username = "root"; // DB username
$password = "";     // DB password
$dbname = "clothing_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
