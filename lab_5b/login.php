<?php
// Q6: Login page
session_start();
require "db.php";

// Already logged in? Go straight to the users page
if (isset($_SESSION["matric"])) {
    header("Location: users.php");
    exit();
}

$failed = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = trim($_POST["matric"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare($conn, "SELECT matric, name, password, role FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"]   = $user["name"];
        $_SESSION["role"]   = $user["role"];
        header("Location: users.php");
        exit();
    } else {
        $failed = true;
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
    <div class="card">
    <?php if ($failed) { ?>
        <p class="error">Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php } else { ?>
        <h2>Login</h2>
        <form method="post" action="login.php">
            <label for="matric">Matric:</label>
            <input type="text" id="matric" name="matric" required><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <input type="submit" value="Login">
        </form>
        <br>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php } ?>
    </div>
</body>
</html>
