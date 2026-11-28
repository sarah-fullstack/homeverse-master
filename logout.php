<?php
session_start();
session_unset();
session_destroy();
setcookie("save_user", "", time() - 3600, "/");

header("Location:login.php"); 
?>