<?php
require 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user';

    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);

    if ($stmt->rowCount() > 0) {
        $error = "Username or email already taken.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role]);
        header("Location: register.php?registered=1");
        exit;
    }
}

if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $success = "Account created successfully! You can now sign in.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        background-image: url('https://media.istockphoto.com/id/1405246054/photo/empty-warehouse-in-logistic-center.jpg?s=612x612&w=0&k=20&c=G2GPj8tAeTs71u3hHD9qze_8F41KsoTpopbW94CcRYs=');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
    }

   .form-container {
    background: rgba(255, 255, 255, 0.95);
    padding: 40px 60px;
    border-radius: 16px;
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
    width: 100%;
    max-width: 420px;
    margin: 0 auto; /* Center the form horizontally */
    box-sizing: border-box;
    text-align: center;
}

    

    h2 {
        margin-bottom: 25px;
        color: #333;
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input-group i {
        position: absolute;
        top: 13px;
        left: 12px;
        color: #888;
    }

    input {
        width: 100%;
        padding: 12px 12px 12px 38px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    input:focus {
        border-color: #6a11cb;
        outline: none;
    }

    button {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px;
        background: #6a11cb;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button i {
        font-size: 16px;
    }

    button:hover {
        background: #2575fc;
    }

    a {
        color: #2575fc;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    .error-msg {
        color: #b30000;
        background: #ffe0e0;
        padding: 10px 13px;
        border: 1px solid #f5c2c2;
        border-radius: 8px;
        margin-top: 15px;
        font-size: 14px;
    }

    .success-msg {
        color: #006600;
        background: #e1f7e7;
        padding: 10px 15px;
        border: 1px solid #b6e5b6;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
    }
    </style>
</head>
<body>
    <div class="form-container">
        
            <img src="data:image/jpeg;base64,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" alt="Logo" style="width: 100px; margin-bottom: 15px;">
        <h2><i class="fas fa-user-shield"></i> Register Account</h2>

        <?php if (!empty($success)) echo "<p class='success-msg'><i class='fas fa-check-circle'></i> $success</p>"; ?>

        <form method="post">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit"><i class="fas fa-user-plus"></i> Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Sign In</a></p>

        <?php if (!empty($error)) echo "<p class='error-msg'><i class='fas fa-exclamation-triangle'></i> $error</p>"; ?>
    </div>
</body>
</html>
