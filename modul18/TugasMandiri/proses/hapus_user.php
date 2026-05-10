<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php?page=dashboard");
    exit();
}

$id  = (int)$_GET['id'];
$cek = $conn->query("SELECT username FROM tb_user WHERE id = $id");
$row = $cek->fetch_assoc();

if ($row['username'] == $_SESSION['username']) {
    header("Location: ../index.php?page=user&error=self");
    exit();
}

if ($conn->query("DELETE FROM tb_user WHERE id = $id") === TRUE) {
    header("Location: ../index.php?page=user&hapus=1");
} else {
    die("Error: " . $conn->error);
}
exit();
?>
