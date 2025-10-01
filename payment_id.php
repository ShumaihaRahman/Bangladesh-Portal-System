<?php
session_start();
include 'server/connection.php'; // Include your database connection file

// Handle payment status check
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check_payment'])) {
    $payment_id = trim($_POST['payment_id']); // Get the payment ID from the form

    // Prepare the SQL statement
    $stmt = $conn->prepare("SELECT * FROM payments WHERE PaymentID = ?");
    $stmt->bind_param('i', $payment_id); // Bind the payment ID parameter as an integer

    // Execute the statement
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any results were returned
    if ($result->num_rows > 0) {
        // Fetch the payment details
        $payment_details = $result->fetch_assoc();
        $payment_status = "<h2>Payment Status</h2>
            <p><strong>Payment ID:</strong> " . htmlspecialchars($payment_details['PaymentID']) . "</p>
            <p><strong>User ID:</strong> " . htmlspecialchars($payment_details['User ID']) . "</p>
            <p><strong>Tax ID:</strong> " . htmlspecialchars($payment_details['TaxID']) . "</p>
            <p><strong>Amount:</strong> €" . htmlspecialchars($payment_details['amount']) . "</p>
            <p><strong>Payment Date:</strong> " . htmlspecialchars($payment_details['payment_date']) . "</p>
            <p><strong>Payment Method:</strong> " . htmlspecialchars($payment_details['payment_method']) . "</p>";
    } else {
        $payment_status = "<p>No payment found with that ID.</p>";
    }

    // Close the statement
    $stmt->close();
}

// Handle payment insertion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['insert_payment'])) {
    // Assume you have your form data here
    $user_id = $_POST['user_id'];
    $tax_id = $_POST['tax_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO payments (User ID, TaxID, amount, payment_date, payment_method) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('iisss', $user_id, $tax_id, $amount, $payment_date, $payment_method);

    // Execute the statement
    if ($stmt->execute()) {
        $insert_status = "Payment recorded successfully.";
    } else {
        // Data not saved, redirect to tax_data.html
        header("Location: tax_data.html");
        exit();
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!-- HTML Form to Enter Payment ID and Insert Payment Data -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management</title>
    <link rel="stylesheet" href="https://cdn.tailwindcss.com">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-center">Payment Management</h1>

        <!-- Check Payment Status Form -->
        <div class="mt-8">
            <h2 class="text-2xl font-semibold text-center">Check Payment Status</h2>
            <form method="POST" action="" class="mt-4">
                <label for="payment_id" class="block text-lg">Payment ID:</label>
                <input type="text" id="payment_id" name="payment_id" class="border border-gray-300 rounded-md p-2 w-full" required>
                <input type="hidden" name="check_payment" value="1">
                <button type="submit" class="mt-4 w-full bg-blue-500 text-white font-bold py-2 rounded">Check Status</button>
            </form>
            <div class="mt-4 text-center">
                <?php if (isset($payment_status)) echo $payment_status; ?>
            </div>
        </div>

        <!-- Insert Payment Data Form -->
        <div class="mt-8 ">
            <h2 class="text-2xl font-semibold text-center">Insert Payment Data</h2>
            <form method="POST" action="" class="mt-4">
                <label for="user_id" class="block text-lg">User  ID:</label>
                <input type="text" id="user_id" name="user_id" class="border border-gray-300 rounded-md p-2 w-full" required>
                
                <label for="tax_id" class="block text-lg mt-4">Tax ID:</label>
                <input type="text" id="tax_id" name="tax_id" class="border border-gray-300 rounded-md p-2 w-full" required>
                
                <label for="amount" class="block text-lg mt-4">Amount:</label>
                <input type="text" id="amount" name="amount" class="border border-gray-300 rounded-md p-2 w-full" required>
                
                <label for="payment_date" class="block text-lg mt-4">Payment Date:</label>
                <input type="date" id="payment_date" name="payment_date" class="border border-gray-300 rounded-md p-2 w-full" required>
                
                <label for="payment_method" class="block text-lg mt-4">Payment Method:</label>
                <input type="text" id="payment_method" name="payment_method" class="border border-gray-300 rounded-md p-2 w-full" required>
                
                <input type="hidden" name="insert_payment" value="1">
                <button type="submit" class="mt-4 w-full bg-green-500 text-white font-bold py-2 rounded">Record Payment</button>
            </form>
            <div class="mt-4 text-center">
                <?php if (isset($insert_status)) echo $insert_status; ?>
            </div>
        </div>

        <div class="mt-8 text-center">
            <p>If you have any issues, please contact our support team.</p>
        </div>
    </div>
</body>
</html>