<?php
// Q5 + Q7: Display users with Update and Delete actions (login required)
require "auth.php";
require "db.php";

$result = mysqli_query($conn, "SELECT matric, name, role FROM users ORDER BY matric");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card wide">
        <div class="topbar">
            <h2>User List</h2>
            <span>
                Logged in as <b><?php echo htmlspecialchars($_SESSION["name"]); ?></b>
                | <a href="logout.php">Logout</a>
            </span>
        </div>

        <?php if (isset($_GET["msg"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_GET["msg"]); ?></p>
        <?php } ?>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th colspan="2">Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["role"]); ?></td>
                <td><a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a></td>
                <td><a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>"
                       onclick="return confirm('Delete user <?php echo htmlspecialchars($row["matric"], ENT_QUOTES); ?>?');">Delete</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
