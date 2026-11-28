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
    die("Invalid property ID.");
}

$id = $_GET["id"];

$stmt = $conn->prepare("
    SELECT id, image
    FROM properties
    WHERE id = ?
");

$stmt->execute([$id]);

$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("Property not found.");
}

try {

    $conn->beginTransaction();

    if (!empty($property["image"])) {

        $imagePath = __DIR__ . "/assets/images/" . $property["image"];

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    $deleteProperty = $conn->prepare("
        DELETE FROM properties
        WHERE id = ?
    ");

    $deleteProperty->execute([$id]);

    $conn->commit();

    header("Location:property.php");
    exit;

} catch (PDOException $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    die("Error: " . $e->getMessage());
}
