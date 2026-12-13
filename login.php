<?php
include 'database_connection.php';
session_start();

// If user already logged in, redirect straight to their dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            // Route based on role
            if ($row['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();
        } else {
            $error_msg = "Invalid password.";
        }
    } else {
        $error_msg = "No user found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Buddy Application</title>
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

        /* Show Password Button */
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

        /* Green Login Button */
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

        /* Blue Back to Main Page Button */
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

        .error-msg {
            color: #e03131;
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

    <!-- Top Header -->
    <header>Login</header>

    <!-- Main Content Container -->
    <div class="content">
        <div class="card">
            <h2>User Login</h2>

            <?php if (!empty($error_msg)): ?>
                <div class="error-msg"><?= htmlspecialchars($error_msg) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>

                <div class="form-group">
                    <div class="password-container">
                        <input type="password" name="password" id="passwordField" placeholder="Password" required>
                        <button type="button" class="btn-toggle-pw" onclick="togglePasswordVisibility()">Show Password</button>
                    </div>
                </div>

                <button type="submit" class="btn-green">Login</button>
            </form>

            <a href="main_page.php" class="btn-blue">Go Back to Main Page</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

    <script>
        function togglePasswordVisibility() {
            const pwField = document.getElementById('passwordField');
            if (pwField.type === 'password') {
                pwField.type = 'text';
            } else {
                pwField.type = 'password';
            }
        }
    </script>
</body>
</html>