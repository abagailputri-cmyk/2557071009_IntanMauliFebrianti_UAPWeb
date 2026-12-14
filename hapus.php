<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT) !== false) {
    $id = (int) $_GET['id'];
    if ($id < 1) {
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM peminjaman WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php?status=hapus");
    exit;
}

header("Location: index.php");
exit;
?>