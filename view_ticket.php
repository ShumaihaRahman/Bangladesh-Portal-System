<?php
$host = "localhost";
$username = "root"; 
$password = ""; 
$database = "bnps"; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all tickets
$sql = "SELECT TicketID, UserID, ServiceID, IssueDate, ExpirationDate, Status FROM ticket";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Tickets</title>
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

<h1>Tickets List</h1>

<div class="back-link">
    <a href="homepage_admin.html">Back to Home</a>
</div>

<?php if ($result && $result->num_rows > 0) { ?>
    <table>
        <thead>
            <tr>
                <th>Ticket ID</th>
                <th>UserID</th>
                <th>Service ID</th>
                <th>Issue Date</th>
                <th>Expiration Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['TicketID']); ?></td>
                    <td><?php echo htmlspecialchars($row['UserID']); ?></td>
                    <td><?php echo htmlspecialchars($row['ServiceID']); ?></td>
                    <td><?php echo htmlspecialchars($row['IssueDate']); ?></td>
                    <td><?php echo htmlspecialchars($row['ExpirationDate']); ?></td>
                    <td><?php echo htmlspecialchars($row['Status']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } else { ?>
    <p>No tickets found in the database.</p>
<?php } ?>

<?php
$conn->close();
?>

</body>
</html>