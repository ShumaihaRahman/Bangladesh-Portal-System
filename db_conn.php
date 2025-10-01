<?php

$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "bnps"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully to the database: $dbname"; // Success message
    
}

?>