<?php
session_start();

// Destroy the session to log the user out
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Warehouse System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        .logout-message {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logout-message h1 {
            color: #00adb5;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .logout-message p {
            color: #333;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .button {
            background-color: #00adb5;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 18px;
        }

        .button:hover {
            background-color: #008b8b;
        }

        .button i {
            margin-right: 8px;
        }
    </style>
</head>
<body>

    <div class="logout-message">
        <h1><i class="fas fa-sign-out-alt"></i> You Have Been Logged Out</h1>
        <p>Thank you for using the system. You have successfully logged out. Click below to go back to the login page.</p>
        <a href="login.php">
            <button class="button"><i class="fas fa-arrow-right"></i> Go to Login</button>
        </a>
    </div>

</body>
</html>
