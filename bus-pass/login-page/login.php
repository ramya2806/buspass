<?php
// Start a session to store user data
session_start();

// Define hardcoded credentials for admin and customer
$valid_admin_username = "admin";
$valid_admin_password = "password";
    
$valid_customer_username = "customer";
$valid_customer_password = "custpass";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate admin credentials
    if ($username === $valid_admin_username && $password === $valid_admin_password) {
        // Store the username in the session
        $_SESSION['username'] = $username;

        // Redirect to the admin homepage
        header("Location: admin.php");
        exit;
    }
    // Validate customer credentials
    elseif ($username === $valid_customer_username && $password === $valid_customer_password) {
        // Store the username in the session
        $_SESSION['username'] = $username;

        // Redirect to the customer login page
        header("Location: homepage.php");
        exit;
    } else {
        // Display an error message for invalid credentials
        echo "<h1>Invalid username or password</h1>";
    }
} else {
    // Redirect to the login page if accessed directly
    header("Location: index.html");
    exit;
}
?>
