<?php 
session_start();
include_once('db.php');
if (isset($_POST['Order'])) {
    $full_name        = trim($_POST['full_name'] ?? '');
    $phone_number     = trim($_POST['phone_number'] ?? '');
    $payment_method   = trim($_POST['payment_method'] ?? '');
    $shopping_address = trim($_POST['shopping_address'] ?? '');
    
    $user_id = $_SESSION['user_id'] ?? 0; 

    if ( empty($full_name) || empty($phone_number)||  empty($payment_method) || empty($user_id) ||
     empty($shopping_address)) {
        echo "<script>alert('الرجاء ملء جميع الحقول المطلوبة');</script>";
        include("checkout_form.php");
        exit();
    }

    $stmtUser = $conn->prepare("SELECT id, name FROM users WHERE id = :user_id");
    $stmtUser->execute([':user_id' => $user_id]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<script>alert('المستخدم غير موجود');</script>";
        include("checkout_form.php");
        exit();
    }

    if (count(explode(" ", $full_name)) < 4) {
        echo "<script>alert('الرجاء إدخال الاسم رباعياً');</script>";
        include("checkout_form.php");
        exit();
    }

    if (strlen($phone_number) < 9) {
        echo "<script>alert('رقم الهاتف قصير جداً');</script>";
        include("checkout_form.php");
        exit();
    }

    $sql = "INSERT INTO checks (full_name, phone_number, payment_method, user_id, shopping_address) 
            VALUES (:full_name, :phone_number, :payment_method, :user_id, :shopping_address)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':full_name'        => $full_name,
        ':phone_number'     => $phone_number,
        ':payment_method'   => $payment_method,
        ':user_id'          => $user_id,
        ':shopping_address' => $shopping_address
    ]);

    
    header("Location: success.php");
    exit();
}
?>