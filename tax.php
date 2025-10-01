<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "bnps"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize it
    $tax_id = $conn->real_escape_string(trim($_POST['tax_id']));
    $user_id = $conn->real_escape_string(trim($_POST['user_id']));
    $tax_type = $conn->real_escape_string(trim($_POST['tax_type']));
    $amount = $conn->real_escape_string(trim($_POST['amount']));
    $due_date = $conn->real_escape_string(trim($_POST['due_date']));
    $status = $conn->real_escape_string(trim($_POST['status']));

    // Prepare and bind the SQL statement
    $stmt = $conn->prepare("INSERT INTO tax (TaxID, UserID, tax_type, amount, due_date, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $tax_id, $user_id, $tax_type, $amount, $due_date, $status);

    // Execute the statement
    if ($stmt->execute()) {
        echo "New tax record created successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Submission Result</title>
    <link rel="stylesheet" href="https://cdn.tailwindcss.com">
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="container mx-auto p-4 bg-white rounded-lg shadow-md w-full max-w-lg text-center">
        <h1 class="text-2xl font-bold">Tax Submission Result</h1>
        <p class="mt-4">Your tax information has been submitted successfully!</p>
        <a href="tax.html" class="mt-4 inline-block bg-blue-500 text-white font-bold py-2 px-4 rounded">Submit Another Tax</a>
        <a href="homepage.html" class="mt-4 inline-block text-blue-500">Back to Home</a>
    </div>
</body>
</html>