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
    SELECT id, title, price, location, rooms, bathrooms, area, type, description, amenities
    FROM properties
    WHERE id = ?
");

$stmt->execute([$id]);

$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("Property not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Edit Property</title>
</head>

<body>

<div style="margin: 60px 377px;">

    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="font-size: 32px; color: #212529; font-weight: 700;">
            Edit Property
        </h2>
    </div>

    <form action="edit-property-process.php" method="POST">

        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars($property["id"]); ?>">


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Title
            </label>
            <input
                type="text"
                name="title"
                value="<?php echo htmlspecialchars($property["title"]); ?>"
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Price
            </label>
            <input
                type="text"
                name="price"
                value="<?php echo htmlspecialchars($property["price"]); ?>"
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Location
            </label>
            <input
                type="text"
                name="location"
                value="<?php echo htmlspecialchars($property["location"]); ?>"
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Rooms
            </label>
            <input
                type="number"
                name="rooms"
                value="<?php echo htmlspecialchars($property["rooms"]); ?>"
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Bathrooms
            </label>
            <input
                type="number"
                name="bathrooms"
                value="<?php echo htmlspecialchars($property["bathrooms"]); ?>"
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Area (sqft)
            </label>
            <input type="text"
                name="area"
                value="<?php echo htmlspecialchars($property["area"]); ?>"
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Type
            </label>
            <select
                name="type"
                required
                style="width: 96%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
                <option value="rent" <?php echo ($property["type"] === "rent") ? "selected" : ""; ?>>Rent</option>
                <option value="sale" <?php echo ($property["type"] === "sale") ? "selected" : ""; ?>>Sale</option>
            </select>
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Description
            </label>
            <textarea
                name="description"
                rows="4"
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            ><?php echo htmlspecialchars($property["description"]); ?></textarea>
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Amenities
            </label>
            <input
                type="text"
                name="amenities"
                value="<?php echo htmlspecialchars($property["amenities"]); ?>"
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <button
            type="submit"
            style="width: 30%; margin: 10px 180px; background-color: #ff6a3d; color: #fff; border: none; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer;"
        >
            Update Property
        </button>

    </form>


    <a
        href="manage-properties.php"
        style="display: block; width: 30%; margin: 20px auto; text-align: center; color: #333; text-decoration: none; font-weight: 600;"
    >
        ← Back to Properties
    </a>

</div>

</body>
</html>

