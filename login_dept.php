<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bnps");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle sign-in
if (isset($_POST['login'])) {
    $adminEmail = mysqli_real_escape_string($conn, $_POST['adminEmail']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch user data
    $query = "SELECT Password FROM department_administrator WHERE Email = ?";
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("s", $adminEmail);
        $stmt->execute();
        $stmt->store_result();
        
        // Check if email exists
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashedPassword);
            $stmt->fetch();
            
            // Verify password
            if (password_verify($password, $hashedPassword)) {
                // Start session and redirect to homepage
                session_start();
                $_SESSION['admin_email'] = $adminEmail; // Store admin email in session
                header("Location: homepage_admin.html");
                exit(); // Always exit after a header redirect
            } else {
                echo "<p style='color:red;'>Invalid password.</p>";
            }
        } else {
            echo "<p style='color:red;'>No administrator found with this email.</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color:red;'>Error preparing statement: " . $conn->error . "</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        nav {
            background: #5cb85c;
            padding: 10px;
            margin-bottom: 20px;
        }
        nav ul {
            list-style-type: none;
            padding: 0;
        }
        nav ul li {
            display: inline;
            margin-right: 20px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
        }
        nav ul li a:hover {
            text-decoration: underline;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #5cb85c;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #4cae4c;
        }
    </style>
</head>
<body>

<!-- Navigation Section -->
<nav>
    <ul>
        <li><a href="homepage_admin.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="services.html">E.Services</a></li>
        <li><a href="update_dept.php">Update</a></li>
        <li><a href="delete_dept.php">Delete</a></li>
        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>

<h2>Admin Sign In</h2>
<form method="POST" action="">
    <input type="email" name="adminEmail" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

</body>
</html>