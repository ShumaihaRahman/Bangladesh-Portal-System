<?php
include 'db_conn.php'; // Database connection

$statusMessage = "";
$ticketDetails = [];
$paymentDetails = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_POST['userID'];

  
$paymentStmt = $conn->prepare("SELECT 
                                        PaymentID, 
                                        TaxID, 
                                        Amount, 
                                        PaymentDate, 
                                        PaymentMethod 
                                    FROM 
                                        payment 
                                    WHERE 
                                        UserID = ?");
    $paymentStmt->bind_param("i", $userID);
    $paymentStmt->execute();
    $paymentStmt->store_result();
    $paymentStmt->bind_result($paymentID, $taxID, $amount, $paymentDate, $paymentMethod);

    while ($paymentStmt->fetch()) {
        $paymentDetails[] = [
            'PaymentID' => htmlspecialchars($paymentID),
            'TaxID' => htmlspecialchars($taxID),
            'Amount' => htmlspecialchars($amount),
            'PaymentDate' => htmlspecialchars($paymentDate),
            'PaymentMethod' => htmlspecialchars($paymentMethod)
        ];
    }

    $paymentStmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Payment Status</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col items-center min-h-screen">
    <header class="bg-[#93e9be] text-white w-full py-4 fixed top-0 left-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-4">
            <h1 class="text-xl font-bold">Bangladesh Portal System</h1>
        </div>
    </header>

    <nav class="bg-[#93e9be] text-white w-full py-2 fixed top-16 left-0 z-40">
        <div class="container mx-auto flex justify-center space-x-4">
            <a href="homepage_user.html" class="hover:underline">Home</a>
            <a href="about.html " class="hover:underline">About</a>
            <a href="contact.html" class="hover:underline">Contact</a>
        </div>
    </nav>

    <div class="container mx-auto p-4 mt-32">
        <h1 class="text-3xl font-bold text-center">Check Your Payment Status</h1>

        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md mx-auto mt-8">
            <div class="mb-4">
                <label for="userID" class="block text-gray-700 font-semibold">User  ID</label>
                <input type="text" id="userID" name="userID" placeholder="Enter Your User ID" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-700 transition duration-200">Check Status</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if (!empty($ticketDetails)): ?>
                <div class="mt-4 text-center text-green-600">
                    <p>Your ticket details:</p>
                    <p>Ticket ID: <?php echo $ticketDetails['TicketID']; ?></p>
                    <p>User ID: <?php echo $ticketDetails['UserID']; ?></p>
                    <p>User Name: <?php echo $ticketDetails['UserName']; ?></p>
                    <p>Issue Date: <?php echo $ticketDetails['IssueDate']; ?></p>
                    <p>Status: <?php echo $ticketDetails['Status']; ?></p>
                </div>
            <?php else: ?>
                <div class="mt-4 text-center text-red-600">
                    <p><?php echo $statusMessage; ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($paymentDetails)): ?>
                <div class="mt-8 text-center text-blue-600">
                    <h2 class="text-xl font-bold">Your Payment Details:</h2>
                    <table class="min-w-full mt-4 border border-gray-300">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border border-gray-300 px-4 py-2">Payment ID</th>
                                <th class="border border-gray-300 px-4 py-2">Tax ID</th>
                                <th class="border border-gray-300 px-4 py-2">Amount</th>
                                <th class="border border-gray-300 px-4 py-2">Payment Date</th>
                                <th class="border border-gray-300 px-4 py-2">Payment Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paymentDetails as $payment): ?>
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo $payment['PaymentID']; ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo $payment['TaxID']; ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo $payment['Amount']; ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo $payment['PaymentDate']; ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo $payment['PaymentMethod']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="mt-4 text-center text-red-600">
                    <p>No payment records found for that User ID.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="mt-8 text-center">
            <p>If you have any questions regarding the ticket or payment process, please contact our support team.</p>
            <a href="homepage.html" class="text-blue-500 hover:underline">Contact</a>
        </div>
    </div>

    <footer>
        <p style="text-align: center; padding: 20px;">&copy; 2024 Bangladesh Portal System</p>
    </footer>
</body>
</html>