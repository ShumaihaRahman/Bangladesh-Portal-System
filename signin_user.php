<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bnps");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle sign-up
if (isset($_POST['register'])) {
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName'] ?? '');
    $middleName = mysqli_real_escape_string($conn, $_POST['middleName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $mainEmail = mysqli_real_escape_string($conn, $_POST['mainEmail']);
    $dateOfBirth = mysqli_real_escape_string($conn, $_POST['dateOfBirth']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $addressStreet = mysqli_real_escape_string($conn, $_POST['addressStreet']);
    $addressCity = mysqli_real_escape_string($conn, $_POST['addressCity']);
    $addressDistrict = mysqli_real_escape_string($conn, $_POST['addressDistrict']);
    $addressCountry = mysqli_real_escape_string($conn, $_POST['addressCountry']);
    $password = password_hash(mysqli_real_escape_string($conn, $_POST['password']), PASSWORD_DEFAULT);
    

    // Insert record into the database
    $insert_record = "INSERT INTO users (FirstName, MiddleName, LastName, main_email, DateOfBirth, Role, Address_Street, Address_City, Address_District, Address_Country, password)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($insert_record)) {
        $stmt->bind_param("sssssssssss", $firstName, $middleName, $lastName,$mainEmail, $dateOfBirth, $role, $addressStreet, $addressCity, $addressDistrict, $addressCountry, $password);
        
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
    <title>User Registration</title>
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
    <a href="login_user.php">Sign In</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
</nav>

<h2>Sign Up</h2>
<form method="POST" action="">
    <input type="text" name="firstName" placeholder="First Name" required>
    <input type="text" name="middleName" placeholder="Middle Name">
    <input type="text" name="lastName" placeholder="Last Name" required>
    <input type="email" name="mainEmail" placeholder="Email" required>
    <input type="date" name="dateOfBirth" placeholder="Date of Birth">
    <input type="text" name="role" placeholder="Role">
    <input type="text" name="addressStreet" placeholder="Address Street">
    <input type="text" name="addressCity" placeholder="Address City">
    <input type="text" name="addressDistrict" placeholder="Address District">
    <input type="text" name="addressCountry" placeholder="Address Country">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
</form>

</body>
</html>