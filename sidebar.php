<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["user_role"] != "admin") {
    die("Access denied.");
}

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
            width: 200px;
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

<!-- Main Content Area -->
<div class="main-content">
       

    <div class="content-body">
       


        
    </div>
</div>


</body>

</html>
