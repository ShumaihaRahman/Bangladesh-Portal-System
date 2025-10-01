<?php
include 'db_conn.php';

$statusMessage = "";
$paymentDetails = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_POST['userID'];

    $stmt = $conn->prepare("SELECT 
                                p.PaymentID, 
                                p.UserID,
                                p.TaxID,
                                p.Amount,
                                p.PaymentDate,
                                p.PaymentMethod
                            FROM 
                                payment p
                            WHERE 
                                p.UserID = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($paymentID, $userID, $taxID, $amount, $paymentDate, $paymentMethod);
    
    if ($stmt->num_rows > 0) {
        $userStmt = $conn->prepare("SELECT FirstName, MiddleName, LastName FROM users WHERE UserID = ?");
        $userStmt->bind_param("i", $userID);
        $userStmt->execute();
        $userStmt->bind_result($firstName, $middleName, $lastName);
        
        if ($userStmt->fetch()) {
            $fullName = trim($firstName . ' ' . $middleName . ' ' . $lastName);
            $userStmt->close();

            while ($stmt->fetch()) {
                $paymentDetails[] = [
                    'PaymentID' => htmlspecialchars($paymentID),
                    'UserID' => htmlspecialchars($userID),
                    'UserName' => htmlspecialchars($fullName),
                    'Tax ID' => htmlspecialchars($taxID),
                    'Amount' => htmlspecialchars($amount),
                    'Payment Date' => htmlspecialchars($paymentDate),
                    'Payment Method' => htmlspecialchars($paymentMethod)
                ];
            }
        } else {
            $statusMessage = "User  not found.";
        }
    } else {
        $statusMessage = "No payments found for that User ID.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Payment Details</title>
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
            <a href="about.html" class="hover:underline">About</a>
            <a href="contact.html" class="hover:underline">Contact</a>
        </div>
    </nav>

    <div class="container mx-auto p-4 mt-32">
        <h1 class="text-3xl font-bold text-center">Check Your Payment Details</h1>

        <form action="" method="POST" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md mx-auto mt-8">
            <div class="mb-4">
                <label for="userID" class="block text-gray-700 font-semibold">User   ID</label>
                <input type="text" id="userID" name="userID" placeholder="Enter Your User ID" required class="w-full mt-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-green -500 text-white py-2 rounded hover:bg-green-700 transition duration-200">Check Payment</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if (!empty($paymentDetails)): ?>
                <div class="mt-4 text-center text-green-600">
                    <p>Your payment details:</p>
                    <?php foreach ($paymentDetails as $payment): ?>
                        <div class="border p-4 mb-2 bg-gray-50 rounded">
                            <p>Payment ID: <?php echo $payment['PaymentID']; ?></p>
                            <p>User ID: <?php echo $payment['UserID']; ?></p>
                            <p>User Name: <?php echo $payment['UserName']; ?></p>
                            <p>Tax ID: <?php echo $payment['Tax ID']; ?></p>
                            <p>Amount: <?php echo $payment['Amount']; ?></p>
                            <p>Payment Date: <?php echo $payment['Payment Date']; ?></p>
                            <p>Payment Method: <?php echo $payment['Payment Method']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="mt-4 text-center text-red-600">
                    <p><?php echo $statusMessage; ?></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="mt-8 text-center">
            <p>If you have any questions regarding the payment process, please contact our support team.</p>
            <a href="homepage.html" class="text-blue-500 hover:underline">Contact</a>
        </div>
    </div>

    <footer>
        <p style="text-align: center; padding: 20px;">&copy; 2024 Bangladesh Portal System</p>
    </footer>
</body>
</html>