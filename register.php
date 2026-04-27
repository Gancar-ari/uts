<?php

session_start();
require 'koneksi.php';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$errors = [];

if (isset($_POST['register'])) {

    if ($_POST['token'] !== $_SESSION['token']) {
        die();
    }

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username)) {
        $errors['username'] = "Username wajib diisi";
    }

    if (empty($password)) {
        $errors['password'] = "Password wajib diisi";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users(username,password) VALUES (?,?)");
        $stmt->execute([$username, $hash]);

        header("Location: login.php");
        exit();
    }
}
?>

<form method="POST">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

    Username:
    <input type="text" name="username" value="<?= $_POST['username'] ?? '' ?>">
    <?= $errors['username'] ?? '' ?><br>

    Password:
    <input type="password" name="password">
    <?= $errors['password'] ?? '' ?><br>

    <button name="register">Register</button>
</form>

<p><a href="login.php">Login</a></p>