<?php

session_start();
require 'koneksi.php';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['login'])) {

    if ($_POST['token'] !== $_SESSION['token']) {
        die("Invalid CSRF");
    }

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$user]);
    $data = $stmt->fetch();

    if ($data && password_verify($pass, $data['password'])) {
        $_SESSION['user_id'] = $data['id'];
        header("Location: index.php");
        exit();
    } else {
        echo "Login gagal";
    }
}
?>

<h2>Login</h2>

<form method="POST">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

    Username:
    <input name="username"><br>

    Password:
    <input type="password" name="password"><br>

    <button name="login">Login</button>
</form>

<p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>