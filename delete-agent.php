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
    die("Invalid agent ID.");
}

$id = $_GET["id"];

$stmt = $conn->prepare("
    SELECT id, email, image
    FROM agents
    WHERE id = ?
");

$stmt->execute([$id]);

$agent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$agent) {
    die("Agent not found.");
}

try {

    $conn->beginTransaction();

    if (!empty($agent["image"])) {

        $imagePath = __DIR__ . "/assets/images/" . $agent["image"];

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    $deleteAgent = $conn->prepare("
        DELETE FROM agents
        WHERE id = ?
    ");

    $deleteAgent->execute([$id]);

    $conn->commit();

    header("Location:Agent.php");
    exit;

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    die("Error: " . $e->getMessage());
}
