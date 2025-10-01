<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bnps");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle sign-in
if (isset($_POST['login'])) {
    $mainEmail = mysqli_real_escape_string($conn, $_POST['mainEmail']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch user data
    $query = "SELECT password FROM users WHERE main_email = ?";
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("s", $mainEmail);
        $stmt->execute();
        $stmt->store_result();
        
        // Check if email exists
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashedPassword);
            $stmt->fetch();
            
            // Verify password
            if (password_verify($password, $hashedPassword)) {
                // Start session and redirect to homepage
                session_start();
                $_SESSION['user_email'] = $mainEmail; // Store user email in session if needed
                header("Location: homepage_user.html");
                exit(); // Always exit after a header redirect
            } else {
                echo "<p style='color:red;'>Invalid password.</p>";
            }
        } else {
            echo "<p style='color:red;'>No user found with this email.</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color:red;'>Error preparing statement: " . $conn->error . "</p>";
    }
}

$conn->close();
?>



</body>
</html>

<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   User Login
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Arial', sans-serif;
        }
  </style>
 </head>
 <body class="bg-gray-100 flex flex-col items-center min-h-screen">
  <!-- Header Section -->
  <header class="bg-emerald-600 w-full py-4">
   <div class="text-center text-white text-2xl font-bold">
    Bangladesh National Portal
   </div>
  </header>
  <!-- Navigation Section -->
  <nav class="bg-emerald-600 w-full py-4">
   <ul class="flex justify-center space-x-8">
    <li>
     <a class="text-white hover:underline" href="homepage.html">
      Home
     </a>
    </li>
    <li>
     <a class="text-white hover:underline" href="about.html">
      About
     </a>
    </li>
    <li>
     <a class="text-white hover:underline" href="Services.html">
      E.Services
     </a>
    </li>
    <li>
     <a class="text-white hover:underline" href="contact.html">
      Contact
     </a>
    </li>
   </ul>
  </nav>
  <!-- Login Form Section -->
  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-4xl mt-10 flex">
   <div class="w-1/2">
    <h2 class="text-2xl font-bold mb-6 text-center">
     User Sign In
    </h2>
    <form action="" method="POST">
     <input class="w-full p-3 mb-4 border border-gray-300 rounded-lg" name="mainEmail" placeholder="Email" required="" type="email"/>
     <input class="w-full p-3 mb-4 border border-gray-300 rounded-lg" name="password" placeholder="Password" required="" type="password"/>
     <button class="w-full bg-emerald-600 text-white p-3 rounded-lg hover:bg-emerald-500" name="login" type="submit">
      Login
     </button>
    </form>
   </div>
   <div class="w-1/2 flex items-center justify-center">
    <img alt="Placeholder image of a user login illustration" class="rounded-lg shadow-lg" height="300" src="360_F_595420804_ViV8UoCLhdRGZuPA0PcqFAvoHZ2qz3WC.jpg" width="300"/>
   </div>
  </div>
 </body>
</html>
