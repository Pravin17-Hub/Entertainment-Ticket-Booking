<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION["user_id"];
    $event_id = $_POST["event_id"];
    $sub_event_id = $_POST["sub_event_id"];
    $date = $_POST["date"];
    $slot = $_POST["slot"];
    $tickets = $_POST["tickets"];
    $price = $_POST["price"];
    $seat_numbers = implode(",", $_POST["seats"]);
    $amount = $tickets * $price;
    $ticket_id = strtoupper("TKT" . rand(10000, 99999));

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id, sub_event_id, date, slot, seat_numbers, tickets, amount, ticket_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisssids", $user_id, $event_id, $sub_event_id, $date, $slot, $seat_numbers, $tickets, $amount, $ticket_id);
    $stmt->execute();
}
?>

<?php include("includes/header.php"); ?>
<div class="text-center">
    <h3 class="text-success mb-3">🎉 Ticket Booked Successfully!</h3>
    <p><strong>Ticket ID:</strong> <?= $ticket_id ?></p>
    <p><strong>Seats:</strong> <?= $seat_numbers ?></p>
    <p><strong>Total Amount:</strong> ₹<?= $amount ?></p>
    <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
</div>
<?php include("includes/footer.php"); ?>
