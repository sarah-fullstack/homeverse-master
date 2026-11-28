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
    die("Invalid agent ID.");
}

$id = $_GET["id"];

$stmt = $conn->prepare("
    SELECT id, name, email, phone
    FROM agents
    WHERE id = ?
");

$stmt->execute([$id]);

$agent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$agent) {
    die("Agent not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Edit Agent</title>
</head>

<body>

<div style="margin: 60px 377px;">

    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="font-size: 32px; color: #212529; font-weight: 700;">
            Edit Agent
        </h2>
    </div>

    <form action="edit-agent-process.php" method="POST">

        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars($agent["id"]); ?>">


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Name
            </label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($agent["name"]); ?>"
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Email
            </label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($agent["email"]); ?>"
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Phone
            </label>

            <input
                type="text"
                name="phone"
                value="<?php echo htmlspecialchars($agent["phone"]); ?>"
                required
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                Password
            </label>

            <input
                type="password"
                name="password"
                placeholder="Leave empty to keep current password"
                style="width: 90%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; outline: none; font-size: 15px;"
            >
        </div>


        <button
            type="submit"
            style="width: 30%; margin: 10px 180px; background-color: #ff6a3d; color: #fff; border: none; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 6px; cursor: pointer;"
        >
            Update Agent
        </button>

    </form>


    <a
        href=" Agent.php"
        style="display: block; width: 30%; margin: 20px auto; text-align: center; color: #333; text-decoration: none; font-weight: 600;"
    >
        ← Back to Agents
    </a>

</div>

</body>
</html>
