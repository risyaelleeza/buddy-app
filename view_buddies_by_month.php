<?php
include 'database_connection.php';
session_start();

// Enforce user authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');

$sql = "SELECT * FROM buddies WHERE user_id = '$user_id' AND MONTH(date_of_birth) = '$month'";
$result = $conn->query($sql);
$monthName = date('F', mktime(0, 0, 0, $month, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buddies' Birthdays - Buddy Application</title>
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

        /* White Card */
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 24px 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .card h2 {
            font-size: 18px;
            color: #222222;
            margin-bottom: 16px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 14px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #555;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
            outline: none;
            background-color: #ffffff;
        }

        select:focus {
            border-color: #0b7285;
        }

        /* Green Button */
        .btn-green {
            background-color: #2b8a3e;
            color: #ffffff;
            border: none;
            padding: 8px 26px;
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

        /* Results Box */
        .result-box {
            margin-top: 18px;
            font-size: 13px;
            color: #333333;
            text-align: left;
            border-top: 1px solid #e9ecef;
            padding-top: 12px;
        }

        .result-item {
            padding: 8px 0;
            border-bottom: 1px solid #f1f3f5;
        }

        .no-result {
            text-align: center;
            color: #666666;
            font-size: 12px;
            margin-top: 12px;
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
    <header>Buddies' Birthdays</header>

    <!-- Navigation Menu Bar with Dropdown -->
    <div class="menu-bar">
        <div class="dropdown">
            <button class="dropbtn">Menu &#9662;</button>
            <div class="dropdown-content">
                <a href="user_dashboard.php">User Dashboard</a>
                <a href="search_buddy.php">Search Buddy</a>
                <a href="logout.php">Log Out</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="card">
            <h2>View Buddies by Birth Month</h2>
            
            <form method="get">
                <div class="form-group">
                    <label for="month">Select Month:</label>
                    <select name="month" id="month">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <?php $name = date('F', mktime(0, 0, 0, $m, 1)); ?>
                            <option value="<?= $m ?>" <?= ($month === $m) ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" class="btn-green">View</button>
            </form>

            <div class="result-box">
                <div style="font-weight: bold; margin-bottom: 8px; color: #0b7285;">
                    Birthdays in <?= htmlspecialchars($monthName) ?>:
                </div>
                
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="result-item">
                            <strong><?= htmlspecialchars($row['name']) ?></strong> 
                            <span style="font-size: 12px; color: #555;">(DOB: <?= htmlspecialchars($row['date_of_birth']) ?>)</span><br>
                            <span style="font-size: 12px; color: #777;"><?= htmlspecialchars($row['email']) ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-result">No buddies have birthdays in this month.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Back Button -->
        <a href="user_dashboard.php" class="btn-blue">Back to Add Buddy Page</a>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

</body>
</html>