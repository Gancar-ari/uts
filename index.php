<?php

session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

for ($i = 1; $i <= 4; $i++) {

    $nama = "Minggu $i";

    $cek = $pdo->prepare("SELECT id FROM tugas WHERE user_id=? AND nama_tugas=?");
    $cek->execute([$_SESSION['user_id'], $nama]);

    if (!$cek->fetch()) {
        $pdo->prepare("INSERT INTO tugas(user_id,nama_tugas,status,file) VALUES (?,?,?,?)")
            ->execute([$_SESSION['user_id'], $nama, 'belum selesai', '']);
    }
}

$stmt = $pdo->prepare("SELECT * FROM tugas WHERE user_id=? AND nama_tugas IN ('Minggu 1','Minggu 2','Minggu 3','Minggu 4') ORDER BY id");
$stmt->execute([$_SESSION['user_id']]);
$data = $stmt->fetchAll();
?>

<a href="logout.php">Logout</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Status</th>
        <th>File</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($data as $d): ?>
        <tr>
            <td><?= $d['nama_tugas'] ?></td>

            <td>
                <?= $d['status'] == 'selesai' ? '✔ Selesai' : 'Belum selesai' ?>
            </td>

            <td>
                <?php if (!empty($d['file'])): ?>
                    <a href="uploads/<?= $d['file'] ?>" download>
                        <?= $d['file'] ?>
                    </a>
                <?php else: ?>
                    Belum upload
                <?php endif; ?>
            </td>

            <td>
                <a href="tambah.php?id=<?= $d['id'] ?>">Upload</a> |
                <a href="edit.php?id=<?= $d['id'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $d['id'] ?>" onclick="return confirm('Yakin untuk menghapus file?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>