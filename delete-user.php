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
    die("Invalid user ID.");
}

$id = $_GET["id"];

/* Get user information first */
$stmt = $conn->prepare("
    SELECT id, email, role
    FROM users
    WHERE id = ?
");

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

if ($user["id"] == $_SESSION["user_id"]) {
    die("You cannot delete your own account.");
}

try {

    $conn->beginTransaction();

    if ($user["role"] === "agent") {

        $agentStmt = $conn->prepare("
            SELECT image
            FROM agents
            WHERE email = ?
        ");

        $agentStmt->execute([$user["email"]]);

        $agent = $agentStmt->fetch(PDO::FETCH_ASSOC);

        if ($agent) {

            $deleteAgent = $conn->prepare("
                DELETE FROM agents
                WHERE email = ?
            ");

            $deleteAgent->execute([$user["email"]]);

            if (!empty($agent["image"])) {

                $imagePath = __DIR__ . "/uploads/agents/" . $agent["image"];

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }
    }

    $deleteUser = $conn->prepare("
        DELETE FROM users
        WHERE id = ?
    ");

    $deleteUser->execute([$id]);

    $conn->commit();

    header("Location: users.php");
    exit;

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    die("Error: " . $e->getMessage());
}