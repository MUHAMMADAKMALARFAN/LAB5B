<?php
include "session.php";
include "db.php";

// save the changes when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, role = ? WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);
    mysqli_stmt_execute($stmt);

    header("Location: display.php");
    exit();
}

// get the current data of the selected user
$matric = $_GET['matric'] ?? "";
$stmt = mysqli_prepare($conn, "SELECT matric, name, role FROM users WHERE matric = ?");
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    header("Location: display.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Update User</h2>

    <form method="post" action="update.php">
        Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" readonly><br>
        Name <input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($user['name']); ?>" required><br>
        Access Level
        <select name="role">
            <option value="lecturer" <?php if ($user['role'] == "lecturer") echo "selected"; ?>>lecturer</option>
            <option value="student" <?php if ($user['role'] == "student") echo "selected"; ?>>student</option>
        </select><br>
        <button type="submit">Update</button>
        <a href="display.php">Cancel</a>
    </form>
</body>
</html>
