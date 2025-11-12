<?php
session_start();
include 'db_connect.php'; // defines $conn

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

$user_id = $_SESSION['user_id'];
$event_name = "Fun Games";
$event_type = "fun_games";

// Fetch and sanitize form inputs
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$date = isset($_POST['date']) ? $_POST['date'] : '';
$time_slot = isset($_POST['time_slot']) ? $_POST['time_slot'] : '';
$price_per_ticket = 150;
$total_price = $quantity * $price_per_ticket;
$ticket_id = "TKT-" . strtoupper(bin2hex(random_bytes(5)));

// Insert booking
$stmt = $conn->prepare("INSERT INTO bookings (user_id, event_name, event_type, quantity, total_price,date, time_slot, ticket_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("issiidss", $user_id, $event_name, $event_type, $quantity, $total_price, $date, $time_slot, $ticket_id);
$success = $stmt->execute();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fun Games Booking Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('assets/images/colour.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif;
        }
        .confirmation-box {
            background-color: white;
            padding: 40px;
            margin: 80px auto;
            border-radius: 15px;
            max-width: 500px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        .emoji {
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="confirmation-box text-center">
        <?php if ($success): ?>
            <h2 class="mb-4 text-success"><span class="emoji">🎉</span> Booking Confirmed!</h2>
            <p><strong>Event:</strong> <?= htmlspecialchars($event_name) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($date) ?></p>
           
            <p><strong>Quantity:</strong> <?= $quantity ?></p>
            
            <p><strong>Total Price:</strong> ₹<?= $total_price ?></p>
            <p><strong>Ticket ID:</strong> <?= $ticket_id ?></p>
            <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
<a href="feedback.php" class="btn btn-success mt-3 ms-2">Give Feedback</a>
        <?php else: ?>
            <h2 class="text-danger">Booking Failed!</h2>
            <p><?= $conn->error ?></p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>

