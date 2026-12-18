<?php
session_start();
$staff = isset($_SESSION["staff_id"]);
$_SESSION = [];
session_destroy();
header("Location: " . ($staff ? "staff_login.php" : "login.php"));
exit();