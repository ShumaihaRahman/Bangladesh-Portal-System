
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

$recordCreated = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_name = "Finance & Taxation";
    $description = $_POST["description"];

    $sql = "INSERT INTO service (ServiceName, description) VALUES ('$service_name', '$description')";

    if ($conn->query($sql) === TRUE) {
        $recordCreated = true;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch all records
$sql = "SELECT ServiceID, ServiceName, description FROM service WHERE ServiceName='Finance & Taxation'";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Finance & Taxation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.0" defer></script>
</head>
<body class="bg-gray-100" x-data="{ showModal: <?php echo $recordCreated ? 'true' : 'false'; ?> }">
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4">Create Finance & Taxation Service</h2>
        <form method="POST" action="create_finance.php" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Create</button>
            </div>
        </form>

        <!-- Success Modal -->
        <div x-show="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" x-cloak>
            <div class="bg-white p-6 rounded shadow-md text-center">
                <p class="text-xl font-semibold">New record created successfully!</p>
                <button @click="showModal = false" class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Close</button>
            </div>
        </div>

        <!-- Display Data -->
        <h2 class="text-2xl font-bold mb-4">Existing Finance & Taxation Services</h2>
        <table class="min-w-full bg-white shadow-md rounded mb-4">
            <thead>
                <tr>
                    <th class="py-2 px-4 bg-gray-200 text-gray-600 font-bold">ID</th>
                    <th class="py-2 px-4 bg-gray-200 text-gray-600 font-bold">Description</th>
                    <th class="py-2 px-4 bg-gray-200 text-gray-600 font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="py-2 px-4 border-b border-gray-200"><?php echo $row['ServiceID']; ?></td>
                            <td class="py-2 px-4 border-b border-gray-200"><?php echo $row['description']; ?></td>
                            <td class="py-2 px-4 border-b border-gray-200">
                                <a href="update_finance.php?id=<?php echo $row['ServiceID']; ?>" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded">Update</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="py-2 px-4 border-b border-gray-200 text-center">No records found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
