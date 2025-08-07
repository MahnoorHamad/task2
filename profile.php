<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$msg = "";
$id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username) {
        $query = "UPDATE users SET username=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        $_SESSION['username'] = $username;
        $msg = "Username updated.";
    }

    if ($password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hash, $id);
        $stmt->execute();
        $msg .= " Password updated.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Profile</h2>
    <form method="POST">
        <input type="text" name="username" value="<?= $_SESSION['username'] ?>" required />
        <input type="password" name="password" placeholder="New Password (optional)" />
        <button type="submit">Update</button>
        <p><?= $msg ?></p>
        <a href="dashboard.php">Back to Dashboard</a>
    </form>
</body>
</html>
