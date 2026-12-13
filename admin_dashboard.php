<?php
include 'database_connection.php';
session_start();

// Enforce admin-only access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. Fetch all users and their associated buddies
$users_sql = "SELECT id, username FROM users ORDER BY id ASC";
$users_result = $conn->query($users_sql);

$users_list = [];
if ($users_result && $users_result->num_rows > 0) {
    while ($user = $users_result->fetch_assoc()) {
        $u_id = $user['id'];
        $buddies_sql = "SELECT name FROM buddies WHERE user_id = '$u_id'";
        $buddies_result = $conn->query($buddies_sql);

        $buddies = [];
        if ($buddies_result && $buddies_result->num_rows > 0) {
            while ($b = $buddies_result->fetch_assoc()) {
                $buddies[] = $b['name'];
            }
        }
        $user['buddies'] = $buddies;
        $users_list[] = $user;
    }
}

// 2. Graphical Data: User vs Count of Buddies
$chart_sql = "SELECT users.username, COUNT(buddies.id) AS buddy_count 
              FROM users 
              LEFT JOIN buddies ON users.id = buddies.user_id 
              GROUP BY users.id, users.username 
              ORDER BY users.id ASC";
$chart_result = $conn->query($chart_sql);

$chart_data = [];
if ($chart_result && $chart_result->num_rows > 0) {
    while ($row = $chart_result->fetch_assoc()) {
        $chart_data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Buddy Application</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #fce4ec; /* Soft pink background matching report */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Top Purple Header */
        header {
            width: 100%;
            background-color: #5c54a4;
            color: #ffffff;
            text-align: center;
            padding: 22px 0;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        /* Dark Menu Bar with Dropdown */
        .menu-bar {
            width: 100%;
            background-color: #3b3370;
            text-align: center;
            position: relative;
            padding: 6px 0;
            border-bottom: 1px solid rgba(0,0,0,0.2);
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
            padding: 6px 20px;
            border-radius: 4px;
            transition: background 0.2s;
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
            background-color: #241d47;
            min-width: 140px;
            border-radius: 4px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.35);
            overflow: hidden;
        }

        .dropdown-content a {
            color: #ffffff;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
            font-size: 13px;
            text-align: center;
            font-weight: bold;
        }

        .dropdown-content a:hover {
            background-color: #5c54a4;
            color: #ffd8d0;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* Main Center Card */
        .main-container {
            width: 92%;
            max-width: 900px;
            background-color: #ffffff;
            margin: 25px 0 40px;
            padding: 30px;
            border-radius: 6px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .main-container h2 {
            font-size: 22px;
            color: #111111;
            margin-bottom: 20px;
        }

        /* User Accordion Rows */
        .user-row {
            border-bottom: 1px solid #e9ecef;
            padding: 10px 0;
        }

        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            user-select: none;
            font-weight: bold;
            font-size: 14px;
            color: #212529;
            padding: 4px 0;
        }

        .user-header:hover {
            color: #5c54a4;
        }

        .buddy-list-container {
            padding-left: 25px;
            margin-top: 8px;
            display: none; /* hidden by default, toggled via JS */
        }

        .buddy-list-container.open {
            display: block;
        }

        .buddy-title {
            font-size: 13px;
            font-weight: bold;
            color: #495057;
            margin-bottom: 4px;
        }

        .buddy-items {
            list-style-type: disc;
            padding-left: 20px;
            font-size: 13px;
            color: #333333;
        }

        .buddy-items li {
            margin-bottom: 3px;
        }

        .empty-buddies {
            font-size: 12px;
            color: #868e96;
            font-style: italic;
        }

        /* Chart Section */
        .chart-wrapper {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 2px solid #f1f3f5;
        }

        .chart-container {
            position: relative;
            height: 380px;
            width: 100%;
        }

        /* Footer */
        footer {
            margin-top: auto;
            width: 100%;
            text-align: center;
            font-size: 11px;
            color: #6c757d;
            padding: 14px 0;
            background-color: transparent;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>Admin Dashboard</header>

    <!-- Navigation Menu -->
    <div class="menu-bar">
        <div class="dropdown">
            <button class="dropbtn">Menu &#9662;</button>
            <div class="dropdown-content">
                <a href="main_page.php">Main Page</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="main-container">
        <h2>All Users</h2>

        <!-- Expandable User List -->
        <div class="users-accordion">
            <?php if (!empty($users_list)): ?>
                <?php foreach ($users_list as $index => $user): ?>
                    <div class="user-row">
                        <div class="user-header" onclick="toggleBuddies(<?= $index ?>)">
                            <span>Username: <?= htmlspecialchars($user['username']) ?></span>
                            <i class="fa-solid fa-caret-down" id="caret-<?= $index ?>"></i>
                        </div>
                        <div class="buddy-list-container <?= ($index === 0) ? 'open' : '' ?>" id="buddies-<?= $index ?>">
                            <div class="buddy-title">Buddy Name:</div>
                            <?php if (!empty($user['buddies'])): ?>
                                <ul class="buddy-items">
                                    <?php foreach ($user['buddies'] as $buddy_name): ?>
                                        <li><?= htmlspecialchars($buddy_name) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <div class="empty-buddies">No buddies registered under this user.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #868e96; font-size: 13px;">No users found in database.</p>
            <?php endif; ?>
        </div>

        <!-- Chart.js Graphical Bar Chart Report -->
        <div class="chart-wrapper">
            <div class="chart-container">
                <canvas id="buddyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Buddy Application. All rights reserved. Disclaimer and copyright information.
    </footer>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Toggle user buddy accordion
        function toggleBuddies(index) {
            const container = document.getElementById('buddies-' + index);
            const caret = document.getElementById('caret-' + index);
            
            if (container.classList.contains('open')) {
                container.classList.remove('open');
                caret.classList.replace('fa-caret-up', 'fa-caret-down');
            } else {
                container.classList.add('open');
                caret.classList.replace('fa-caret-down', 'fa-caret-up');
            }
        }

        // Initialize Bar Chart matching the report styling
        const chartData = <?php echo json_encode($chart_data); ?>;
        const labels = chartData.map(row => row.username);
        const counts = chartData.map(row => row.buddy_count);

        const ctx = document.getElementById('buddyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Buddies',
                    data: counts,
                    backgroundColor: 'rgba(182, 228, 226, 0.75)', /* Light pastel teal matching report */
                    borderColor: 'rgba(125, 195, 192, 1)',
                    borderWidth: 1.5,
                    barPercentage: 0.55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 20,
                            font: { size: 12 }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#6c757d'
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6c757d'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>