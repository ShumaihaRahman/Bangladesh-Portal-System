<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bnps");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle sign-up
if (isset($_POST['register'])) {
    $departmentID = mysqli_real_escape_string($conn, $_POST['departmentID']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phoneNumber = mysqli_real_escape_string($conn, $_POST['phoneNumber']);
    $officeLocation = mysqli_real_escape_string($conn, $_POST['officeLocation']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $hireDate = mysqli_real_escape_string($conn, $_POST['hireDate']);
    $modifiedDate = date('Y-m-d H:i:s'); // Current timestamp
    $password = password_hash(mysqli_real_escape_string($conn, $_POST['password']), PASSWORD_DEFAULT);

    // Update the INSERT statement to remove DateOfHire
    $insert_record = "INSERT INTO department_administrator (DepartmentID, Email, PhoneNumber, OfficeLocation, Role, HireDate, ModifiedDate, Password)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($insert_record)) {
        $stmt->bind_param("ssssssss", $departmentID, $email, $phoneNumber, $officeLocation, $role, $hireDate, $modifiedDate, $password);
        
        if ($stmt->execute()) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Administrator Registration</title>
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
        form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            margin: auto;
            max-width: 500px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            background: #5cb85c;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover {
            background: #4cae4c;
        }
    </style>
</head>
<body>

<header>
    <h1>Bangladesh Portal System</h1>
</header>

<nav>
    <a href="homepage.html">Home</a>
    <a href="login_dept.php ">Sign In</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
</nav>

<h2>Department Administrator Sign Up</h2>
<form method="POST" action="">
    <input type="text" name="departmentID" placeholder="DepartmentID" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phoneNumber" placeholder="Phone Number" required>
    <input type="text" name="officeLocation" placeholder="Office Location" required>
    <input type="text" name="role" placeholder="Role" required>
    <input type="date" name="hireDate" placeholder="Hire Date" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
</form>

</body>
</html>
