<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Redirect if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get selected theme
    $theme = $_POST['theme'] ?? 'light';
    
    // Set cookie for 30 days
    setcookie('theme', $theme, time() + 86400*30, "/"); 
    
    // Update $_COOKIE immediately to apply theme without reload
    $_COOKIE['theme'] = $theme;

    // Optional: reload page to ensure cookie is applied
    header("Location: preference.php");
    exit();
}

// Get theme from cookie or default
$theme = $_COOKIE['theme'] ?? 'light';
$bg_color = ($theme === 'dark') ? '#000' : '#fff';
$text_color = ($theme === 'dark') ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Theme</title>
</head>
<body style="background-color: <?= $bg_color ?>; color: <?= $text_color ?>; font-family: Arial, sans-serif;">

<h2>Theme Preference</h2>
<p>Current Theme: <strong><?= ucfirst($theme) ?></strong></p>

<form method="post">
    <label>
        <input type="radio" name="theme" value="light" <?= $theme === 'light' ? 'checked' : '' ?>> Light Mode
    </label><br><br>

    <label>
        <input type="radio" name="theme" value="dark" <?= $theme === 'dark' ? 'checked' : '' ?>> Dark Mode
    </label><br><br>

    <button type="submit">Save Theme</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
