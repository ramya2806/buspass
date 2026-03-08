<?php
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

// Handle Approval
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve'])) {
    $pass_id = $_POST['pass_id'];
    $authority_name = $conn->real_escape_string($_POST['authority_name']);

    if (!empty($authority_name)) {
        // Update status to "Approved"
        $updateQuery = "UPDATE applications SET status = 'Approved', approving_authority = ?, denial_reason = NULL WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("si", $authority_name, $pass_id);
        if ($stmt->execute()) {
            echo "<p class='success'>✅ Pass Approved Successfully!</p>";
        } else {
            echo "<p class='error'>❌ Error Approving Pass.</p>";
        }
        $stmt->close();
    } else {
        echo "<p class='error'>❌ Approving Authority Name is required!</p>";
    }
}

// Handle Denial
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['deny'])) {
    $pass_id = $_POST['pass_id'];
    $authority_name = $conn->real_escape_string($_POST['authority_name']);
    $denial_reason = isset($_POST['denial_reason']) ? $conn->real_escape_string($_POST['denial_reason']) : '';

    if (!empty($authority_name)) {
        // Update status to "Denied" with denial reason
        $updateQuery = "UPDATE applications SET status = 'Denied', denial_reason = ?, approving_authority = ? WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("ssi", $denial_reason, $authority_name, $pass_id);
        if ($stmt->execute()) {
            echo "<p class='error'>❌ Pass Denied Successfully!</p>";
        } else {
            echo "<p class='error'>❌ Error Denying Pass.</p>";
        }
        $stmt->close();
    } else {
        echo "<p class='error'>❌ Approving Authority Name is required!</p>";
    }
}

// Fetch only "Pending" passes
$query = "SELECT id, full_name, email, age, gender, route, pass_type, from_date, to_date, proof_upload, status 
          FROM applications WHERE status = 'Pending'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Pending Passes</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      text-align: center;
      margin: 20px;
    }
    .container {
      max-width: 800px;
      margin: 20px auto;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .pass-card {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin-bottom: 15px;
      text-align: left;
    }
    .pending { color: orange; font-weight: bold; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .form-group {
      margin-top: 10px;
    }
    .form-group label {
      font-weight: bold;
    }
    .form-group input, .form-group textarea {
      width: 95%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }
    .btn {
      padding: 8px 12px;
      border: none;
      cursor: pointer;
      border-radius: 5px;
      margin-top: 10px;
    }
    .btn-approve {
      background-color: green;
      color: white;
    }
    .btn-approve:hover {
      background-color: darkgreen;
    }
    .btn-deny {
      background-color: red;
      color: white;
    }
    .btn-deny:hover {
      background-color: darkred;
    }
    .denial-reason {
      display: none;
    }
  </style>
  <script>
    function showDenialReason(id) {
      document.getElementById('denial-reason-' + id).style.display = 'block';
    }
  </script>
</head>
<body>
  <div class="container">
    <h1>Pending Bus Pass Applications</h1>
    
    <?php
    if ($result->num_rows > 0) {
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
            echo "<p><strong>Status:</strong> <span class='pending'>⏳ Pending</span></p>";

            // Proof Document
            $proofFile = htmlspecialchars($row['proof_upload']);
            $proofPath = "uploads/" . $proofFile;

            if (!empty($proofFile) && file_exists($proofPath)) {
                echo "<p><a href='" . $proofPath . "' target='_blank'>View Proof Document</a></p>";
            } else {
                echo "<p class='error'>⚠️ No proof document available.</p>";
            }

            // Approval & Denial Form
            echo "<form method='POST'>";
            echo "<input type='hidden' name='pass_id' value='" . $row['id'] . "'>";
            echo "<div class='form-group'>";
            echo "<label for='authority_name'>Approving Authority Name:</label>";
            echo "<input type='text' name='authority_name' required>";
            echo "</div>";
            echo "<button type='submit' name='approve' class='btn btn-approve'>Approve Pass</button>";
            echo "<button type='button' class='btn btn-deny' onclick='showDenialReason(" . $row['id'] . ")'>Deny Pass</button>";

            echo "<div class='form-group denial-reason' id='denial-reason-" . $row['id'] . "' style='display: none;'>";
            echo "<label for='denial_reason'>Denial Reason:</label>";
            echo "<textarea name='denial_reason'></textarea>"; // Removed `required` here
            echo "<button type='submit' name='deny' class='btn btn-deny'>Confirm Denial</button>";
            echo "</div>";

            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p>No pending passes found.</p>";
    }

    $conn->close();
    ?>
  </div>
</body>
</html>
