<?php
$host = "localhost";
$username = "root"; 
$password = ""; 
$database = "bnps"; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT UserID, FirstName, MiddleName, LastName, Main_email, DateOfBirth, Role, Address_Street, Address_City, Address_District, Address_Country FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        p {
            text-align: center;
            color: #555;
        }
    </style>
</head>
<body>

<h1>Users List</h1>

<div class="back-link">

    <a href="homepage_admin.html">Back to Home</a>

</div>

<?php if ($result && $result->num_rows > 0) { ?>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Date of Birth</th>
                <th>Role</th>
                <th>Street Address</th>
                <th>City</th>
                <th>District</th>
                <th>Country</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['UserID']); ?></td>
                    <td><?php echo htmlspecialchars($row['FirstName']); ?></td>
                    <td><?php echo htmlspecialchars($row['MiddleName']); ?></td>
                    <td><?php echo htmlspecialchars($row['LastName']); ?></td>
                    <td><?php echo htmlspecialchars($row['Main_email']); ?></td>
                    <td><?php echo htmlspecialchars($row['DateOfBirth']); ?></td>
                    <td><?php echo htmlspecialchars($row['Role']); ?></td>
                    <td><?php echo htmlspecialchars($row['Address_Street']); ?></td>
                    <td><?php echo htmlspecialchars($row['Address_City']); ?></td>
                    <td><?php echo htmlspecialchars($row['Address_District']); ?></td>
                    <td><?php echo htmlspecialchars($row['Address_Country']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } else { ?>
    <p>No users found in the database.</p>
<?php } ?>

<?php
$conn->close();
?>

</body>
</html>