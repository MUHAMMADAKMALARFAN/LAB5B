<?php
include "session.php";
include "db.php";

if (isset($_GET['matric'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $_GET['matric']);
    mysqli_stmt_execute($stmt);
}

header("Location: display.php");
exit();
?>
