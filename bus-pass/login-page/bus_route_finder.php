<?php
// Array to store predefined routes and their status
$routes = [
    ["from" => "Annanagar", "to" => "Padi", "status" => "Route is clear"],
    ["from" => "Padi", "to" => "Korattur", "status" => "Route is struck"],
    ["from" => "Korattur", "to" => "Koyambedu", "status" => "Route is clear"],
    ["from" => "Annanagar", "to" => "Korattur", "status" => "Route is struck"], // Add more routes as needed
];

// Initialize result
$result = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fromPlace = ucwords(trim($_POST['from_place'])); // Get and sanitize the 'from' place
    $toPlace = ucwords(trim($_POST['to_place']));     // Get and sanitize the 'to' place

    $found = false;

    // Check the routes array for a match
    foreach ($routes as $route) {
        if ($route["from"] == $fromPlace && $route["to"] == $toPlace) {
            $result = "From $fromPlace to $toPlace: " . $route["status"];
            $found = true;
            break;
        }
    }

    // If no route is found
    if (!$found) {
        $result = "No route found between $fromPlace and $toPlace.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Route Checker</title>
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
            justify-content: center;
            align-items: center;
            color: #333;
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
    <div class="container">
        <h1>Route Checker</h1>
        <form method="POST" action="">
            <input type="text" name="from_place" placeholder="Enter From Place (e.g., Annanagar)" required>
            <input type="text" name="to_place" placeholder="Enter To Place (e.g., Padi)" required>
            <button type="submit">Check Route</button>
        </form>
        <?php if (!empty($result)) { ?>
            <p><strong><?php echo htmlspecialchars($result); ?></strong></p>
        <?php } ?>
    </div>
</body>
</html>
