<?php
session_start();
require 'config.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $username, $hashed);
        $stmt->fetch();

        if (password_verify($password, $hashed)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;

            if ($remember) {
                setcookie("rememberme", $email, time() + 86400 * 7);
            }

            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "Invalid password.";
        }
    } else {
        $msg = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required value="<?= $_COOKIE['rememberme'] ?? '' ?>" />
        <input type="password" name="password" placeholder="Password" required />
        <label><input type="checkbox" name="remember"> Remember Me</label>
        <button type="submit">Login</button>
        <p><?= $msg ?></p>
        <p><a href="register.php">No account? Register</a></p>
    </form>
</body>
</html>
