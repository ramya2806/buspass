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
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      background-color: #f4f4f4;
    }

    .homepage-container {
      margin: 50px auto;
      padding: 20px;
      max-width: 600px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .menu {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
      margin-top: 20px;
    }

    .btn {
      padding: 10px 20px;
      background: rgb(245, 44, 127);
      border: none;
      color: white;
      font-size: 16px;
      cursor: pointer;
      border-radius: 5px;
      transition: background 0.3s ease;
      width: 80%;
      text-align: center;
    }

    .btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="homepage-container">
    <h1>Welcome to the Bus Pass Management System</h1>

    <div class="menu">
      <button class="btn" onclick="location.href='apply-pass.php'">Apply for a New Customer Pass</button>
      <button class="btn" onclick="location.href='view-pass.php'">View Customer Pass</button>
      <button class="btn" onclick="location.href='view-pending.php'">Pending passes</button>
      <button class="btn" onclick="location.href='approved-pass.php'">View Approved Passes</button>
    </div>
  </div>
</body>
</html>
