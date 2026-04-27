<?php

session_start();
require 'koneksi.php';

$id = $_GET['id'];

$pdo->prepare("UPDATE tugas SET status='selesai' WHERE id=? AND user_id=?")
    ->execute([$id, $_SESSION['user_id']]);

header("Location: index.php");