<?php
include 'database_connection.php';
session_start();

// Enforce user authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle POST request to update buddy details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buddy_id = $_POST['buddy_id'];
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $phone_number = trim($_POST['phone_number']);
    $email = trim($_POST['email']);

    $sql = "UPDATE buddies 
            SET name='$name', gender='$gender', date_of_birth='$date_of_birth', phone_number='$phone_number', email='$email' 
            WHERE id='$buddy_id' AND user_id='$user_id'";
            
    $conn->query($sql);
    
    // Redirect back to user dashboard after updating
    header("Location: user_dashboard.php");
    exit();
}

// Retrieve parameters passed via GET from user_dashboard.php
$buddy_id = $_GET['id'] ?? '';
$name = $_GET['name'] ?? '';
$gender = $_GET['gender'] ?? 'male';
$date_of_birth = $_GET['date_of_birth'] ?? '';
$phone_number = $_GET['phone_number'] ?? '';
$email = $_GET['email'] ?? '';

// If buddy_id is missing, fallback to dashboard
if (empty($buddy_id)) {
    header("Location: user_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Buddy - Buddy Application</title>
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

        /* Menu Bar with Dropdown */
        .menu-bar {
            width: 100%;
            background-color: #085664;
            text-align: center;
            position: relative;
            padding: 7px 0;
            z-index: 100;
        }

        .dropdown {
            display: inline-block;
            position: relative;
        }

        .dropbtn {
            background: none;
            border: none;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            padding: 4px 18px;
            border-radius: 4px;
        }

        .dropbtn:hover, .dropdown:hover .dropbtn {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            background-color: #1f2937;
            min-width: 170px;
            border-radius: 4px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .dropdown-content a {
            color: #ffffff;
            padding: 10px 14px;
            text-decoration: none;
            display: block;
            font-size: 13px;
            text-align: center;
        }

        .dropdown-content a:hover {
            background-color: #374151;
            color: #aae3e2;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* Content Area */
        .content {
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 15px;
            gap: 20px;
        }

        /* White Update Card matching report */
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 24px 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
            text-align: center;
        }

        .card h2 {
            font-size: 18px;
            color: #222222;
            margin-bottom: 16px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 12px;
            text-align: left;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
            outline: none;
            background-color: #ffffff;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: #0b7285;
        }

        /* Green Submit Button */
        .btn-green {
            background-color: #2b8a3e;
            color: #ffffff;
            border: none;
            padding: 8px 24px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }

        .btn-green:hover {
            background-color: #237032;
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

    <!-- Header -->
    <header>Update Buddy</header>

    <!-- Navigation Menu Bar with Dropdown -->
    <div class="menu-bar">
        <div class="dropdown">
            <button class="dropbtn">Menu &#9662;</button>
            <div class="dropdown-content">
                <a href="user_dashboard.php">User Dashboard</a>
                <a href="search_buddy.php">Search Buddy</a>
                <a href="view_buddies_by_month.php">Buddies' Birthdays</a>
                <a href="logout.php">Log Out</a>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="content">
        <div class="card">
            <h2>Update Buddy Details</h2>
            <form method="post" action="update_buddy.php">
                <input type="hidden" name="buddy_id" value="<?= htmlspecialchars($buddy_id) ?>">

                <div class="form-group">
                    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <select name="gender" required>
                        <option value="male" <?= ($gender === 'male') ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= ($gender === 'female') ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <input type="date" name="date_of_birth" value="<?= htmlspecialchars($date_of_birth) ?>" required>
                </div>

                <div class="form-group">
                    <input type="text" name="phone_number" value="<?= htmlspecialchars($phone_number) ?>" placeholder="Phone Number" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Email" required>
                </div>

                <button type="submit" class="btn-green">Update Buddy</button>
            </form>
        </div>
    </div>

    <!-- Footer Banner -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

</body>
</html>