<?php
// Start a session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to the login page if not logged in
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bus Pass Management</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="homepage-container">
    <h1>Welcome to the Bus Pass Management System</h1>
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <div class="menu">
      <button class="btn" onclick="location.href='apply-pass.php'">Apply new Pass</button>
      <button class="btn" onclick="location.href='view-pass.php'">View Your Pass</button>
      <button class="btn" onclick="location.href='bustrack.php'">Track Bus Route</button>
    </div>
  </div>
</body>
</html>
