<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php?page=dashboard");
    exit();
}

$id          = (int)$_POST['id'];
$title       = trim($_POST['title']);
$content     = trim($_POST['content']);
$author      = trim($_POST['author']);
$gambar_lama = $_POST['gambar_lama'];

if (!empty($_FILES['image']['name'])) {
    $image   = $_FILES['image']['name'];
    $tmp     = $_FILES['image']['tmp_name'];
    $ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        die("Format gambar tidak valid! <a href='javascript:history.back()'>Kembali</a>");
    }

    if (!is_dir("../upload")) mkdir("../upload", 0755, true);

    $image_baru = time() . '_' . basename($image);
    $target     = "../upload/" . $image_baru;

    if (move_uploaded_file($tmp, $target)) {
        if (!empty($gambar_lama) && file_exists("../upload/" . $gambar_lama)) {
            unlink("../upload/" . $gambar_lama);
        }
        $gambar_final = $image_baru;
    } else {
        die("Gagal upload gambar baru!");
    }
} else {
    $gambar_final = $gambar_lama;
}

$stmt = $conn->prepare("UPDATE news SET title=?, content=?, author=?, image=? WHERE id=?");
$stmt->bind_param("ssssi", $title, $content, $author, $gambar_final, $id);

if ($stmt->execute()) {
    header("Location: ../index.php?page=edit_berita&id=$id&sukses=1");
} else {
    die("Error: " . $conn->error);
}
exit();
?>
