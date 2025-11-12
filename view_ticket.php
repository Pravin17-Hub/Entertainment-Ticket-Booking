<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all bookings for the logged-in user
$query = "SELECT * FROM bookings WHERE user_id = '$user_id' ORDER BY booked_on DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Booked Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/images/view-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }
        .container {
            margin-top: 60px;
        }
        .ticket-card {
            background: rgba(0,0,0,0.8);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 0 12px rgba(255,255,255,0.1);
        }
        .ticket-card h5 {
            font-weight: bold;
            color: #00d4ff;
        }
        .ticket-detail {
            margin: 5px 0;
        }
        .btn-back {
            background: #ffc107;
            border: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .btn-back:hover {
            background: #e0a800;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">🎟️ My Booked Tickets</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="ticket-card">
                <h5>🎬 <?= htmlspecialchars($row['movie_name']) ?></h5>
                <p class="ticket-detail">📅 <strong>Date:</strong> <?= $row['date'] ?></p>
                <p class="ticket-detail">⏰ <strong>Time:</strong> <?= $row['timing'] ?></p>
                <p class="ticket-detail">💺 <strong>Seats:</strong> <?= $row['seat_numbers'] ?></p>
                <p class="ticket-detail">💰 <strong>Total:</strong> ₹<?= $row['total_amount'] ?></p>
                <p class="ticket-detail">🎫 <strong>Ticket ID:</strong> <?= $row['ticket_id'] ?></p>
                <p class="ticket-detail">📥 <strong>Booked On:</strong> <?= $row['booked_on'] ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-warning text-dark text-center">
            You have not booked any tickets yet.
        </div>
    <?php endif; ?>

    <div class="text-center">
        <a href="dashboard.php" class="btn btn-back">⬅️ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
