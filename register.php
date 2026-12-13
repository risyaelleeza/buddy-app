<?php
include 'database_connection.php'; //[cite: 7]
session_start();

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']); //[cite: 7]
    $password = $_POST['password']; //[cite: 7]
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username already exists
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_res = $conn->query($check_sql);

        if ($check_res && $check_res->num_rows > 0) {
            $error = "Username is already taken. Please choose another.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT); //[cite: 7]
            $role = 'user'; // Default role for registration[cite: 7]

            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')"; //[cite: 7]
            if ($conn->query($sql) === TRUE) { //[cite: 7]
                $message = "Registration successful! <a href='login.php' style='color:#0b7285; font-weight:bold;'>Click here to Login</a>";
            } else {
                $error = "Error: " . $conn->error; //[cite: 7]
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - Buddy Application</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #aae3e2; /* Mint cyan background matching report */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Top Header */
        header {
            width: 100%;
            background-color: #0b7285;
            color: #ffffff;
            text-align: center;
            padding: 18px 0;
            font-size: 24px;
            font-weight: bold;
        }

        /* Content Area */
        .content {
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        /* White Card */
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 28px 32px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 360px;
            text-align: center;
        }

        .card h2 {
            font-size: 18px;
            color: #222222;
            margin-bottom: 18px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 12px;
            text-align: left;
        }

        .password-container {
            display: flex;
            gap: 6px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
            outline: none;
            background-color: #ffffff;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #0b7285;
        }

        /* Show Password Toggle Button */
        .btn-toggle-pw {
            background-color: #2b8a3e;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            padding: 0 10px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-toggle-pw:hover {
            background-color: #237032;
        }

        /* Green Submit Button */
        .btn-green {
            width: 100%;
            background-color: #2b8a3e;
            color: #ffffff;
            border: none;
            padding: 9px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.2s;
        }

        .btn-green:hover {
            background-color: #237032;
        }

        /* Blue Return Button */
        .btn-blue {
            display: block;
            background-color: #1971c2;
            color: #ffffff;
            text-decoration: none;
            padding: 9px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 4px;
            margin-top: 10px;
            transition: background 0.2s;
        }

        .btn-blue:hover {
            background-color: #155b9e;
        }

        .status-error {
            color: #e03131;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .status-success {
            color: #2b8a3e;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        /* Footer */
        footer {
            width: 100%;
            text-align: center;
            font-size: 11px;
            color: #495057;
            padding: 12px 0;
            background-color: transparent;
        }
    </style>
</head>
<body>

    <!-- Header Banner -->
    <header>Registration</header>

    <!-- Main Content Area -->
    <div class="content">
        <div class="card">
            <h2>User Registration</h2>

            <?php if (!empty($error)): ?>
                <div class="status-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (!empty($message)): ?>
                <div class="status-success"><?= $message ?></div>
            <?php endif; ?>

            <form method="post" action="register.php">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>

                <div class="form-group">
                    <div class="password-container">
                        <input type="password" name="password" id="regPassword" placeholder="Password" required>
                        <button type="button" class="btn-toggle-pw" onclick="toggleRegPassword()">Show Password</button>
                    </div>
                </div>

                <div class="form-group">
                    <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm Password" required>
                </div>

                <button type="submit" class="btn-green">Register</button>
            </form>

            <a href="main_page.php" class="btn-blue">Go Back to Main Page</a>
        </div>
    </div>

    <!-- Footer Banner -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

    <script>
        function toggleRegPassword() {
            const pwField = document.getElementById('regPassword');
            const confirmField = document.getElementById('confirmPassword');
            const newType = (pwField.type === 'password') ? 'text' : 'password';
            
            pwField.type = newType;
            confirmField.type = newType;
        }
    </script>
</body>
</html>