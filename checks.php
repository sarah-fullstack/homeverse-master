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

$sql = "SELECT id, full_name, phone_number, payment_method, user_id, shopping_address, created_at
        FROM checks
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$checks = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Manage Payments</title>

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

        .delete {
            background-color: #333;
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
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

        <h1>Manage Payments</h1>

    </div>

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Phone Number</th>
                <th>Payment Method</th>
                <th>User ID</th>
                <th>Shipping Address</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php if (count($checks) > 0): ?>

            <?php foreach ($checks as $check): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($check["id"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($check["full_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($check["phone_number"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($check["payment_method"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($check["user_id"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($check["shopping_address"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($check["created_at"]); ?>
                    </td>

                    <td>
                        <a
                            href="delete-check.php?id=<?php echo $check["id"]; ?>"
                            class="delete"
                            onclick="return confirm('Are you sure you want to delete this payment record?');"
>
                            Delete
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="8" style="text-align: center;">
                    No payment records found.
                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>

</html>
