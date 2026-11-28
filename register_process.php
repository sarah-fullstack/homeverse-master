<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role     = trim($_POST["role"] ?? "user");

    if (empty($name) || empty($email) || empty($password)) {
        die("Please fill all fields.");
    }

    if ($role !== "agent" && $role !== "user") {
        $role = "user";
    }

    $image_name_to_db = null;
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = './assets/images/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = $_FILES['image']['name'];
        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($file_ext, $allowed)) {
            $image_name_to_db = uniqid('profile_', true) . '.' . $file_ext;
            move_uploaded_file($file_tmp, $upload_dir . $image_name_to_db);
        }
    }

    try {
        $conn->beginTransaction();

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $conn->rollBack();
            die("Email already exists.");
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role, image, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $name,
            $email,
            $hashedPassword,
            $role,
            $image_name_to_db
        ]);

        if ($role === "agent") {
            $agentSql = "INSERT INTO agents (name, email, password, image) VALUES (?, ?, ?, ?)";
            $agentStmt = $conn->prepare($agentSql);
            $agentStmt->execute([
                $name,
                $email,
                $hashedPassword,
                $image_name_to_db
            ]);
        }

        $conn->commit();

        header("Location: login.php");
        exit;

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        die("Error: " . $e->getMessage());
    }
}
?>