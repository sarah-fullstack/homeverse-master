<?php
session_start();
require_once "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql_agent = "SELECT * FROM agents WHERE email = ?";
    $stmt_agent = $conn->prepare($sql_agent);
    $stmt_agent->execute([$email]);
    $agent = $stmt_agent->fetch(PDO::FETCH_ASSOC);

    if ($agent && password_verify($password, $agent["password"])) {
        
        $_SESSION["agents_id"] = $agent["id"];
        $_SESSION["agents_name"] = $agent["name"];
        $_SESSION["agents_email"] = $agent["email"];
        $_SESSION["agents_role"] = "agent"; 

        setcookie(
            "save_agent",
            $agent['id'],
            time() + (30 * 24 * 60 * 60), 
            "/"
        );

        header("Location:index.php");
        exit;
    }

    $sql_user = "SELECT * FROM users WHERE email = ?";
    $stmt_user = $conn->prepare($sql_user);
    $stmt_user->execute([$email]);
    $user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];
        $_SESSION["user_role"] = $user["role"];
        
        setcookie(
            "save_user",
            $user['id'],
            time() + (30 * 24 * 60 * 60), 
            "/"
        );

        if ($user["role"] == "admin") {
            header("Location: admin-dashboard.php");
            exit;
        } else {
            header("Location:index.php");
            exit;
        }

    } else {
        echo "<script>alert('Invalid email or password.'); window.history.back();</script>";
        exit;
    }
}
?>