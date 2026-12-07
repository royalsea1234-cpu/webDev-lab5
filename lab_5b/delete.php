<?php
// Q7: Delete user (login required)
require "auth.php";
require "db.php";

if (isset($_GET["matric"])) {
    $matric = $_GET["matric"];

    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // If you deleted your own account, log out
    if ($matric == $_SESSION["matric"]) {
        header("Location: logout.php");
        exit();
    }

    header("Location: users.php?msg=" . urlencode("User $matric deleted."));
    exit();
}

header("Location: users.php");
exit();
