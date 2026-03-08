<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database credentials
    $host = "localhost";
    $user = "root";
    $password = "jayashree@2005"; // 🔐 Replace with actual password
    $database = "bus_pass_db";

    // Create database connection
    $conn = new mysqli($host, $user, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error);
    }

    // Retrieve and sanitize form data
    $fullName = $conn->real_escape_string($_POST['fullName']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) ? $conn->real_escape_string($_POST['email']) : die("❌ Invalid email format.");
    $age = filter_var($_POST['age'], FILTER_VALIDATE_INT) ? (int)$_POST['age'] : die("❌ Invalid age input.");
    $gender = $conn->real_escape_string($_POST['gender']);
    $route = $conn->real_escape_string($_POST['route']);
    $passType = strtolower($conn->real_escape_string($_POST['passType']));
    $fromDate = $conn->real_escape_string($_POST['fromDate']);
    $toDate = $conn->real_escape_string($_POST['toDate']);
    $proofType = $conn->real_escape_string($_POST['proofType']);
    $status = $conn->real_escape_string($_POST['status']);

    // File upload handling
    $proofFileName = "";
    $allowedTypes = ["jpg", "jpeg", "png", "pdf"];
    $targetDir = "uploads/";

    // Ensure the upload directory exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Check if file is uploaded
    if (!empty($_FILES["proofUpload"]["name"])) {
        $originalFileName = basename($_FILES["proofUpload"]["name"]);
        $fileType = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));
        $proofFileName = uniqid("proof_", true) . "." . $fileType;
        $targetFilePath = $targetDir . $proofFileName;

        if ($_FILES["proofUpload"]["error"] === 0) {
            if (in_array($fileType, $allowedTypes)) {
                if (!move_uploaded_file($_FILES["proofUpload"]["tmp_name"], $targetFilePath)) {
                    die("❌ Error moving uploaded file.");
                }
            } else {
                die("❌ Invalid file format. Only JPG, JPEG, PNG, and PDF are allowed.");
            }
        } else {
            die("❌ File upload error: " . $_FILES["proofUpload"]["error"]);
        }
    } else {
        die("❌ No file uploaded. Please select a file.");
    }

    // Ensure proof file name is not empty
    if (empty($proofFileName)) {
        die("❌ File upload failed, proof file name is empty.");
    }

    // Determine base amount based on age group
    if ($age <= 18) {
        $baseAmount = 500; // Students
        $concession = 0.05; // 5% discount
    } elseif ($age > 18 && $age <= 50) {
        $baseAmount = 800; // Adults
        $concession = 0.08; // 8% discount
    } else {
        $baseAmount = 600; // Senior citizens
        $concession = 0.10; // 10% discount
    }

    // Adjust amount based on pass type
    switch ($passType) {
        case "monthly":
            $totalAmount = $baseAmount;
            break;
        case "quarterly":
            $totalAmount = $baseAmount * 3;
            break;
        case "yearly":
            $totalAmount = $baseAmount * 12;
            break;
        default:
            die("❌ Invalid pass type.");
    }

    // Calculate final discounted amount
    $discountedAmount = $totalAmount - ($totalAmount * $concession);

    // Insert data into the database using a prepared statement
    $stmt = $conn->prepare("INSERT INTO applications 
        (full_name, email, age, gender, route, pass_type, from_date, to_date, proof_type, proof_upload, amount, concession, discounted_amount, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssisssssssdsss", 
        $fullName, $email, $age, $gender, $route, $passType, $fromDate, $toDate, $proofType, $proofFileName, $totalAmount, $concession, $discountedAmount, $status);

    if ($stmt->execute()) {
        echo "✅ Application submitted successfully! File saved as: " . htmlspecialchars($proofFileName);
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    // Close connection
    $stmt->close();
    $conn->close();
} else {
    echo "❌ Invalid request.";
}
?>
