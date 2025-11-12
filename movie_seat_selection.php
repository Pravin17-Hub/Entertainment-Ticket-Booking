<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit();
}

// Fetch all booked seats
$booked_seats = [];
$seat_query = "SELECT seat_numbers FROM bookings WHERE event_name = 'Movie'";
$seat_result = mysqli_query($con, $seat_query);
while ($row = mysqli_fetch_assoc($seat_result)) {
    if (!empty($row['seat_numbers'])) {
        $seats = explode(",", $row['seat_numbers']);
        $booked_seats = array_merge($booked_seats, $seats);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie Ticket Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/images/movies.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            padding: 40px;
        }
        .seat {
            width: 40px;
            height: 40px;
            margin: 5px;
            background-color: #28a745;
            border-radius: 8px;
            text-align: center;
            line-height: 40px;
            color: white;
            cursor: pointer;
        }
        .seat.selected {
            background-color: #ffc107;
        }
        .seat.booked {
            background-color: #6c757d;
            cursor: not-allowed;
        }
        .screen-label {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: bold;
            color: white;
        }
        .seat-layout {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 600px;
            margin: 0 auto;
        }
        .summary {
            margin-top: 20px;
            text-align: center;
            color: white;
        }
        .submit-btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container bg-dark bg-opacity-75 p-4 rounded shadow-lg">
    <h2 class="text-center text-white mb-4">Book Your Movie Ticket</h2>
    <form action="submit_movie_booking.php" method="POST" id="bookingForm">
        <div class="mb-3 text-white">
            <label class="form-label">Select Movie</label>
            <select name="movie_name" class="form-control" required>
                <option value="Good Bad Ugly">Good Bad Ugly</option>
                <option value="Jailer">Jailer</option>
                <option value="Leo">Leo</option>
                <option value="Vikram">Vikram</option>
            </select>
        </div>

        <div class="mb-3 text-white">
            <label class="form-label">Select Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="mb-3 text-white">
            <label class="form-label">Select Time</label>
            <select name="timing" class="form-control" required>
                <option value="10:00 AM">10:00 AM</option>
                <option value="1:00 PM">1:00 PM</option>
                <option value="4:00 PM">4:00 PM</option>
                <option value="7:00 PM">7:00 PM</option>
            </select>
        </div>

        <div class="screen-label">SCREEN THIS SIDE</div>

        <div class="seat-layout">
            <?php
            $rows = range('A', 'J'); // 10 rows
            $cols = 10; // 10 columns
            foreach ($rows as $row) {
                for ($i = 1; $i <= $cols; $i++) {
                    $seat = $row . $i;
                    $disabled = in_array($seat, $booked_seats) ? 'booked' : '';
                    echo "<div class='seat $disabled' data-seat='$seat'>$seat</div>";
                }
                echo "<div style='width:100%; height:10px;'></div>";
            }
            ?>
        </div>

        <input type="hidden" name="seat_numbers" id="seat_numbers">
        <div class="summary">
            <p>Selected Seats: <span id="selectedSeats"></span></p>
            <p>Total Amount: ₹<span id="totalAmount">0</span></p>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success submit-btn">Book Tickets</button>
        </div>
    </form>
</div>

<script>
    const seats = document.querySelectorAll('.seat:not(.booked)');
    const seatInput = document.getElementById('seat_numbers');
    const selectedSeatsDisplay = document.getElementById('selectedSeats');
    const totalAmountDisplay = document.getElementById('totalAmount');

    let selectedSeats = [];

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            const seatNum = seat.dataset.seat;
            seat.classList.toggle('selected');
            if (seat.classList.contains('selected')) {
                selectedSeats.push(seatNum);
            } else {
                selectedSeats = selectedSeats.filter(s => s !== seatNum);
            }

            seatInput.value = selectedSeats.join(',');
            selectedSeatsDisplay.textContent = selectedSeats.join(', ');
            totalAmountDisplay.textContent = selectedSeats.length * 250;
        });
    });
</script>

</body>
</html>
