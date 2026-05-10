<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php?page=dashboard");
    exit();
}

$id     = (int)$_GET['id'];
$result = $conn->query("SELECT image FROM news WHERE id = $id");

if ($result->num_rows === 0) {
    header("Location: ../index.php?page=berita");
    exit();
}

$row   = $result->fetch_assoc();
$image = $row['image'];

if ($conn->query("DELETE FROM news WHERE id = $id") === TRUE) {
    if (!empty($image) && file_exists("../upload/" . $image)) {
        unlink("../upload/" . $image);
    }
    header("Location: ../index.php?page=berita&hapus=1");
} else {
    die("Error: " . $conn->error);
}
exit();
?>
