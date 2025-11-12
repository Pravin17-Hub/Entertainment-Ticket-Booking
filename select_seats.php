<?php
session_start();
include("includes/db.php");

$movie = $_GET['movie'];
$timing = $_GET['timing'];
$date = $_GET['date'];

// Fetch already booked seats
$query = "SELECT seat_numbers FROM bookings WHERE movie_name='$movie' AND timing='$timing' AND date='$date'";
$result = mysqli_query($con, $query);

$bookedSeats = [];
while ($row = mysqli_fetch_assoc($result)) {
    $seats = explode(",", $row['seat_numbers']);
    $bookedSeats = array_merge($bookedSeats, $seats);
}
$bookedSeats = array_map('trim', $bookedSeats); // clean spaces
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Seats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .seat {
            width: 40px;
            height: 40px;
            margin: 5px;
            background-color: #eee;
            border: 1px solid #ccc;
            text-align: center;
            line-height: 40px;
            cursor: pointer;
            border-radius: 5px;
        }
        .seat.selected {
            background-color: #28a745;
            color: white;
        }
        .seat.booked {
            background-color: #dc3545;
            color: white;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="p-4">
    <h2 class="text-center mb-4">Select Your Seats</h2>
    <form method="POST" action="submit_movie_booking.php">
        <input type="hidden" name="movie_name" value="<?= htmlspecialchars($movie) ?>">
        <input type="hidden" name="timing" value="<?= htmlspecialchars($timing) ?>">
        <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
        <input type="hidden" id="selectedSeats" name="seat_numbers">

        <div class="d-flex flex-wrap justify-content-center" style="max-width: 800px; margin: 0 auto;">
            <?php
            $rows = range('A', 'J');
            $cols = range(1, 10);
            foreach ($rows as $row) {
                foreach ($cols as $col) {
                    $seat = $row . str_pad($col, 2, '0', STR_PAD_LEFT);
                    $isBooked = in_array($seat, $bookedSeats) ? 'booked' : '';
                    echo "<div class='seat $isBooked' data-seat='$seat'>$seat</div>";
                }
                echo "<div class='w-100'></div>"; // New line
            }
            ?>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">Book Selected Seats</button>
        </div>
    </form>

    <script>
        const seats = document.querySelectorAll('.seat:not(.booked)');
        const selectedSeatsInput = document.getElementById('selectedSeats');

        seats.forEach(seat => {
            seat.addEventListener('click', () => {
                seat.classList.toggle('selected');
                const selected = [...document.querySelectorAll('.seat.selected')].map(s => s.dataset.seat);
                selectedSeatsInput.value = selected.join(',');
            });
        });
    </script>
</body>
</html>
