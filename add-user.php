<?php

session_start();

require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["user_role"] !== "admin") {
    die("Access denied.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add User</title>
</head>

<body>

<div style="margin: 60px 377px;">

    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="font-size: 32px; color: #212529; font-weight: 700;">
            Add User
        </h2>
    </div>

    <form action="add-user-process.php" method="POST">

        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                name
            </label>

            <input
                type="text"
                name="name"
                placeholder="أدخل الاسم..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                email
            </label>

            <input
                type="email"
                name="email"
                placeholder="أدخل البريد الإلكتروني..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                password
            </label>

            <input
                type="password"
                name="password"
                placeholder="أدخل كلمة المرور..."
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                role
            </label>

            <select
                name="role"
                required
                style="width: 96%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
                <option value="user">User</option>
                <option value="agent">Agent</option>
                <option value="admin">Admin</option>
            </select>
        </div>


        <button
            type="submit"
            style="width: 30%; margin: 10px 180px; background-color: #ff6a3d; color: #fff; border: none; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer;"
        >
            Add User
        </button>

    </form>


    <a
        href="users.php"
        style="display: block; width: 30%; margin: 20px auto; text-align: center; color: #333; text-decoration: none; font-weight: 600;"
    >
        ← Back to Users
    </a>

</div>

</body>
</html>