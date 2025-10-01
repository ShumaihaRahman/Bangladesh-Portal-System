<?php
// Start the session and enable error reporting
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "bnps"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
$message = ""; // Initialize message variable
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'];
    $update_field = $_POST['update_field'];

    // Debugging line
    var_dump($_POST); 

    $sql = "";
    $new_value = null; // Initialize new_value

    switch ($update_field) {
        case 'office_location':
            $new_value = $_POST['office_location'];
            $sql = "UPDATE department_administrator SET OfficeLocation = ? WHERE AdminID = ?";
            break;
        case 'email':
            $new_value = $_POST['new_email'];
            $sql = "UPDATE department_administrator SET Email = ? WHERE AdminID = ?";
            break;
        case 'phone':
            $new_value = $_POST['new_phone'];
            $sql = "UPDATE department_administrator SET PhoneNumber = ? WHERE AdminID = ?";
            break;
        case 'date_of_hire':
            $new_value = $_POST['date_of_hire'];
            $sql = "UPDATE department_administrator SET DateOfHire = ? WHERE AdminID = ?";
            break;
        case 'role':
            $new_value = $_POST['role'];
            $sql = "UPDATE department_administrator SET Role = ? WHERE AdminID = ?";
            break;
        default:
            $message = "Invalid field selected.";
            exit;
    }

    // Prepare and bind
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_value, $admin_id); // Adjust parameter types accordingly

    if ($stmt->execute()) {
        $message = "Department administrator updated successfully.";
    } else {
        $message = "Error updating administrator: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Administrator Management - Update Administrator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">Update Department Administrator</h1>
        <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
        <form id="updateForm" action="update_dept.php" method="POST" onsubmit="return confirmUpdate()">
            <div class="mb-4">
                <label for="admin_id" class="block text-gray-700">Administrator ID:</label>
                <input type="text" id="admin_id" name="admin_id" class="w-full p-2 border border-gray-300 rounded mt-1" required>
            </div>
            <div class="mb-4">
                <label for="update_field" class="block text-gray-700">Select Field to Update:</label>
                <select id="update_field" name="update_field" class="w-full p-2 border border-gray-300 rounded mt-1" onchange="showField(this.value)">
                    <option value="">--Select--</option>
                    <option value="office_location">Office Location</option>
                    <option value="email">Update Email</option>
                    <option value="phone">Update Phone Number</option>
                    <option value="date_of_hire">Date of Hire</option>
                    <option value="role">Role</option>
                </select>
            </div>
            <div id="office_location" class="mb-4 hidden">
                < label for="office_location_input" class="block text-gray-700">New Office Location:</label>
                <input type="text" id="office_location_input" name="office_location" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>
            <div id="email" class="mb-4 hidden">
                <label for="new_email_input" class="block text-gray-700">New Email:</label>
                <input type="email" id="new_email_input" name="new_email" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>
            <div id="phone" class="mb-4 hidden">
                <label for="new_phone_input" class="block text-gray-700">New Phone Number:</label>
                <input type="tel" id="new_phone_input" name="new_phone" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>
            <div id="date_of_hire" class="mb-4 hidden">
                <label for="date_of_hire_input" class="block text-gray-700">New Date of Hire:</label>
                <input type="date" id="date_of_hire_input" name="date_of_hire" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>
            <div id="role" class="mb-4 hidden">
                <label for="role_input" class="block text-gray-700">New Role:</label>
                <input type="text" id="role_input" name="role" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded mt-4 hover:bg-green-600">Update Administrator</button>
        </form>
        <?php else: ?>
        <div class="mb-4">
            <p class="text-gray-700"><?php echo $message; ?></p>
        </div>
        <a href="update_dept.php" class="w-full bg-blue-500 text-white p-2 rounded mt-4 hover:bg-blue-600">Go Back to Update Form</a>
        <?php endif; ?>
        <button class="w-full bg-red-500 text-white p-2 rounded mt-4 hover:bg-red-600" onclick="cancelUpdate()">Cancel</button>
    </div>
    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update this administrator's information?");
        }
        function cancelUpdate() {
            window.location.href = "homepage_admin.html";
        }
        function showField(selectedField) {
            const fields = ['office_location', 'email', 'phone', 'date_of_hire', 'role'];
            fields.forEach(field => {
                document.getElementById(field).classList.add('hidden');
            });
            if (selectedField) {
                document.getElementById(selectedField).classList.remove('hidden');
            }
        }
    </script>
</body>
</html>