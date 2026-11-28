<?php

include 'sidebar.php'; 

require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["user_role"] !== "admin") {
    die("Access denied.");
}

$sql = "SELECT id, title, price, location, type, image
        FROM properties
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Manage Properties</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .container {
            width: 90%;
            margin: 50px auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #212529;
            margin: 0;
        }

        .add-user {
            background-color: #ff6a3d;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
        }

        .add-user:hover {
            background-color: #e85a2d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        th {
            background-color: #212529;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #fafafa;
        }

        .edit {
            background-color: #ff6a3d;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            margin-right: 5px;
        }

        .delete {
            background-color: #333;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .edit:hover {
            background-color: #e85a2d;
        }

        .delete:hover {
            background-color: #222;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="top">

        <h1>Manage Properties</h1>

        <a href="add__form_property.php" class="add-user">
            + Add Property
        </a>

    </div>

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <th>Location</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php if (count($properties) > 0): ?>

            <?php foreach ($properties as $property): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($property["id"]); ?>
                    </td>

                    <td>
                        <?php if (!empty($property["image"])): ?>
                            <img src="./assets/images/<?php echo htmlspecialchars($property["image"]); ?>" width="40" height="40" style="object-fit: cover; border-radius: 50%;" alt="Property">
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>

                    <td>
<?php echo htmlspecialchars($property["title"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($property["price"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($property["location"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($property["type"]); ?>
                    </td>

                    <td>

                        <a
                            href="edit-property.php?id=<?php echo $property["id"]; ?>"
                            class="edit"
                        >
                            Edit
                        </a>

                        <a
                            href="delete-property.php?id=<?php echo $property["id"]; ?>"
                            class="delete"
                            onclick="return confirm('Are you sure you want to delete this property?');"
                        >
                            Delete
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="7" style="text-align: center;">
                    No properties found.
                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <a href="admin-dashboard.php" class="back">
        ← Back to Admin Dashboard
    </a>

</div>

</body>

</html>
