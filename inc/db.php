<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'restaurant_booking';

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>