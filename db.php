<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "real_estate_db";
try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo " error " . $e->getMessage();
}
