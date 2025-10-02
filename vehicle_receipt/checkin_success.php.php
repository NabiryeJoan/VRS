<?php
// Optional: retrieve data via GET or SESSION if needed
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check-In Successful</title>
    <link rel="stylesheet" href="watermark.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            text-align: center;
            padding-top: 100px;
        }

        .success-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: inline-block;
        }

        h1 {
            color: green;
        }

        .btn {
            margin-top: 20px;
            padding: 10px 25px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="success-box">
        <h1>✅ Check-In Successful!</h1>
        <p>The vehicle has been successfully checked in.</p>
        <a class="btn" href="checkin_form.php">Check in Another Vehicle</a>
        <a class="btn" href="homepage.php">Back to Home</a>
    </div>
</body>
</html>
