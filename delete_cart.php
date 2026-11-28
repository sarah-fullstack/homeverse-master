<?php
include_once("db.php");
 session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM cart WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $userId=$_SESSION['user_id'];
    $delete= $stmt->execute([':id' => $id]);
    if ($delete) {
    header("Location:cart.php?id=$userId");
        exit();
    } else {
        echo "حدث خطأ أثناء الحذف.";
    }
}
?>
 <?php include("footer.php");?>
