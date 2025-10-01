
<?php
include 'db_conn.php'; // Database connection

// Initialize a message variable
$message = "";

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_POST['userID'];
    $serviceID = $_POST['serviceID'];
    $issueDate = $_POST['issueDate'];
    $expirationDate = $_POST['expirationDate'];
    $status = $_POST['status'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO ticket (User ID, ServiceID, IssueDate, ExpirationDate, Status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $userID, $serviceID, $issueDate, $expirationDate, $status);

    // Execute the statement
    if ($stmt->execute()) {
        $message = "Ticket booked successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="navbar bg-base-100 bg-opacity-80">
        <div class="flex-1">
            <a href="Home.html" class="btn btn-ghost text-xl">National Portal System</a>
        </div>
        <div class="flex-none">
            <ul class="menu menu-horizontal px-1">
                <li><a href="homepage.html">Home</a></li>
                <li><a href="Signin.html"><i class="fa-solid fa-user-plus"></i> Sign In</a></li>
                <li><a href="Login.html"><i class="fa-solid fa-right-to-bracket"></i> Log In</a></li>
                <li><div><a href="Payment.html">Payment</a></div></li>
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

    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-center">Book Your Ticket</h1>

        <form action="" method="POST" autocomplete ="off" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md mx-auto mt-8">
            <!-- UserID Field -->
            <div class="mb-4">
                <label for="userID" class="block text-gray-700 font-semibold">User  ID</label>
                <input type="text" id="userID" name="userID" placeholder="Enter Your User ID" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- ServiceID Selection -->
            <div class="mb-4">
                <label for="serviceID" class="block text-gray-700 font-semibold">Select Service</label>
                <select id="serviceID" name="serviceID" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Choose a Service</option>
                    <option value="181">Bus Service</option>
                    <option value="182">Car Rental</option>
                    <option value="183">Train Service</option>
                    <option value="184">Plane Service</option>
                    <option value="185">Cruise Service</option>
                    <option value="186">Cinema Ticket</option>
                </select>
            </div>

            <!-- Issue Date Field -->
            <div class ="mb-4">
                <label for="issueDate" class="block text-gray-700 font-semibold">Issue Date</label>
                <input type="date" id="issueDate" name="issueDate" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Expiration Date Field -->
            <div class="mb-4">
                <label for="expirationDate" class="block text-gray-700 font-semibold">Expiration Date</label>
                <input type="date" id="expirationDate" name="expirationDate" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Status Selection -->
            <div class="mb-4">
                <label for="status" class="block text-gray-700 font-semibold">Status</label>
                <select id="status" name="status" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600 transition duration-200">Submit</button>
        </form>

        <?php if (!empty($message)): ?>
        <div class="mt-4 text-center text-green-600">
            <p><?php echo $message; ?></p>
        </div>
        <?php endif; ?>

        <div class="mt-8 text-center">
            <p>If you have any questions regarding the ticket process, please contact our support team.</p>
            <a href="homepage.html" class="text-blue-500 hover:underline">Home</a>
        </div>
    </div>

    <footer>
        <p style="text-align: center; padding: 20px;">&copy; 2024 Bangladesh Portal System </p>
    </footer>
</body>
</html>