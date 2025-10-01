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
    $user_id = $_POST['user_id'];
    $update_field = $_POST['update_field'];

    $sql = "";
    $new_value = null;


    switch ($update_field) {
        case 'first_name':
            $new_value = $_POST['first_name'];
            $sql = "UPDATE users SET FirstName = ? WHERE UserID = ?";
            break;
        case 'middle_name':
            $new_value = $_POST['middle_name'];
            $sql = "UPDATE users SET MiddleName = ? WHERE UserID = ?";
            break;
        case 'last_name':
            $new_value = $_POST['last_name'];
            $sql = "UPDATE users SET LastName = ? WHERE UserID = ?";
            break;
        case 'main_email':
            $new_value = $_POST['main_email'];
            $sql = "UPDATE users SET Email = ? WHERE UserID = ?";
            break;
        case 'dob':
            $new_value = $_POST['dob'];
            $sql = "UPDATE users SET DateOfBirth = ? WHERE UserID = ?";
            break;
        default:
            $message = "Invalid field selected.";
            exit;
    }

    $stmt = $conn->prepare($sql);
    if ($update_field === 'main_email') {
        $stmt->bind_param("si", $new_value, $user_id);
    } else {
        $stmt->bind_param("si", $new_value, $user_id);
    }

    if ($stmt->execute()) {
        $message = "User  updated successfully.";
    } else {
        $message = "Error updating user: " . $stmt->error;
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
    <title>User Management - Update User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        header {
            background: #69c26c;
            color: white;
            padding: 10px 20px;
            text-align: center;
        }
        nav {
            margin: 20px 0;
            text-align: center;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        nav a:hover {
            color: #5cb85c;
        }
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header>
        <h1>Bangladesh Portal System</h1>
    </header>

    <nav>
        <a href="homepage_admin.html">Admin Dashboard</a>
        <a href="homepage_user.html">Home</a>
        <a href="login_user.php">Sign In</a>
        <a href="about.html">About</a>
        <a href="contact.html">Contact</a>
    </nav>

    <div class="flex items-center justify-center h-screen">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h1 class="text-2xl font-bold text-center mb-6">Update User</h1>
            <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
            <form id="updateForm" action="update_user.php" method="POST" onsubmit="return confirmUpdate()">
                <div class="mb-4">
                    <label for="user_id" class="block text-gray-700">User  ID:</label>
                    <input type="text" id="user_id" name="user _id" class="w-full p-2 border border-gray-300 rounded mt-1" required>
                </div>
                <div class="mb-4">
                    <label for="update_field" class="block text-gray-700">Select Field to Update:</label>
                    <select id="update_field" name="update_field" class="w-full p-2 border border-gray-300 rounded mt-1" onchange="showField(this.value)">
                        <option value="">--Select--</option>
                        <option value="first_name">First Name</option>
                        <option value="middle_name">Middle Name</option>
                        <option value="last_name">Last Name</option>
                        <option value="main_email">Main Email</option>
                        <option value="dob">Date of Birth</option>
                    </select>
                </div>

                <div id="first_name" class="mb-4 hidden">
                    <label for="first_name_input" class="block text-gray-700">New First Name:</label>
                    <input type="text" id="first_name_input" name="first_name" class="w-full p-2 border border-gray-300 rounded mt-1">
                </div>

                <div id="middle_name" class="mb-4 hidden">
                    <label for="middle_name_input" class="block text-gray-700">New Middle Name:</label>
                    <input type="text" id="middle_name_input" name="middle_name" class="w-full p-2 border border-gray-300 rounded mt-1">
                </div>

                <div id="last_name" class="mb-4 hidden">
                    <label for="last_name_input" class="block text-gray-700">New Last Name:</label>
                    <input type="text" id="last_name_input" name="last_name" class="w-full p-2 border border-gray-300 rounded mt-1">
                </div>

                <div id="main_email" class="mb-4 hidden">
                    <label for="main_email_input" class="block text-gray-700">New Main Email:</label>
                    <input type="email" id="main_email_input" name="main_email" class="w-full p-2 border border-gray-300 rounded mt-1">
                </div>

                <div id="dob" class="mb-4 hidden">
                    <label for="dob_input" class="block text-gray-700">New Date of Birth:</label>
                    <input type="date" id="dob_input" name="dob" class="w-full p-2 border border-gray-300 rounded mt-1">
                </div>

                <button type="submit" class="w-full bg-green-500 text-white p-2 rounded mt-4 hover:bg-green-600">Update User</button>
            </form>

            <?php else: ?>
            <div class="mb-4">
                <p class="text-gray-700"><?php echo $message; ?></p>
            </div>
            <a href="update_useradmin.php" class="w-full bg-blue-500 text-white p-2 rounded mt-4 hover:bg-blue-600">Go Back to Update Form</a>
            <?php endif; ?>

            <button class="w-full bg-red-500 text-white p-2 rounded mt-4 hover:bg-red-600" onclick="cancelUpdate()">Cancel</button>
        </div>
    </div>

    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update this user information?");
        }

        function cancelUpdate() {
            window.location.href = "homepage_admin.html";
        }

        function showField(selectedField) {
            const fields = ['first_name', 'middle_name', 'last_name', 'main_email', 'dob'];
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