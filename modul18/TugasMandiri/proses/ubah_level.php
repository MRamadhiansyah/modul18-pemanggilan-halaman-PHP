<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php?page=dashboard");
    exit();
}

$id    = (int)$_GET['id'];
$level = $_GET['level'];

if (!in_array($level, ['admin', 'user'])) {
    header("Location: ../index.php?page=user");
    exit();
}

$cek = $conn->query("SELECT username FROM tb_user WHERE id = $id");
$row = $cek->fetch_assoc();

if ($row['username'] == $_SESSION['username']) {
    header("Location: ../index.php?page=user&error=self");
    exit();
}

$stmt = $conn->prepare("UPDATE tb_user SET level=? WHERE id=?");
$stmt->bind_param("si", $level, $id);

if ($stmt->execute()) {
    header("Location: ../index.php?page=user&update=1");
} else {
    die("Error: " . $conn->error);
}
exit();
?>
