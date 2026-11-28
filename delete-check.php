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

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid payment ID.");
}

$id = $_GET["id"];

try {
    $stmt = $conn->prepare("DELETE FROM checks WHERE id = ?");
    $stmt->execute([$id]);

    header("Location:checks.php");
    exit;

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
