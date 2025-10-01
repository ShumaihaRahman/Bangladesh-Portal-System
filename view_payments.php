<?php
$host = "localhost";
$username = "root"; 
$password = ""; 
$database = "bnps"; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all payments
$sql = "SELECT PaymentID, UserID, TaxID, Amount, PaymentDate, PaymentMethod FROM payment";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Payments</title>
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

<h1>Payments List</h1>

<div class="back-link">
    <a href="homepage_admin.html">Back to Home</a>
</div>

<?php if ($result && $result->num_rows > 0) { ?>
    <table>
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>User ID</th>
                <th>Tax ID</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Payment Method</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['PaymentID']); ?></td>
                    <td><?php echo htmlspecialchars($row['UserID']); ?></td>
                    <td><?php echo htmlspecialchars($row['TaxID']); ?></td>
                    <td><?php echo htmlspecialchars($row['Amount']); ?></td>
                    <td><?php echo htmlspecialchars($row['PaymentDate']); ?></td>
                    <td><?php echo htmlspecialchars($row['PaymentMethod']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } else { ?>
    <p>No payments found in the database.</p>
<?php } ?>

<?php
$conn->close();
?>

</body>
</html>