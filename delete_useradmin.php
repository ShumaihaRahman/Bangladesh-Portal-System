<?php
session_start();
include 'db_conn.php'; // Include your database connection

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the input values
    $mainEmail = $_POST['main_email']; 
    $password = $_POST['password']; 

    // Start a transaction
    $conn->begin_transaction();

    try {
        // Prepare the query to verify the user
        $verifyUserQuery = "SELECT * FROM users WHERE Main_email = ?"; 
        $stmtVerify = $conn->prepare($verifyUserQuery);
        $stmtVerify->bind_param("s", $mainEmail); // Bind email as string
        $stmtVerify->execute();
        $result = $stmtVerify->get_result();

        // Check if user exists
        // Check if user exists
if ($result->num_rows === 0) {
    echo '<div style="color: red; font-weight: bold; text-align: center; margin-top: 20px;">';
    echo "<p>No user found with the provided email. Please check your email and try again.</p>";
    echo '<button onclick="history.back()" style="padding: 10px 15px; background-color: #69c26c; color: white; border: none; border-radius: 5px; cursor: pointer;">Go Back</button>';
    echo '</div>';
    exit();
}

$user = $result->fetch_assoc();

// Verify password (assuming passwords are hashed)
if (!password_verify($password, $user['password'])) {
    echo '<div style="color: red; font-weight: bold; text-align: center; margin-top: 20px;">';
    echo "<p>Incorrect password. Please try again.</p>";
    echo '<button onclick="history.back()" style="padding: 10px 15px; background-color: #69c26c; color: white; border: none; border-radius: 5px; cursor: pointer;">Go Back</button>';
    echo '</div>';
    exit();
}

        // Get user ID
        $userID = $user['UserID']; 

        // Execute delete query from the users table
        $deleteUserQuery = "DELETE FROM users WHERE UserID = ?"; 
        $stmtDeleteUser  = $conn->prepare($deleteUserQuery);
        $stmtDeleteUser ->bind_param("i", $userID); 
        $stmtDeleteUser ->execute();

        // Commit the transaction
        $conn->commit();

        // Redirect to success page
        session_destroy();
        header("Location: delete_success.php?success=true"); 
        exit();
    } catch (Exception $e) {
        // Rollback the transaction if something failed
        $conn->rollback();
        echo "Error deleting account: " . $e->getMessage();
    } finally {
        // Close statements
        $stmtVerify->close();
        if (isset($stmtDeleteUser )) {
            $stmtDeleteUser ->close(); // Only close if it was created
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
    <link rel="stylesheet" href="styles.css"> <!-- Optional: Link to your CSS file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            margin: 0;
        }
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
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 300px;
            margin: auto; /* Center the container */
        }
        h1 {
            margin-bottom: 20px;
            font-size: 24px;
        }
        p {
            margin-bottom: 20px;
            font-size: 14px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-delete, .btn-cancel {
            background-color: #79ea5d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            width: 100%;
        }
        .btn-delete:hover {
            background-color: #c82512;
            color: rgb(0, 0, 0);
        }
        .btn-cancel {
            background-color: #72dc58;
        }
        .btn-cancel:hover {
            background-color: #da5326;
            color: rgb(0, 0, 0);
        }
    </style>
</head>
<body>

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

<div class="container">
    <h1>Delete Your Account</h1>
    <p>Are you sure you want to delete your account? This action cannot be undone.</p>
    
    <form id="deleteForm" action="delete_user.php" method="POST">
        <input type="text" name="main_email" placeholder="Enter your Main Email" required>
        <input type="password" name="password" placeholder="Enter your Password" required>
        <button type="submit" class="btn-delete">Yes, Delete My Account</button>
    </form>
    
    <button class="btn-cancel" onclick="window.location.href='homepage_user.html'">Cancel</button>
</div>

</body>
</html>