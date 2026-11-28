<?php
 include("header.php");

require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT id, name, email, role, image
    FROM users
    WHERE id = ?
");

$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>My Profile</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
}

.profile-container {
    width: 500px;
    margin: 50px auto;
    background-color: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #212529;
    margin-bottom: 30px;
}

.profile-image-container {
    display: flex;
    
    text-align: center;
    margin-bottom: 30px;
    padding: 40px;
    border-radius: 10px;
    text-align: center; /* توسيط كل العناصر النصية والعناصر الفرعية داخل الحاوية */
}

    


.profile-image {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #ff6a3d;
}

.default-image {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background-color: #eee;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 55px;
    color: #777;
    border: 3px solid #ff6a3d;
}

.field {
    margin-bottom: 25px;
}

.field label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.field-value {
    width: 90%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 15px;
}

.buttons {
    text-align: center;
    margin-top: 30px;
}

.button {
    display: inline-block;
    text-decoration: none;
    background-color: #ff6a3d;
    color: #fff;
    padding: 13px 20px;
    margin: 5px;
    border-radius: 6px;
    font-weight: 600;
}

.logout {
    background-color: #333;
}

</style>

</head>

<body>

<div class="profile-container">
<h2>My Profile</h2>


<!-- Profile Image -->


<div class="profile-image-container" style="display: flex; justify-content: center;">

    <?php if (!empty($user["image"])): ?>

        <img
            src="./assets/images/<?php echo htmlspecialchars($user["image"]); ?>"
            class="profile-image"
            alt="Profile Image"
        >

    <?php else: ?>

        <div class="default-image">
            👤
        </div>

    <?php endif; ?>

</div>


<!-- Upload Image -->

<form
    action="profile-image-process.php"
    method="POST"
    enctype="multipart/form-data"
    style="display: flex; flex-direction: column; align-items: center; margin-bottom: 30px;"
>

    <input
        type="file"
        name="profile_image"
        accept="image/*"
        style="margin-bottom: 15px;"
    >

    <button
        type="submit"
        style="background-color: #ff6a3d; color: #fff; 
        border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: 600;"
    >
        Upload Profile Picture
    </button>

</form>


<!-- Name -->

<div class="field">

    <label>Name</label>

    <div class="field-value">
        <?php echo htmlspecialchars($user["name"]); ?>
    </div>

</div>


<!-- Email -->

<div class="field">

    <label>Email</label>

    <div class="field-value">
        <?php echo htmlspecialchars($user["email"]); ?>
    </div>

</div>


<!-- Account Type -->

<div class="field">

    <label>Account Type</label>

    <div class="field-value">
        <?php echo htmlspecialchars($user["role"]); ?>
    </div>

</div>

</div>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>