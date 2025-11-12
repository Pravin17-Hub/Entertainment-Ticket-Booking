<?php
session_start();
require_once("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION["user_id"];
    $movie = $_POST["movie"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $seats = (int)$_POST["seats"];
    $price = $seats * 250;
    $ticket_id = uniqid("TKT");

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, event, movie, date, time, seats, price, ticket_id) VALUES (?, 'Movie', ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssiis", $user_id, $movie, $date, $time, $seats, $price, $ticket_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Booking Successful! Your Ticket ID: $ticket_id'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Booking Failed!'); window.history.back();</script>";
    }
}
?>
