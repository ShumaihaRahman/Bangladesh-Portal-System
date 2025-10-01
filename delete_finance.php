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

$deleteSuccess = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];

    $sql = "DELETE FROM service WHERE ServiceID=$id";

    if ($conn->query($sql) === TRUE) {
        $deleteSuccess = true;
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

// Fetch all records
$sql = "SELECT ServiceID, ServiceName, description FROM service";
$result = $conn->query($sql);

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Finance & Taxation Services</title>
    <p>Go to the <a href="homepage_admin.html">Admin Dashboard</a>.</p>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.0" defer></script>
</head>
<body class="bg-gray-100" x-data="{ showModal: <?php echo $deleteSuccess ? 'true' : 'false'; ?> }">
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4">Manage Finance & Taxation Services</h2>

        <!-- Table of Records -->
        <div class="bg-white shadow-md rounded my-6">
            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">ID</th>
                        <th class="py-2 px-4 border-b">Service Name</th>
                        <th class="py-2 px-4 border-b">Description</th>
                        <th class="py-2 px-4 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="py-2 px-4 border-b"><?php echo $row['ServiceID']; ?></td>
                        <td class="py-2 px-4 border-b"><?php echo $row['ServiceName']; ?></td>
                        <td class="py-2 px-4 border-b"><?php echo $row['description']; ?></td>
                        <td class="py-2 px-4 border-b">
                            <form method="POST" action="update_finance.php" class="inline">
                                <input type="hidden" name="id" value="<?php echo $row['ServiceID']; ?>">
                                <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded" href="update_finance.php" >Update</button>
                            </form>
                            <form method="POST" action="delete_finance.php" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                <input type="hidden" name="id" value="<?php echo $row['ServiceID']; ?>">
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Success Modal -->
        <div x-show="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" x-cloak>
            <div class="bg-white p-6 rounded shadow-md text-center">
                <p class="text-xl font-semibold">Record deleted successfully!</p>
                <button @click="showModal = false" class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Close</button>
            </div>
        </div>
    </div>
</body>
</html>
