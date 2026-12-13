<?php
session_start();

// Handle confirm logout button click
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_logout'])) {
    session_unset();
    session_destroy();
    header("Location: main_page.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Buddy Application</title>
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
            justify-content: center;
            padding: 40px 15px;
            gap: 20px;
        }

        /* White Logout Card matching report */
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 360px;
            text-align: center;
        }

        .card p {
            font-size: 16px;
            font-weight: bold;
            color: #222222;
            margin-bottom: 20px;
        }

        /* Green Logout Button */
        .btn-green {
            background-color: #2b8a3e;
            color: #ffffff;
            border: none;
            padding: 9px 26px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-green:hover {
            background-color: #237032;
        }

        /* Blue Back Button */
        .btn-blue {
            display: inline-block;
            background-color: #1971c2;
            color: #ffffff;
            text-decoration: none;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            transition: background 0.2s;
        }

        .btn-blue:hover {
            background-color: #155b9e;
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
    <header>Logout</header>

    <!-- Navigation Menu Bar with Dropdown -->
    <div class="menu-bar">
        <div class="dropdown">
            <button class="dropbtn">Menu &#9662;</button>
            <div class="dropdown-content">
                <a href="user_dashboard.php">User Dashboard</a>
                <a href="search_buddy.php">Search Buddy</a>
                <a href="view_buddies_by_month.php">Buddies' Birthdays</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="card">
            <p>Are you sure you want to logout?</p>
            <form method="post" action="logout.php">
                <button type="submit" name="confirm_logout" class="btn-green">Logout</button>
            </form>
        </div>

        <!-- Back to Dashboard -->
        <a href="user_dashboard.php" class="btn-blue">Back to Add Buddy Page</a>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

</body>
</html>