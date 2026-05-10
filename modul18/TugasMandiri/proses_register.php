<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $level    = "user"; // default level

    // Cek apakah username sudah ada
    $cek = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        header("Location: register.php?error=1");
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO tb_user (username, password, level) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hash, $level);

        if ($stmt->execute()) {
            header("Location: register.php?sukses=1");
        } else {
            echo "Register gagal: " . $conn->error;
        }
    }
}
?>