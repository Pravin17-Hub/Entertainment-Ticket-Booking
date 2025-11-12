<?php
// fun_games.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fun Games Booking</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('assets/images/image.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .booking-form {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 15px;
            max-width: 600px;
            margin: 80px auto;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-form">
            <h2>Fun Games Ticket Booking</h2>
            <form action="submit_fun_games.php" method="post">
                <div class="form-group">
                    <label for="name">Your Name:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="email">Your Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="mobile">Mobile Number:</label>
                    <input type="text" name="mobile" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="date">Select Date:</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="time">Select Time Slot:</label>
                    <select name="time" class="form-control" required>
                        <option value="">-- Select Time Slot --</option>
                        <?php
                        $slots = [
                            "10:00 AM", "11:00 AM", "12:00 PM", "01:00 PM",
                            "02:00 PM", "03:00 PM", "04:00 PM", "05:00 PM",
                            "06:00 PM", "07:00 PM"
                        ];
                        foreach ($slots as $slot) {
                            echo "<option value=\"$slot\">$slot</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Number of Tickets:</label>
                    <input type="number" name="quantity" class="form-control" min="1" required>
                </div>

                <button type="submit" class="btn btn-success btn-block">Book Now</button>
            </form>
        </div>
    </div>
</body>
</html>
