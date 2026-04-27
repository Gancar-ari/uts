<?php

session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tugas WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
$data = $stmt->fetch();

if (!$data) {
    header("Location: index.php");
    exit();
}

$err = "";

if (isset($_POST['upload'])) {

    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {

        $name = $_FILES['file']['name'];
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if ($ext != 'pdf') {
            $err = "Harus PDF";
        } else {

            if (!empty($data['file']) && file_exists("uploads/" . $data['file'])) {
                unlink("uploads/" . $data['file']);
            }

            move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $name);

            $pdo->prepare("UPDATE tugas SET file=?, status='selesai' WHERE id=? AND user_id=?")
                ->execute([$name, $id, $_SESSION['user_id']]);

            header("Location: index.php");
            exit();
        }
    } else {
        $err = "Upload file dulu";
    }
}
?>

<h3>Upload <?= $data['nama_tugas'] ?></h3>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file"><br>
    <?= $err ?><br>

    <button type="submit" name="upload">Upload</button>
    <a href="index.php"><button type="button">Kembali</button></a>
</form>