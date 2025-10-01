<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bnps");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit_ticket'])) {

    $userID = mysqli_real_escape_string($conn, $_POST['userID'] ?? '');

    $serviceID = mysqli_real_escape_string($conn, $_POST['serviceID'] ?? '');

    $issueDate = mysqli_real_escape_string($conn, $_POST['issueDate'] ?? '');

    $expirationDate = mysqli_real_escape_string($conn, $_POST['expirationDate'] ?? '');

    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');


  

    $insert_ticket = "INSERT INTO ticket (UserID, ServiceID, IssueDate, ExpirationDate, Status)

                      VALUES (?, ?, ?, ?, ?)";


    if ($stmt = $conn->prepare($insert_ticket)) {

        $stmt->bind_param("sssss", $userID, $serviceID, $issueDate, $expirationDate, $status);

        

        if ($stmt->execute()) {

            echo "Ticket submitted successfully! \n";

        } else {

            echo "Error: " . $stmt->error;

        }

        $stmt->close();

    } else {

        echo "Error preparing statement: \n" . $conn->error;

    }

}






$conn->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Ticket</title>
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

<h2>Submit Ticket</h2>
<form method="POST" action="">
    <input type="number" name="userID" placeholder="User ID" required>
    <input type="number" name="serviceID" placeholder="Service ID" required>
    <input type="date" name="issueDate" placeholder="Issue Date" required>
    <input type="date" name="expirationDate" placeholder="Expiration Date" required>
    <input type="text" name="status" placeholder="Status" required>
    <button type="submit" name="submit_ticket">Submit Ticket</button>
</form>

</body>
</html>