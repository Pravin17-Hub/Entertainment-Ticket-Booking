<?php
include 'db_connect.php'; // Make sure this sets $conn

$rating = $_POST['rating'] ?? '';
$feedback_text = $_POST['feedback_text'] ?? '';

if (empty($rating) || empty($feedback_text)) {
    echo "<script>alert('Please fill out all fields.'); window.location.href='feedback.php';</script>";
    exit;
}

// Use $conn (not $con)
$stmt = $conn->prepare("INSERT INTO feedback (rating, feedback_text) VALUES (?, ?)");
$stmt->bind_param("is", $rating, $feedback_text);

if ($stmt->execute()) {
    echo "<script>alert('Thank you for your feedback!'); window.location.href='dashboard.php';</script>";
} else {
    echo "<script>alert('Error saving feedback.'); window.location.href='feedback.php';</script>";
}

$stmt->close();
$conn->close();
?>

