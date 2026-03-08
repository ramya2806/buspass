<?php
// Start a session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit;
}

// Database connection
$host = "localhost";
$user = "root";
$password = "jayashree@2005"; // Replace with your actual password
$database = "bus_pass_db";

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the 'status' column exists
$sql_check_column = "SHOW COLUMNS FROM applications LIKE 'status'";
$check_result = $conn->query($sql_check_column);

if ($check_result->num_rows > 0) {
    // If the 'status' column exists, proceed with the query
    $sql = "SELECT * FROM applications WHERE status = 'approved'";
} else {
    // If the 'status' column doesn't exist, handle the error or adjust accordingly
    echo "<p class='no-data'>The 'status' column does not exist in the applications table. Please check the database structure.</p>";
    exit; // Stop further execution if the column doesn't exist
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Passes</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: rgb(245, 44, 127);
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-data {
            color: red;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Approved Passes</h2>

    <?php
    // Check if any approved passes are found
    if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Route</th>
                    <th>Pass Type</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Amount</th>
                    <th>Discounted Amount</th>
                </tr>";

        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['full_name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['route']}</td>
                    <td>{$row['pass_type']}</td>
                    <td>{$row['from_date']}</td>
                    <td>{$row['to_date']}</td>
                    <td>{$row['amount']}</td>
                    <td>{$row['discounted_amount']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='no-data'>No approved passes found.</p>";
    }
    ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
