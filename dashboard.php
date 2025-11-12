<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}
?>

<?php include("includes/header.php"); ?>

<style>
    body {
        background: url('assets/images/bg1.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Poppins', sans-serif;
        margin: 0;
    }

    .container-box {
        background: rgba(255, 255, 255, 0.93);
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        max-width: 600px;
        margin: 60px auto;
        text-align: center;
    }

    .container-box h2 {
        margin-bottom: 40px;
        font-weight: 600;
        color: #2c3e50;
    }

    .btn-custom {
        background: linear-gradient(135deg, #1e90ff, #3742fa);
        color: white;
        padding: 15px 30px;
        font-size: 18px;
        border: none;
        border-radius: 12px;
        margin: 12px 0;
        width: 100%;
        transition: 0.3s;
    }

    .btn-custom:hover {
        background: linear-gradient(135deg, #1b78d6, #2f36c9);
    }

    #eventList {
        display: none;
        margin-top: 30px;
    }

    .event-button {
        background-color: #f1f1f1;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px;
        font-size: 16px;
        margin: 10px 0;
        width: 100%;
    }

    .event-button:hover {
        background-color: #e0e0e0;
    }
</style>

<div class="container-box">
    <h2>Welcome, <?= $_SESSION["user_name"] ?>!</h2>

    <button class="btn-custom" onclick="toggleEvents()">Book Ticket</button>
    <button class="btn-custom" onclick="location.href='cancel_ticket.php'">Cancel Ticket</button>
    <button class="btn-custom" onclick="location.href='my_bookings.php'">View Tickets</button>

    <div id="eventList">
        <h4>Select Event</h4>
        <button class="event-button" onclick="location.href='movie.php'">Movies</button>
        <button class="event-button" onclick="location.href='fun_games.php'">Fun Games</button>
       
        <button class="event-button" onclick="location.href='dj.php'">DJ Night</button>
            </div>
</div>

<script>
    function toggleEvents() {
        const eventList = document.getElementById("eventList");
        eventList.style.display = (eventList.style.display === "none") ? "block" : "none";
    }
</script>

<?php include("includes/footer.php"); ?>
