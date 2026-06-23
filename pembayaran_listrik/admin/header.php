<?php
session_start();
if ($_SESSION['role'] != "admin") {
    header("Location: ../login.php");
}
?>
<link rel="stylesheet" href="../assets/style.css">
