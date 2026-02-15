<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "automotive_placement";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
