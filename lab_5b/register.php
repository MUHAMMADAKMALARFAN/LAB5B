<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    // never save the real password, save the hashed one
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check if the matric is already used
    $stmt = mysqli_prepare($conn, "SELECT matric FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $message = "This matric number is already registered.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $password, $role);
        mysqli_stmt_execute($stmt);
        $message = "Registration successful.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p><?php echo $message; ?></p>

    <form method="post" action="register.php">
        Matric: <input type="text" name="matric" maxlength="10" required><br>
        Name: <input type="text" name="name" maxlength="100" required><br>
        Password: <input type="password" name="password" required><br>
        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="lecturer">Lecturer</option>
            <option value="student">Student</option>
        </select><br>
        <button type="submit">Submit</button>
    </form>

    <p><a href="login.php">Back to login</a></p>
</body>
</html>
