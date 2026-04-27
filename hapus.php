<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT file FROM tugas WHERE id=? AND user_id=?");
$stmt->execute([$id,$_SESSION['user_id']]);
$data = $stmt->fetch();

if($data){

    if(!empty($data['file']) && file_exists("uploads/".$data['file'])){
        unlink("uploads/".$data['file']);
    }

    $stmt = $pdo->prepare("UPDATE tugas SET file='', status='belum selesai' WHERE id=? AND user_id=?");
    $stmt->execute([$id,$_SESSION['user_id']]);
}

header("Location: index.php");
exit();