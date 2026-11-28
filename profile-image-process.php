<?php

session_start();

require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];




if (!isset($_FILES["profile_image"]) || $_FILES["profile_image"]["error"] !== UPLOAD_ERR_OK) {
    header("Location: profile.php");
    exit;
}


$imageName = $_FILES["profile_image"]["name"];
$imageTmp = $_FILES["profile_image"]["tmp_name"];




$imageExtension = strtolower(
    pathinfo($imageName, PATHINFO_EXTENSION)
);




$allowedExtensions = [
    "jpg",
    "jpeg",
    "png",
    "gif",
    "webp"
];


if (!in_array($imageExtension, $allowedExtensions)) {
    die("Invalid image type.");
}




$newImageName = uniqid("profile_", true) . "." . $imageExtension;




$uploadFolder = __DIR__ . "./assets/images/";




if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0777, true);
}


$imagePath = $uploadFolder . $newImageName;




if (!move_uploaded_file($imageTmp, $imagePath)) {
    die("Failed to upload image.");
}




$stmt = $conn->prepare("
    SELECT image
    FROM users
    WHERE id = ?
");

$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);




$update = $conn->prepare("
    UPDATE users
    SET image = ?
    WHERE id = ?
");

$update->execute([
    $newImageName,
    $user_id
]);




if (!empty($user["image"])) {

    $oldImagePath = $uploadFolder . $user["image"];

    if (file_exists($oldImagePath)) {
        unlink($oldImagePath);
    }
}




header("Location: profile.php");
exit;