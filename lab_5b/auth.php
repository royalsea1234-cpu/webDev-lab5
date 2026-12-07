<?php
// Include at the top of every protected page: redirects to login if not logged in
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
