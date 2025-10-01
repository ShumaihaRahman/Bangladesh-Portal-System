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

$updateSuccess = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"]) && isset($_POST["description"])) {
    $id = $_POST["id"];
    $description = $_POST["description"];

    if (!empty($id) && !empty($description)) {
        $sql = "UPDATE service SET description='$description' WHERE ServiceID=$id";

        if ($conn->query($sql) === TRUE) {
            $updateSuccess = true;
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Finance & Taxation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@1.19.1/dist/full.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.0" defer></script>
    <script>
        function handleFormSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const id = form.id.value.trim();
            const description = form.description.value.trim();

            if (id && description) {
                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form)
                })
                .then(response => response.text())
                .then(result => {
                    if (result.includes("Record updated successfully!")) {
                        document.getElementById('successModal').style.display = 'block';
                    } else {
                        alert(result);
                    }
                });
            } else {
                alert('Please fill out both fields.');
            }
        }

        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
            window.location.href = 'delete_finance.php';
        }
    </script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4">Update Finance & Taxation Service</h2>

        <form method="POST" action="update_finance.php" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4" onsubmit="handleFormSubmit(event)">
            <div class="mb-4">
                <label for="id" class="block text-gray-700 text-sm font-bold mb-2">ID:</label>
                <input type="number" id="id" name="id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
                <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update</button>
            </div>
        </form>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center" style="display: none;">
        <div class="bg-white p-6 rounded shadow-md text-center">
            <p class="text-xl font-semibold">Record updated successfully!</p>
            <button onclick="closeModal()" class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Close</button>
        </div>
    </div>
</body>
</html>
