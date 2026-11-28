<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {

    $userId = $_SESSION['user_id'];                  
    $propertyId = $_POST['id_property'];              
    $agentId = $_POST['id_agents'];   

    $sql = "INSERT INTO cart (id_user, id_property, id_agents) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$userId, $propertyId, $agentId]);

          echo "<script>alert(' تم الاضافة الى السلة ');</script>";
              header("Location:index.php");


} else {
    header("Location:login.php");
    exit;
}
?>