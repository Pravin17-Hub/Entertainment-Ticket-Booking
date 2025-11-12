<!DOCTYPE html>
<html>
<head>
    <title>Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f8ff;
        }
        .feedback-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            margin-top: 80px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 feedback-box">
            <h3 class="text-center mb-4">We Value Your Feedback</h3>
            <form action="submit_feedback.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Rate Us</label>
                    <select class="form-select" name="rating" required>
                        <option value="" selected disabled>Select rating</option>
                        <option value="5">★★★★★ Excellent</option>
                        <option value="4">★★★★ Very Good</option>
                        <option value="3">★★★ Good</option>
                        <option value="2">★★ Fair</option>
                        <option value="1">★ Poor</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Your Feedback</label>
                    <textarea class="form-control" name="feedback_text" rows="4" placeholder="Write your feedback..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Submit Feedback</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
