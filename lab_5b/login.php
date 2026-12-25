<?php
session_start();
include "db.php";

// already logged in, go to the user list
if (isset($_SESSION['matric'])) {
    header("Location: display.php");
    exit();
}

$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // compare the typed password with the hashed one
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['matric'] = $user['matric'];
        header("Location: display.php");
        exit();
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if ($error) { ?>
        <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php } else { ?>
        <form method="post" action="login.php">
            Matric: <input type="text" name="matric" required><br>
            Password: <input type="password" name="password" required><br>
            <button type="submit">Login</button>
        </form>

        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php } ?>
</body>
</html>
