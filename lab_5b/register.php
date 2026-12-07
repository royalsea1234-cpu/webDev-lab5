<?php
// Q3: Registration page (no login required)
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = trim($_POST["matric"]);
    $name     = trim($_POST["name"]);
    $password = $_POST["password"];
    $role     = $_POST["role"];

    if ($matric == "" || $name == "" || $password == "" || $role == "") {
        $message = "<p class='error'>Please fill in all fields.</p>";
    } else {
        // Store a hashed password, never the plain text
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $hashed, $role);

        try {
            mysqli_stmt_execute($stmt);
            $message = "<p class='success'>Registration successful. You can now <a href='login.php'>login</a>.</p>";
        } catch (mysqli_sql_exception $e) {
            $message = "<p class='error'>Registration failed: matric " . htmlspecialchars($matric) . " may already exist.</p>";
        }
        mysqli_stmt_close($stmt);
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
    <div class="card">
        <h2>Register</h2>
        <?php echo $message; ?>
        <form method="post" action="register.php">
            <label for="matric">Matric:</label>
            <input type="text" id="matric" name="matric" maxlength="10" required><br>

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" maxlength="100" required><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">Please select</option>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select><br>

            <input type="submit" value="Submit">
        </form>
        <p>Already registered? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
