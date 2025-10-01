<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "bnps"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'];
    $update_field = $_POST['update_field'];

    $sql = "";
    $new_value = null;

    switch ($update_field) {
        case 'email':
            $new_value = $_POST['new_email'];
            $sql = "UPDATE department_administrator SET Email = ? WHERE AdminID = ?";
            break;
        case 'phone':
            $new_value = $_POST['new_phone'];
            $sql = "UPDATE department_administrator SET PhoneNumber = ? WHERE AdminID = ?";
            break;
        case 'office_location':
            $new_value = $_POST['office_location'];
            $sql = "UPDATE department_administrator SET OfficeLocation = ? WHERE AdminID = ?";
            break;
        case 'role':
            $new_value = $_POST['role'];
            $sql = "UPDATE department_administrator SET Role = ? WHERE AdminID = ?";
            break;
        case 'hire_date':
            $new_value = $_POST['hire_date'];
            $sql = "UPDATE department_administrator SET HireDate = ? WHERE AdminID = ?";
            break;
        default:
            echo "Invalid field selected.";
            exit;
    }

    // Prepare and bind
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "Failed to prepare statement: " . $conn->error;
        exit;
    }

    if ($update_field === 'hire_date') {
        $stmt->bind_param("si", $new_value, $admin_id); // Date requires string binding
    } else {
        $stmt->bind_param("si", $new_value, $admin_id);
    }

    // Execute the statement
    if ($stmt->execute()) {
        echo "Administrator updated successfully.";
    } else {
        echo "Error updating administrator: " . $stmt->error;
    }

    // Clean up
    $stmt->close();
    $conn->close();
    exit; // Stop further execution
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management - Update Administrator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Include jQuery -->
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
        <h1 class="text-2xl font-bold text-center mb-6">Update Administrator</h1>
        <div id="message" class="mb-4 text-gray-700"></div>
        <form id="updateForm" method="POST">
            <div class="mb-4">
                <label for="admin_id" class="block text-gray-700">Administrator ID:</label>
                <input type="text" id="admin_id" name="admin_id" class="w-full p-2 border border-gray-300 rounded mt-1" required>
            </div>
            <div class="mb-4">
                <label for="update_field" class="block text-gray-700">Select Field to Update:</label>
                <select id="update_field" name="update_field" class="w-full p-2 border border-gray-300 rounded mt-1" onchange="showField(this.value)">
                    <option value="">--Select--</option>
                    <option value="email">Email</option>
                    <option value="phone">Phone Number</option>
                    <option value="office_location">Office Location</option>
                    <option value="role">Role</option>
                    <option value="hire_date">Hire Date</option>
                </select>
            </div>

            <div id="email" class="mb-4 hidden">
                <label for="new_email_input" class="block text-gray-700">New Email:</label>
                <input type="email" id="new_email_input" name="new_email" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>

            <div id="phone" class="mb-4 hidden">
                <label for="new_phone_input" class="block text-gray-700">New Phone Number:</label>
                <input type="tel" id="new_phone_input" name="new_phone" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>

            <div id="office_location" class="mb-4 hidden">
                <label for="office_location_input" class="block text-gray-700">New Office Location:</label>
                <input type="text" id="office_location_input" name="office_location" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>

            <div id="role" class="mb-4 hidden">
                <label for="role_input" class="block text-gray-700">New Role:</label>
                <input type="text" id="role_input" name="role" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>

            <div id="hire_date" class="mb-4 hidden">
                <label for="hire_date_input" class="block text-gray-700">New Hire Date:</label>
                <input type="date" id="hire_date_input" name="hire_date" class="w-full p-2 border border-gray-300 rounded mt-1">
            </div>

            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded mt-4 hover:bg-green-600">Update Administrator</button>
        </form>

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
            const fields = ['email', 'phone', 'office_location', 'role', 'hire_date'];
            fields.forEach(field => {
                document.getElementById(field).classList.add('hidden');
            });

            if (selectedField) {
                document.getElementById(selectedField).classList.remove('hidden');
            }
        }

        $(document).ready(function() {
            $('#updateForm').on('submit', function(event) {
                event.preventDefault(); // Prevent the default form submission

                $.ajax({
                    type: 'POST',
                    url: 'update_admin.php',
                    data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        $('#message').text(response); // Display the response message
                    },
                    error: function() {
                        $('#message').text('An error occurred while updating the administrator.');
                    }
                });
            });
        });
    </script>
</body>
</html>