<?php
// dj.php
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book DJ Night</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('assets/images/colour.jpg');
            background-size: cover;
            background-position: center;
            color: white;
        }
        .booking-box {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 30px;
            margin: 50px auto;
            border-radius: 15px;
            max-width: 500px;
        }
        label {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="booking-box">
        <h2 class="text-center mb-4">DJ Night Booking</h2>
        <form action="submit_dj.php" method="POST">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="date">Select Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="time">Select Time Slot</label>
                <select name="time" class="form-control" required>
                    <option value="">-- Select Time --</option>
                    <option value="6 PM - 8 PM">6 PM - 8 PM</option>
                    <option value="8 PM - 10 PM">8 PM - 10 PM</option>
                    <option value="10 PM - 12 AM">10 PM - 12 AM</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">Number of Tickets</label>
                <input type="number" name="quantity" class="form-control" min="1" required>
            </div>

            <button type="submit" class="btn btn-warning btn-block">Book Now</button>
        </form>
    </div>
</div>

</body>
</html>
