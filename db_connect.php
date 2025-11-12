<?php
$servername = "localhost";
$username = "root";      // default for XAMPP
$password = "";          // default is empty in XAMPP
$dbname = "ticket_booking_system";  // make sure this matches your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
