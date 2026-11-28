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
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";

if ($id === "" || $name === "" || $email === "" || $phone === "") {
    die("Please fill in all required fields.");
}

$check = $conn->prepare("
    SELECT id
    FROM agents
    WHERE email = ? AND id != ?
");

$check->execute([$email, $id]);

if ($check->fetch()) {
    die("This email is already registered by another agent.");
}

if ($password !== "") {

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "
        UPDATE agents
        SET name = ?, email = ?, phone = ?, password = ?
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $phone,
        $hashedPassword,
        $id
    ]);

} else {


    $sql = "
        UPDATE agents
        SET name = ?, email = ?, phone = ?
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $phone,
        $id
    ]);
}

header("Location: Agent.php");
exit;
