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

$id = $_POST["id"] ?? "";
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

if ($id === "" || $name === "" || $email === "" || $role === "") {
    die("Please fill in all required fields.");
}

$allowedRoles = ["user", "agent", "admin"];

if (!in_array($role, $allowedRoles)) {
    die("Invalid role.");
}

$check = $conn->prepare("
    SELECT id
    FROM users
    WHERE email = ? AND id != ?
");

$check->execute([$email, $id]);

if ($check->fetch()) {
    die("This email is already registered by another user.");
}


if ($password !== "") {

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "
        UPDATE users
        SET name = ?, email = ?, password = ?, role = ?
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $hashedPassword,
        $role,
        $id
    ]);

} else {


    $sql = "
        UPDATE users
        SET name = ?, email = ?, role = ?
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $role,
        $id
    ]);
}

header("Location: users.php");
exit;