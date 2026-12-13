<?php
include 'database_connection.php';
session_start();

// Validate user session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle create action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'create') {
        $name = trim($_POST['name']);
        $gender = $_POST['gender'];
        $date_of_birth = $_POST['date_of_birth'];
        $phone_number = trim($_POST['phone_number']);
        $email = trim($_POST['email']);
        
        $sql = "INSERT INTO buddies (user_id, name, gender, date_of_birth, phone_number, email) 
                VALUES ('$user_id', '$name', '$gender', '$date_of_birth', '$phone_number', '$email')";
        $conn->query($sql);

        // Refresh to avoid duplicate submission on page refresh
        header("Location: user_dashboard.php");
        exit();
    }
}

// Display existing buddies
$sql = "SELECT * FROM buddies WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Buddy Application</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #aae3e2; /* Mint cyan background from report */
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
            padding: 30px 15px;
            gap: 25px;
        }

        /* White Cards */
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 24px 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 520px;
            text-align: center;
        }

        .card h2 {
            font-size: 19px;
            color: #222222;
            margin-bottom: 18px;
            font-weight: bold;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 5px;
        }

        th {
            background-color: #f1f3f5;
            padding: 9px 8px;
            color: #495057;
            font-weight: bold;
        }

        td {
            padding: 9px 8px;
            border-bottom: 1px solid #e9ecef;
            color: #333333;
        }

        td a {
            color: #1971c2;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin: 0 2px;
        }

        td a:hover {
            text-decoration: underline;
        }

        /* Form Inputs */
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
    <header>User Dashboard</header>

    <!-- Navigation Menu Dropdown -->
    <div class="menu-bar">
        <div class="dropdown">
            <button class="dropbtn">Menu &#9662;</button>
            <div class="dropdown-content">
                <a href="search_buddy.php">Search Buddy</a>
                <a href="view_buddies_by_month.php">Buddies' Birthdays</a>
                <a href="logout.php">Log Out</a>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="content">

        <!-- Your Buddies Card -->
        <div class="card">
            <h2>Your Buddies</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date of Birth</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['date_of_birth'] ?? '-') ?></td>
                                <td>
                                    <a href="update_buddy.php?id=<?= $row['id'] ?>&name=<?= urlencode($row['name']) ?>&gender=<?= urlencode($row['gender']) ?>&date_of_birth=<?= $row['date_of_birth'] ?>&phone_number=<?= urlencode($row['phone_number']) ?>&email=<?= urlencode($row['email']) ?>">Update</a>
                                    |
                                    <a href="delete_buddy.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this buddy?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="color: #868e96; padding: 16px;">No buddies added yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Add New Buddy Card -->
        <div class="card">
            <h2>Add New Buddy</h2>
            <form method="post" action="user_dashboard.php">
                <input type="hidden" name="action" value="create">

                <div class="form-group">
                    <input type="text" name="name" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <select name="gender" required>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <input type="date" name="date_of_birth" required>
                </div>

                <div class="form-group">
                    <input type="text" name="phone_number" placeholder="Phone Number" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <button type="submit" class="btn-green">Add Buddy</button>
            </form>
        </div>

    </div>

    <!-- Footer Banner -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

</body>
</html>