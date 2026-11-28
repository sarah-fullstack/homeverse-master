<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>User Dashboard</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .dashboard {
            width: 500px;
            margin: 80px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #212529;
            margin-bottom: 10px;
        }

        .email {
            text-align: center;
            color: #555;
            font-size: 16px;
            margin-bottom: 35px;
        }

        .dashboard-link {
            display: block;
            text-align: center;
            text-decoration: none;
            background-color: #ff6a3d;
            color: #fff;
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .dashboard-link:hover {
            background-color: #e85a2d;
        }

        .logout {
            background-color: #333;
        }

        .logout:hover {
            background-color: #222;
        }

    </style>

</head>

<body>

<div class="dashboard">

    <h1>
        Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
    </h1>

    <p class="email">
        Email: <?php echo htmlspecialchars($_SESSION["user_email"]); ?>
    </p>


  
    <a href="profile.php" class="dashboard-link">
        My Profile
    </a>


  
    <a href="index.php" class="dashboard-link">
        Home
    </a>


    
    <a href="logout.php" class="dashboard-link logout">
        Logout
    </a>

</div>

</body>

</html>