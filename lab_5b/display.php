<?php
include "session.php";
include "db.php";

$result = mysqli_query($conn, "SELECT matric, name, role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['matric']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['role']); ?></td>
                <td><a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">Update</a></td>
                <td><a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
                       onclick="return confirm('Delete this user?');">Delete</a></td>
            </tr>
        <?php } ?>
    </table>

    <a href="logout.php">Logout</a>
</body>
</html>
