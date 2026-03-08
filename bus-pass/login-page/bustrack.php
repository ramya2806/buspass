<?php
// Array to store bus information
$busRoutes = [
    "70LCT" => "Korattur to Koyambedu",
    "35" => "Korattur to Broadway",
    "27C" => "Avadi to T. Nagar", // Add more routes as needed
];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busNumber = strtoupper(trim($_POST['bus_number'])); // Get input and sanitize it

    if (array_key_exists($busNumber, $busRoutes)) {
        $result = "The bus '$busNumber' travels from " . $busRoutes[$busNumber];
    } else {
        $result = "Bus number '$busNumber' not found in the system.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Route Finder</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-image: url('../images/bu.jpg');
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .header {
            margin-bottom: 20px;
        }

        .header a {
            text-decoration: none;
            color: #ffffff;
            background-color: #007bff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .header a:hover {
            background-color: #0056b3;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h1 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input[type="text"] {
            padding: 12px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus {
            border-color: #007bff;
        }

        button {
            padding: 12px;
            font-size: 1rem;
            font-weight: bold;
            color: #ffffff;
            background-color: #007bff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        p {
            font-size: 1rem;
            margin-top: 15px;
            color: #555;
        }

        p strong {
            color: #333;
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 1.5rem;
            }

            input, button {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="bus_route_finder.php">View Route Status</a>
    </div>
    <div class="container">
        <h1>Bus Route Finder</h1>
        <form method="POST" action="">
            <input type="text" name="bus_number" placeholder="Enter Bus Number (e.g., 70LCT)" required>
            <button type="submit">Find Route</button>
        </form>
        <?php if (isset($result)) { ?>
            <p><strong><?php echo htmlspecialchars($result); ?></strong></p>
        <?php } ?>
    </div>
</body>
</html>

