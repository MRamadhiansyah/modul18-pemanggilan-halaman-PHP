<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php?page=dashboard");
    exit();
}

$title   = trim($_POST['title']);
$content = trim($_POST['content']);
$author  = trim($_POST['author']);

$image      = $_FILES['image']['name'];
$tmp        = $_FILES['image']['tmp_name'];
$ext        = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$allowed    = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($ext, $allowed)) {
    die("Format gambar tidak valid! <a href='javascript:history.back()'>Kembali</a>");
}

if (!is_dir("../upload")) mkdir("../upload", 0755, true);

$image_baru = time() . '_' . basename($image);
$target     = "../upload/" . $image_baru;

if (move_uploaded_file($tmp, $target)) {
    $stmt = $conn->prepare("INSERT INTO news (title, content, author, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $content, $author, $image_baru);

    if ($stmt->execute()) {
        header("Location: ../index.php?page=berita&sukses=1");
    } else {
        die("Error: " . $conn->error);
    }
} else {
    die("Gagal upload gambar!");
}
exit();
?>
