<?php
include 'database_connection.php';
session_start();

// Enforce user authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$keyword = "";
$search_performed = false;
$results = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['keyword'])) {
    $keyword = trim($_POST['keyword']);
    $search_performed = true;
    
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM buddies WHERE user_id = '$user_id' AND (name LIKE '%$keyword%' OR email LIKE '%$keyword%')";
    $results = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Buddy - Buddy Application</title>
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

        /* Search White Card */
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
            margin-bottom: 14px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #555;
            margin-bottom: 4px;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 13px;
            outline: none;
        }

        input[type="text"]:focus {
            border-color: #0b7285;
        }

        /* Green Submit Button */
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

        /* Results / Message Section */
        .result-box {
            margin-top: 16px;
            font-size: 13px;
            color: #333333;
            text-align: left;
            border-top: 1px solid #e9ecef;
            padding-top: 12px;
        }

        .result-item {
            padding: 6px 0;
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
    <header>Search Buddy</header>

    <!-- Navigation Menu Bar with Dropdown -->
    <div class="menu-bar">
        <div class="dropdown">
            <button class="dropbtn">Menu &#9662;</button>
            <div class="dropdown-content">
                <a href="user_dashboard.php">User Dashboard</a>
                <a href="view_buddies_by_month.php">Buddies' Birthdays</a>
                <a href="logout.php">Log Out</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="card">
            <h2>Search Buddies</h2>
            <form method="post" action="search_buddy.php">
                <div class="form-group">
                    <label>Keyword</label>
                    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" required>
                </div>
                <button type="submit" class="btn-green">Search</button>
            </form>

            <?php if ($search_performed): ?>
                <div class="result-box">
                    <?php if ($results && $results->num_rows > 0): ?>
                        <div style="font-weight: bold; margin-bottom: 8px; color: #0b7285;">Search Results:</div>
                        <?php while ($row = $results->fetch_assoc()): ?>
                            <div class="result-item">
                                <strong><?= htmlspecialchars($row['name']) ?></strong><br>
                                <span style="font-size: 12px; color: #666;"><?= htmlspecialchars($row['email']) ?></span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-result">No buddies found matching your search.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Back Link matching report -->
        <a href="user_dashboard.php" class="btn-blue">Back to Add Buddy Page</a>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

</body>
</html>