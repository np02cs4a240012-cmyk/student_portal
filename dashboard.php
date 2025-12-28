<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Redirect if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Get theme from cookie safely
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Set colors based on theme
if ($theme === 'dark') {
    $bg_color = '#000';
    $text_color = '#fff';
} else {
    $bg_color = '#fff';
    $text_color = '#000';
}

// Get user name safely
$user_name = isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Student';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background-color: <?= $bg_color ?>; color: <?= $text_color ?>; font-family: Arial, sans-serif;">

<h2>Welcome, <?= $user_name ?> 👋</h2>

<nav>
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</nav>

<p>This is your dashboard. You can navigate using the links above.</p>

</body>
</html>
