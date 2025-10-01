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

$sql = "SELECT ServiceID, ServiceName, description FROM service WHERE ServiceName = 'Finance & Taxation'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Finance & Taxation Services</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["ServiceID"] . " - Description: " . $row["description"]  . "<br>";
    }
} else {
    echo "0 results";
}

$conn->close();
?>
