<?php
include("includes/db.php");

$bookedSeats = [];
$sql = "SELECT seat_numbers FROM bookings WHERE event_name = 'Movie'";
$result = mysqli_query($con, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    if (!empty($row['seat_numbers'])) {
        $seats = explode(',', $row['seat_numbers']);
        $bookedSeats = array_merge($bookedSeats, $seats);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Movie Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/images/movies.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
        .booking-box {
            max-width: 800px;
            background: rgba(255, 255, 255, 0.9);
            margin: 60px auto;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .seat {
            width: 40px;
            height: 40px;
            margin: 5px;
            background-color: #f0f0f0;
            border-radius: 8px;
            text-align: center;
            line-height: 40px;
            cursor: pointer;
        }
        .seat.selected {
            background-color: #28a745;
            color: #fff;
        }
        .seat.booked {
            background-color: #6c757d;
            cursor: not-allowed;
        }
        .seat:hover:not(.booked):not(.selected) {
            background-color: #17a2b8;
            color: white;
        }
        .screen-text {
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #000;
        }
    </style>
</head>
<body>

<div class="booking-box">
    <h3 class="text-center mb-4">🎬 Book Movie Ticket</h3>

    <form action="submit_movie_booking.php" method="POST" id="bookingForm">
        <div class="row mb-3">
            <div class="col-md-4">
                <label>Movie:</label>
                <select name="movie_name" class="form-control" required>
                    <option value="">Select</option>
                    <option value="Good Bad Ugly">Good Bad Ugly</option>
                    <option value="Jailer">Jailer</option>
                    <option value="Leo">Leo</option>
                    <option value="Vikram">Vikram</option>
                </select>
            </div>
            <div class="col-md-4">
                <label>Date:</label>
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Time:</label>
                <select name="timing" class="form-control" required>
                    <option value="10:00 AM">10:00 AM</option>
                    <option value="1:00 PM">1:00 PM</option>
                    <option value="4:00 PM">4:00 PM</option>
                    <option value="7:00 PM">7:00 PM</option>
                </select>
            </div>
        </div>

        <div class="screen-text">SCREEN THIS WAY</div>
        <div class="d-flex flex-wrap justify-content-center mb-3" id="seatContainer">
            <?php
            $rows = range('A', 'J');
            for ($i = 0; $i < 10; $i++) {
                for ($j = 1; $j <= 10; $j++) {
                    $seatNo = $rows[$i] . $j;
                    $isBooked = in_array($seatNo, $bookedSeats);
                    echo "<div class='seat " . ($isBooked ? 'booked' : '') . "' data-seat='$seatNo'>$seatNo</div>";
                }
                echo "<br>";
            }
            ?>
        </div>

        <input type="hidden" name="seat_numbers" id="seat_numbers">
        <p><strong>Selected Seats:</strong> <span id="selectedDisplay">None</span></p>
        <p><strong>Total Price:</strong> ₹<span id="totalAmount">0</span></p>

        <button type="submit" class="btn btn-primary">Confirm Booking</button>
    </form>
</div>

<script>
    const seatDivs = document.querySelectorAll('.seat:not(.booked)');
    const selectedSeatsInput = document.getElementById('seat_numbers');
    const selectedDisplay = document.getElementById('selectedDisplay');
    const totalAmount = document.getElementById('totalAmount');
    const pricePerSeat = 250;

    let selectedSeats = [];

    seatDivs.forEach(seat => {
        seat.addEventListener('click', () => {
            const seatNumber = seat.dataset.seat;

            if (selectedSeats.includes(seatNumber)) {
                selectedSeats = selectedSeats.filter(s => s !== seatNumber);
                seat.classList.remove('selected');
            } else {
                selectedSeats.push(seatNumber);
                seat.classList.add('selected');
            }

            selectedSeatsInput.value = selectedSeats.join(',');
            selectedDisplay.innerText = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'None';
            totalAmount.innerText = selectedSeats.length * pricePerSeat;
        });
    });
</script>

</body>
</html>
