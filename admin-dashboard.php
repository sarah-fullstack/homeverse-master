<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["user_role"] != "admin") {
    die("Access denied.");
}

$stmt = $conn->query("
    (SELECT 'users' AS table_name, COUNT(id) AS total FROM users)
    UNION ALL
    (SELECT 'agents', COUNT(id) FROM agents)
    UNION ALL
    (SELECT 'properties', COUNT(id) FROM properties)
    UNION ALL
    (SELECT 'checks', COUNT(id) FROM checks)
");
$counts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$totalUsers = $counts['users'] ?? 0;
$totalAgents = $counts['agents'] ?? 0;
$totalProperties = $counts['properties'] ?? 0;
$totalChecks = $counts['checks'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background-color: #1a2238;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-header {
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
            background-color: #121826;
            color: #fff;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-menu li a {
            display: block;
            padding: 15px 20px;
            color: #adb5bd;
            text-decoration: none;
            font-size: 15px;
            transition: 0.2s;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background-color: #ff6a3d;
            color: #fff;
        }

        .sidebar-footer {
            padding: 15px 20px;
            border-top: 1px solid #2d3748;
        }

        .sidebar-footer a {
            color: #ff6a3d;
            text-decoration: none;
            font-weight: bold;
        }

        /* Main Content Styling */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .topbar {
            background-color: #fff;
            padding: 20px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h1 {
            margin: 0;
            font-size: 22px;
            color: #212529;
        }

        .user-info {
            color: #555;
            font-size: 15px;
        }

        .content-body {
            padding: 30px;
        }

        /* Stats Grid Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #ff6a3d;
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
font-size: 16px;
            color: #6c757d;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #1a2238;
            margin: 0;
        }

        .welcome-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .welcome-card h2 {
            margin-top: 0;
            color: #333;
        }

        .welcome-card p {
            color: #666;
            font-size: 16px;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <div>
        <div class="sidebar-header">
            Admin Panel
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin-dashboard.php" class="active">Dashboard</a></li>
            <li><a href="users.php">Manage Users</a></li>
            <li><a href="Agent.php">Manage Agent</a></li>
            <li><a href="property.php">Manage Property</a></li>
            <li><a href="checks.php">Manage Checks</a></li>
            <li><a href="index.php">Website</a></li>
        </ul>
    </div>
    <div class="sidebar-footer">
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h1>Dashboard Overview</h1>
        <div class="user-info">
            Welcome, <strong><?php echo htmlspecialchars($_SESSION["user_name"]); ?></strong>
        </div>
    </div>

    <div class="content-body">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Users</h3>
                <p class="number"><?php echo $totalUsers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Agents</h3>
                <p class="number"><?php echo $totalAgents; ?></p>
            </div>
            <div class="stat-card">
                <h3>Properties</h3>
                <p class="number"><?php echo $totalProperties; ?></p>
            </div>
            <div class="stat-card">
                <h3>Checks</h3>
                <p class="number"><?php echo $totalChecks; ?></p>
            </div>
        </div>

        <div class="welcome-card">
            <h2>Welcome Back!</h2>
            <p>You are logged in as Administrator. Use the sidebar menu to navigate through the system management options.</p>
        </div>
    </div>
</div>

</body>

</html>
