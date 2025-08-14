<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hotel_booking_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection is not success: " . $conn->connect_error);
}
?>