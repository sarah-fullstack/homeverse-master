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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

if ($name === "" || $email === "" || $password === "" || $role === "") {
    die("Please fill in all fields.");
}

$allowedRoles = ["user", "agent", "admin"];

if (!in_array($role, $allowedRoles)) {
    die("Invalid role.");
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);

if ($check->fetch()) {
    die("This email is already registered.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "
    INSERT INTO users (name, email, password, role, created_at)
    VALUES (?, ?, ?, ?, NOW())
";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $name,
    $email,
    $hashedPassword,
    $role
]);

header("Location: users.php");
exit;