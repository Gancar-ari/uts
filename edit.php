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

$errors = [];

if (isset($_POST['update'])) {

    $status = $_POST['status'];
    $file   = $data['file'];

    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {

        $original = $_FILES['file']['name'];
        $ext      = strtolower(pathinfo($original, PATHINFO_EXTENSION));

        if ($ext != 'pdf') {
            $errors['file'] = "Harus PDF";
        } else {

            if (!empty($data['file']) && file_exists("uploads/" . $data['file'])) {
                unlink("uploads/" . $data['file']);
            }

            $file = basename($original);
            move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $file);
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE tugas SET status=?, file=? WHERE id=? AND user_id=?");
        $stmt->execute([$status, $file, $id, $_SESSION['user_id']]);

        header("Location: index.php");
        exit();
    }
}
?>

<h3>Edit Tugas</h3>

<?php if (!empty($data['file'])): ?>
    File lama: <?= $data['file'] ?><br><br>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    Status:
    <select name="status">
        <option value="belum selesai" <?= $data['status'] == 'belum selesai' ? 'selected' : '' ?>>belum selesai</option>
        <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : '' ?>>selesai</option>
    </select><br><br>

    Ganti File:
    <input type="file" name="file"><br>
    <?= $errors['file'] ?? '' ?><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php"><button type="button">Kembali</button></a>
</form>