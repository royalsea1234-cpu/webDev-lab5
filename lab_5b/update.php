<?php
// Q7: Update user (login required)
require "auth.php";
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $original = $_POST["original_matric"];
    $matric   = trim($_POST["matric"]);
    $name     = trim($_POST["name"]);
    $role     = trim($_POST["role"]);

    $stmt = mysqli_prepare($conn, "UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $role, $original);

    try {
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Keep the session in sync if the logged-in user edited themselves
        if ($original == $_SESSION["matric"]) {
            $_SESSION["matric"] = $matric;
            $_SESSION["name"]   = $name;
            $_SESSION["role"]   = $role;
        }

        header("Location: users.php?msg=" . urlencode("User $matric updated."));
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = "Update failed: matric " . htmlspecialchars($matric) . " may already exist.";
        $user = ["matric" => $original, "name" => $name, "role" => $role];
    }
} else {
    $matric = isset($_GET["matric"]) ? $_GET["matric"] : "";

    $stmt = mysqli_prepare($conn, "SELECT matric, name, role FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$user) {
        header("Location: users.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>Update User</h1>
        <?php if ($error) { ?><p class="error"><?php echo $error; ?></p><?php } ?>
        <form method="post" action="update.php">
            <input type="hidden" name="original_matric" value="<?php echo htmlspecialchars($user["matric"]); ?>">

            <label for="matric">Matric</label>
            <input type="text" id="matric" name="matric" maxlength="10" required
                   value="<?php echo htmlspecialchars($user["matric"]); ?>"><br>

            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="100" required
                   value="<?php echo htmlspecialchars($user["name"]); ?>"><br>

            <label for="role">Access Level</label>
            <input type="text" id="role" name="role" maxlength="10" required
                   value="<?php echo htmlspecialchars($user["role"]); ?>"><br>

            <input type="submit" value="Update">
            <a href="users.php">Cancel</a>
        </form>
    </div>
</body>
</html>
