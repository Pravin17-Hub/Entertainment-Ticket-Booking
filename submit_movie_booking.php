<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("includes/db.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$movie = $_POST['movie_name'];
$timing = $_POST['timing'];
$date = $_POST['date'];
$seat_numbers = isset($_POST['seat_numbers']) ? $_POST['seat_numbers'] : '';
$seats_array = explode(',', $seat_numbers);
$seats_count = count($seats_array);
$price_per_ticket = 250;
$total_amount = $seats_count * $price_per_ticket;
$ticket_id = strtoupper(substr(md5(time()), 0, 10));

// Insert booking
$query = "INSERT INTO bookings (user_id, event_name, movie_name, timing, date, seats, seat_numbers, total_amount, ticket_id)
VALUES ('$user_id', 'Movie', '$movie', '$timing', '$date', '$seats_count', '$seat_numbers', '$total_amount', '$ticket_id')";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/images/movies.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
        .confirmation-box {
            background: rgba(255, 255, 255, 0.95);
            max-width: 600px;
            margin: 80px auto;
            padding: 40px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }
        .btn-custom {
            margin: 10px;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php
if (mysqli_query($con, $query)) {
    echo "
    <div class='confirmation-box'>
        <h2>🎟️ Booking Confirmed!</h2>
        <p><strong>Movie:</strong> $movie</p>
        <p><strong>Date:</strong> $date</p>
        <p><strong>Time:</strong> $timing</p>
        <p><strong>Seats:</strong> $seat_numbers</p>
        <p><strong>Total Amount:</strong> ₹$total_amount</p>
        <p><strong>Ticket ID:</strong> $ticket_id</p>
        <a href='dashboard.php' class='btn btn-primary btn-custom'>Return to Dashboard</a>
        <a href='feedback.php?ticket_id=$ticket_id' class='btn btn-success btn-custom'>Give Feedback</a>
    </div>";
} else {
    echo "<div class='alert alert-danger'>Booking failed: " . mysqli_error($con) . "</div>";
}
?>
</body>
</html>
