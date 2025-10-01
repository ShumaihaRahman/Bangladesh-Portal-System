<?php
// Start the session to store feedback temporarily
session_start();

// Initialize an empty array for feedback if no feedback has been submitted yet
if (!isset($_SESSION['feedbacks'])) {
    $_SESSION['feedbacks'] = [];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture feedback from the form and sanitize the input
    $feedback = htmlspecialchars(trim($_POST['feedback']));

    // If feedback is not empty, store it in the session
    if (!empty($feedback)) {
        $_SESSION['feedbacks'][] = $feedback; // Store feedback in session
    } else {
        $_SESSION['error'] = "Feedback cannot be empty!"; // Store error message in session
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<div class="navbar bg-base-100 bg-opacity-80">
    <div class="flex-1">
        <a href="Home.html" class="btn btn-ghost text-xl">National Portal System</a>
    </div>
    <div class="flex-none">
        <ul class="menu menu-horizontal px-1">
            <li><a href="Home.html" >Home</a></li>
            <li><a href="Signin.html"><i class="fa-solid fa-user-plus"></i> Sign In</a></li>
            <li><a href="Login.html"><i class="fa-solid fa-right-to-bracket"></i> Log In</a></li>
            <li>
                <div> <a href="Payment.html">Payment</a></div>
            </li>
            <li>
                <details>
                    <summary>Others</summary>
                    <ul class="bg-base-100 rounded-t-none p-2">
                        <li><a href="Feedback.php">FeedBack</a></li>
                        <li><a href="Job.html">Job</a></li>
                    </ul>
                </details>
            </li>
        </ul>
    </div>
</div>

<div class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-2xl font-semibold mb-4 text-center">Customer Feedback</h2>

        <!-- Feedback Form -->
        <form method="POST" action="" class="space-y-4">
            <div class="form-control">
                <label for="feedback" class="label">
                    <span class="label-text">Your Feedback</span>
                </label>
                <textarea id="feedback" name="feedback" rows="4" class="textarea textarea-bordered w-full" placeholder="Write your feedback here..."></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary w-full">Submit Feedback</button>
        </form>

        <!-- Display Error Message -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="mt-4 text-red-600">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Display Submitted Feedback -->
        <?php if (!empty($_SESSION['feedbacks'])): ?>
            <div class="mt-6">
                <h3 class="text-xl font-semibold">Recent Feedback:</h3>
                <div class="space-y-4 mt-4">
                    <?php foreach ($_SESSION['feedbacks'] as $fb): ?>
                        <p class="bg-gray-100 p-4 rounded-md"><?php echo $fb; ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
