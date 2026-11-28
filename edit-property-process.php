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

$id          = $_POST["id"] ?? "";
$title       = trim($_POST["title"] ?? "");
$price       = trim($_POST["price"] ?? "");
$location    = trim($_POST["location"] ?? "");
$rooms       = trim($_POST["rooms"] ?? 0);
$bathrooms   = trim($_POST["bathrooms"] ?? 0);
$area        = trim($_POST["area"] ?? 0);
$type        = trim($_POST["type"] ?? "rent");
$description = trim($_POST["description"] ?? "");
$amenities   = trim($_POST["amenities"] ?? "");

if ($id === "" || $title === "" || $price === "" || $location === "") {
    die("Please fill in all required fields.");
}

$allowedTypes = ["rent", "sale"];

if (!in_array($type, $allowedTypes)) {
    die("Invalid property type.");
}

$sql = "
    UPDATE properties
    SET title = ?, price = ?, location = ?, rooms = ?, bathrooms = ?, area = ?, type = ?, description = ?, amenities = ?
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $title,
    $price,
    $location,
    $rooms,
    $bathrooms,
    $area,
    $type,
    $description,
    $amenities,
    $id
]);

header("Location:property.php");
exit;
