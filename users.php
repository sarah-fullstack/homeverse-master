<?php
require_once "db.php";
include 'sidebar.php'; 
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["user_role"] !== "admin") {
    die("Access denied.");
}


$sql = "SELECT * FROM users
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Manage Users</title>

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
            width: 98%;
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

        <h1>Manage Users</h1>

        <a href="add-user.php" class="add-user">
            + Add User
        </a>

    </div>


    <table>

        <thead>

            <tr>
                <th>image</th>

                <th>ID</th>

                <th>Name</th>

                <th>Email</th>

                <th>Role</th>

                <th>Created At</th>

                <th>Actions</th>

            </tr>

        </thead>


        <tbody>

        <?php if (count($users) > 0): ?>

            <?php foreach ($users as $user): ?>

                <tr>
 <td>
                        <?php if (!empty($user["image"])): ?>
                            <img src="./assets/images/<?php echo htmlspecialchars($user["image"]); ?>"
                             width="40" height="40" style="object-fit: cover; border-radius: 50%;" alt="Agent">
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($user["id"]); ?>
                    </td>


                    <td>
                        <?php echo htmlspecialchars($user["name"]); ?>
                    </td>


                    <td>
                        <?php echo htmlspecialchars($user["email"]); ?>
                    </td>


                    <td>
                        <?php echo htmlspecialchars($user["role"]); ?>
                    </td>


                    <td>
                        <?php echo htmlspecialchars($user["created_at"]); ?>
                    </td>


                    <td>

                        <a
                            href="edit-user.php?id=<?php echo $user["id"]; ?>"
                            class="edit"
                        >
                            Edit
                        </a>


                        <a
                            href="delete-user.php?id=<?php echo $user["id"]; ?>"
                            class="delete"
                            onclick="return confirm('Are you sure you want to delete this user?');"
                        >
                            Delete
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="6" style="text-align: center;">
                    No users found.
                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>


</div>


</body>

</html>