<?php
include 'database_connection.php';
session_start();

// If already logged in, redirect directly to dashboard
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}

$login_error = "";
$register_msg = "";

// 1. Handle Login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();
        } else {
            $login_error = "Invalid password.";
        }
    } else {
        $login_error = "No user found.";
    }
}

// 2. Handle Registration POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $admin_key = trim($_POST['admin_key'] ?? '');

    $check_sql = "SELECT id FROM users WHERE username = '$username'";
    $check_res = $conn->query($check_sql);

    if ($check_res && $check_res->num_rows > 0) {
        $register_msg = "<span style='color: #e03131;'>Username already taken.</span>";
    } else {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $role = ($admin_key === 'ADMIN2026') ? 'admin' : 'user';

        $ins_sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed', '$role')";
        if ($conn->query($ins_sql) === TRUE) {
            $new_id = $conn->insert_id;
            $_SESSION['user_id'] = $new_id;
            $_SESSION['role'] = $role;

            if ($role === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();
        } else {
            $register_msg = "<span style='color: #e03131;'>Error: " . $conn->error . "</span>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buddy Application</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #2e2652;
        }

        /* Top Purple Header */
        .header-top {
            background-color: #5c54a4;
            padding: 24px 0 20px;
            text-align: center;
        }

        .circle-logo {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background-color: #127475;
            margin: 0 auto 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .circle-logo .txt-top {
            font-size: 6px;
            font-weight: bold;
            letter-spacing: 0.5px;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .circle-logo i {
            font-size: 22px;
            margin: 3px 0;
        }

        .circle-logo .txt-bottom {
            font-size: 5.5px;
            font-weight: bold;
            letter-spacing: 0.4px;
            line-height: 1.1;
            text-transform: uppercase;
        }

        .header-title {
            color: #0b071a;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: 1px;
        }

        /* Hero Banner Section */
        .hero-banner {
            flex: 1;
            position: relative;
            background: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=80') center center / cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
        }

        .badge-title {
            background-color: #ffd9ce;
            color: #110e20;
            font-weight: 800;
            font-size: 24px;
            letter-spacing: 0.8px;
            padding: 8px 22px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
            margin-bottom: 12px;
            display: inline-block;
        }

        .badge-subtitle {
            background-color: #ffffff;
            color: #222222;
            font-weight: 600;
            font-size: 14px;
            padding: 7px 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            display: inline-block;
            margin-bottom: 25px;
        }

        /* Auth Card */
        .auth-card {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 8px;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
            overflow: hidden;
            text-align: left;
        }

        .auth-tabs {
            display: flex;
            background-color: #e9ecef;
            border-bottom: 1px solid #ced4da;
        }

        .tab-btn {
            flex: 1;
            padding: 12px 0;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            border: none;
            background: none;
            cursor: pointer;
            color: #495057;
            transition: 0.2s;
        }

        .tab-btn.active {
            background-color: #ffffff;
            color: #127475;
            border-bottom: 2px solid #127475;
        }

        .auth-body {
            padding: 22px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #333;
            margin-bottom: 4px;
        }

        .form-group input {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
        }

        .btn-submit {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            color: #ffffff;
            cursor: pointer;
            margin-top: 8px;
        }

        .btn-green {
            background-color: #2b8a3e;
        }
        .btn-green:hover {
            background-color: #237032;
        }

        .btn-blue {
            background-color: #1971c2;
        }
        .btn-blue:hover {
            background-color: #155b9e;
        }

        .status-msg {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
            text-align: center;
        }

        /* Footer */
        footer {
            background-color: #3b3370;
            color: rgba(255, 255, 255, 0.85);
            text-align: center;
            padding: 10px 15px;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="header-top">
        <div class="circle-logo">
            <div class="txt-top">BUDDY</div>
            <div class="txt-top">APPLICATION</div>
            <i class="fa-solid fa-users"></i>
            <div class="txt-bottom">NEVER MISS A</div>
            <div class="txt-bottom">CELEBRATION</div>
        </div>
        <div class="header-title">--BUDDY APPLICATION--</div>
    </header>

    <!-- Hero Section -->
    <main class="hero-banner">
        <div class="badge-title">NEVER MISS A CELEBRATION!</div>
        <div class="badge-subtitle">Discover Your Friends' Birthday Monthly with Us &gt;u&lt;</div>

        <!-- Auth Card with Tab Toggles -->
        <div class="auth-card">
            <div class="auth-tabs">
                <button type="button" class="tab-btn active" id="btn-login" onclick="openTab('login-tab')">Login</button>
                <button type="button" class="tab-btn" id="btn-register" onclick="openTab('register-tab')">Register</button>
            </div>

            <div class="auth-body">
                <!-- LOGIN FORM -->
                <div id="login-tab">
                    <?php if (!empty($login_error)): ?>
                        <div class="status-msg" style="color: #e03131;"><?= htmlspecialchars($login_error) ?></div>
                    <?php endif; ?>

                    <form method="post" action="main_page.php">
                        <input type="hidden" name="action" value="login">
                        
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Enter username" required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Enter password" required>
                        </div>

                        <button type="submit" class="btn-submit btn-green">Login</button>
                    </form>
                </div>

                <!-- REGISTER FORM -->
                <div id="register-tab" style="display: none;">
                    <?php if (!empty($register_msg)): ?>
                        <div class="status-msg"><?= $register_msg ?></div>
                    <?php endif; ?>

                    <form method="post" action="main_page.php">
                        <input type="hidden" name="action" value="register">

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Choose username" required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Choose password" required>
                        </div>

                        <div class="form-group">
                            <label>Admin Passkey <small style="color:#868e96; font-weight:normal;">(For admin verification only)</small></label>
                            <input type="password" name="admin_key" placeholder="Enter passkey if applicable">
                        </div>

                        <button type="submit" class="btn-submit btn-blue">Register & Start</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        &copy; 2024 Buddy Application. Disclaimer and copyright information.
    </footer>

    <script>
        function openTab(tabName) {
            document.getElementById('login-tab').style.display = (tabName === 'login-tab') ? 'block' : 'none';
            document.getElementById('register-tab').style.display = (tabName === 'register-tab') ? 'block' : 'none';

            document.getElementById('btn-login').classList.toggle('active', tabName === 'login-tab');
            document.getElementById('btn-register').classList.toggle('active', tabName === 'register-tab');
        }

        <?php if (!empty($register_msg)): ?>
            openTab('register-tab');
        <?php endif; ?>
    </script>
</body>
</html>