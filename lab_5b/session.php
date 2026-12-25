<?php
// put this at the top of pages that need login
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
?>
