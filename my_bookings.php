<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}
include("includes/db.php");
include("includes/header.php");

$user_id = $_SESSION["user_id"];

if (isset($_GET["cancel_id"])) {
    $cancel_id = $_GET["cancel_id"];
    $conn->query("UPDATE bookings SET status='Cancelled' WHERE id=$cancel_id AND user_id=$user_id");
    echo '<div class="alert alert-success">Ticket cancelled and amount refunded.</div>';
}

$bookings = $conn->query("
    SELECT b.*, e.name as event_name, s.name as sub_event
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    JOIN sub_events s ON b.sub_event_id = s.id
    WHERE b.user_id = $user_id
    ORDER BY b.created_at DESC
");
?>

<h3 class="text-center mb-4">📄 My Bookings</h3>

<?php if ($bookings->num_rows > 0): ?>
    <div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Ticket ID</th>
                <th>Event</th>
                <th>Sub-Event</th>
                <th>Date</th>
                <th>Slot</th>
                <th>Seats</th>
                <th>Status</th>
                <th>Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["ticket_id"] ?></td>
                    <td><?= $row["event_name"] ?></td>
                    <td><?= $row["sub_event"] ?></td>
                    <td><?= $row["date"] ?></td>
                    <td><?= $row["slot"] ?></td>
                    <td><?= $row["seat_numbers"] ?></td>
                    <td>
                        <?php if ($row["status"] == "Cancelled"): ?>
                            <span class="badge bg-danger">Cancelled</span>
                        <?php else: ?>
                            <span class="badge bg-success">Booked</span>
                        <?php endif; ?>
                    </td>
                    <td>₹<?= $row["amount"] ?></td>
                    <td>
                        <?php if ($row["status"] == "Booked"): ?>
                            <a href="?cancel_id=<?= $row["id"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this ticket?');">Cancel</a>
                        <?php else: ?>
                            <span class="text-muted">No Actions</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center">No bookings found.</div>
<?php endif; ?>

<?php include("includes/footer.php"); ?>
