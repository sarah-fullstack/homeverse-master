<?php

session_start();

require_once "db.php";


if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    die("Access denied.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}



$name = trim($_POST["agent_name"] ?? "");
$phone = trim($_POST["agent_phone"] ?? "");
$email = trim($_POST["agent_email"] ?? "");
$password = $_POST["agent_password"] ?? "";



if ($name === "" || $phone === "" || $email === "" || $password === "") {
    die("Please fill in all fields.");
};










$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


try {

  
    $conn->beginTransaction();


    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {

        $conn->rollBack();
        
        
        die("This email is already registered.");
    }


    $userSql = "
        INSERT INTO users (name, email, password, role, created_at)
        VALUES (?, ?, ?, 'agent', NOW())
    ";

    $userStmt = $conn->prepare($userSql);

    $userStmt->execute([
        $name,
        $email,
        $hashedPassword
    ]);


    $agentSql = "
        INSERT INTO agents (name, phone,password,email )
        VALUES (?, ?,? ,?)
    ";

    $agentStmt = $conn->prepare($agentSql);

    $agentStmt->execute([
        $name,
        $phone,
        $hashedPassword,
        $email,
    ]);


    $conn->commit();
 echo "
        <script>
            alert('Agent added successfully ');
            window.location.href ='Agent.php';
        </script>
";
    


} catch (PDOException $e) {

    
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    die("Error: " . $e->getMessage());
}