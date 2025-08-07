<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Welcome, <?= $_SESSION['username'] ?>!</h2>
    <p>This is your dashboard.</p>
    <a href="profile.php">Edit Profile</a> |
    <a href="logout.php">Logout</a>
</body>
</html>
