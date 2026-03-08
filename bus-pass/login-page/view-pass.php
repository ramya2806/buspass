<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database credentials
    $host = "localhost";
    $user = "root";
    $password = "jayashree@2005";
    $database = "bus_pass_db";

    // Create a connection
    $conn = new mysqli($host, $user, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Retrieve the searched name
    $searchName = $conn->real_escape_string($_POST['searchName']);

    // Query to fetch the pass details
    $query = "SELECT full_name, email, age, gender, route, pass_type, from_date, to_date, proof_upload, status 
              FROM applications WHERE full_name LIKE ?";

    $stmt = $conn->prepare($query);
    $searchParam = "%" . $searchName . "%";
    $stmt->bind_param("s", $searchParam);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<div class='results-container'>";
        echo "<h1>Pass Details</h1>";
        while ($row = $result->fetch_assoc()) {
            echo "<div class='pass-card'>";
            echo "<p><strong>Full Name:</strong> " . htmlspecialchars($row['full_name']) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
            echo "<p><strong>Age:</strong> " . htmlspecialchars($row['age']) . "</p>";
            echo "<p><strong>Gender:</strong> " . htmlspecialchars($row['gender']) . "</p>";
            echo "<p><strong>Route:</strong> " . htmlspecialchars($row['route']) . "</p>";
            echo "<p><strong>Pass Type:</strong> " . htmlspecialchars($row['pass_type']) . "</p>";
            echo "<p><strong>Valid From:</strong> " . htmlspecialchars($row['from_date']) . "</p>";
            echo "<p><strong>Valid To:</strong> " . htmlspecialchars($row['to_date']) . "</p>";

            // Status Update
            echo "<p><strong>Status:</strong> ";
            if (strtolower($row['status']) == "approved") {
                echo "<span class='approved'>✅ Approved</span>";
            } elseif (strtolower($row['status']) == "pending") {
                echo "<span class='pending'>⏳ Pending</span>";
            } else {
                echo "<span class='unknown'>⚠️ Unknown Status</span>";
            }
            echo "</p>";

            // Calculate days left for renewal
            $toDate = new DateTime($row['to_date']);
            $currentDate = new DateTime();
            $daysLeft = $currentDate->diff($toDate)->days;
            if ($currentDate > $toDate) {
                echo "<p class='expired'>⚠️ Your pass expired on " . $toDate->format('Y-m-d') . ". Please renew it immediately.</p>";
            } else {
                echo "<p class='valid'>✅ Your pass is valid. " . $daysLeft . " days left until renewal.</p>";
            }

            // Display proof upload
            $proofFile = htmlspecialchars($row['proof_upload']);
            $proofPath = "uploads/" . $proofFile;
            $imageExtensions = ['jpg', 'jpeg', 'png'];
            $fileExtension = strtolower(pathinfo($proofPath, PATHINFO_EXTENSION));

            if (!empty($proofFile) && file_exists($proofPath)) {
                echo "<p><strong>Proof Document:</strong></p>";
                if (in_array($fileExtension, $imageExtensions)) {
                    echo "<img src='" . $proofPath . "' alt='Uploaded Proof' width='200' height='200' style='border: 1px solid #ddd; border-radius: 5px;'>";
                } else {
                    echo "<p><a href='" . $proofPath . "' target='_blank'>View Document</a></p>";
                }
            } else {
                echo "<p class='no-file'>⚠️ No proof document available.</p>";
            }

            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<div class='no-results'>No results found for the name: " . htmlspecialchars($searchName) . "</div>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Bus Pass</title>
  <style>
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background-image: url('../images/B.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    .view-container {
      max-width: 600px;
      margin: 50px auto;
      background-color: #ffffff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
    }
    .results-container {
      max-width: 800px;
      margin: 20px auto;
      text-align: left;
    }
    .search-form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .form-group label {
      font-weight: bold;
      margin-bottom: 5px;
      color: #444;
    }
    .form-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 14px;
    }
    .btn {
      padding: 10px 20px;
      background-color: #4461e2;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s ease;
    }
    .btn:hover {
      background-color: #374fc0;
    }
    .pass-card {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin-bottom: 15px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    .expired { color: #e63946; font-weight: bold; }
    .valid { color: #2a9d8f; font-weight: bold; }
    .approved { color: green; font-weight: bold; }
    .pending { color: orange; font-weight: bold; }
    .unknown { color: red; font-weight: bold; }
    .no-results { text-align: center; font-size: 18px; color: #e63946; font-weight: bold; }
  </style>
</head>
<body>
  <div class="view-container">
    <h1>Search for a Bus Pass</h1>
    <form action="view-pass.php" method="POST" class="search-form">
      <div class="form-group">
        <label for="searchName">Enter Name:</label>
        <input type="text" id="searchName" name="searchName" placeholder="Enter full name" required>
      </div>
      <button type="submit" class="btn">Search</button>
    </form>
  </div>
</body>
</html>
