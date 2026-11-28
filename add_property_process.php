<?php
session_start();
include_once('db.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $agents_id =$_POST['agents_id'] ;

    $title       = trim($_POST['title'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $type        = trim($_POST['type'] ?? 'rent');
    $location    = trim($_POST['location'] ?? '');
    $rooms       = trim($_POST['rooms'] ?? 0);
    $bathrooms   = trim($_POST['bathrooms'] ?? 0);
    $area        = trim($_POST['area'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $amenities   = trim($_POST['amenitie'] ?? '');

    if (empty($title) || empty($price)  ||empty($location) || empty($agents_id)) {
        echo "<script>alert('Please fill in all required fields and ensure you are logged in!'); window.history.back();</script>";
        exit();
    }

    $upload_dir = './assets/images/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Main image is required!'); window.history.back();</script>";
        exit();
    }

    $image_name = $_FILES['image']['name'];
    $image_tmp  = $_FILES['image']['tmp_name'];
    $image_ext  = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($image_ext, $allowed_extensions)) {
        echo "<script>alert('Invalid image format. Allowed: jpg, jpeg, png, webp'); window.history.back();</script>";
        exit();
    }

    $new_image_name = uniqid('prop_', true) . '.' . $image_ext;
    $image_path = $upload_dir . $new_image_name;

    if (!move_uploaded_file($image_tmp, $image_path)) {
        echo "<script>alert('Failed to upload main image.'); window.history.back();</script>";
        exit();
    }

    $has_additional = false;
    $new_add_name = '';
    if (isset($_FILES['additional_image']) && $_FILES['additional_image']['error'] === UPLOAD_ERR_OK) {
        $add_name = $_FILES['additional_image']['name'];
        $add_tmp  = $_FILES['additional_image']['tmp_name'];
        $add_ext  = strtolower(pathinfo($add_name, PATHINFO_EXTENSION));

        if (in_array($add_ext, $allowed_extensions)) {
            $new_add_name = uniqid('add_', true) . '.' . $add_ext;
            $additional_image_path = $upload_dir . $new_add_name;
            if (move_uploaded_file($add_tmp, $additional_image_path)) {
                $has_additional = true;
            }
        }
    }

    try {
        $stmt = $conn->prepare("
            INSERT INTO properties 
            (title, price, location, rooms, bathrooms, area, type, image, description, agents_id, amenities) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $title,
            $price,
            $location,
            $rooms,
            $bathrooms,
            $area,
            $type,
            $new_image_name,
            $description,
            $agents_id,
            $amenities
        ]);

        $property_id = $conn->lastInsertId();

        if ($has_additional) {
            $stmt_img = $conn->prepare("INSERT INTO images_property (id_property, image) VALUES (?, ?)");
            $stmt_img->execute([$property_id, $new_add_name]);
        }

        echo "<script>alert('Property added successfully!'); window.location.href='index.php';</script>";
        exit();

    } catch (PDOException $e) {
        echo "<script>alert('Database Error: " . addslashes($e->getMessage()) . "');
         window.history.back();</script>";
        exit();
    }

} else {
    header("Location: add__form_property.php");
    exit();
}
?>