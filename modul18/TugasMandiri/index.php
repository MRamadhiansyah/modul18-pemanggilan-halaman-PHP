<?php
include "cek.php";
include "koneksi.php";


// ── Routing Logic ──
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

$allowed_admin = ['dashboard', 'user', 'berita','detail_berita','edit_berita','tambah_berita','hapus_berita','hapus_user','ubah_level'];
$allowed_user  = ['dashboard', 'berita','detail_berita'];

if ($_SESSION['level'] == 'admin') {
    if (!in_array($page, $allowed_admin)) $page = 'dashboard';
} else {
    if (!in_array($page, $allowed_user)) $page = 'dashboard';
}

// ── Memanggil Template Atas & Samping ──
include "templates/header.php";
include "templates/sidebar.php";
?>

<div class="main-wrapper">
    <div class="content">
        <?php 
            $file_page = "pages/$page.php";
            if (file_exists($file_page)) {
                include $file_page;
            } else {
                echo "<div class='access-denied'><div class='icon'>🚫</div><h4>Halaman tidak ditemukan</h4></div>";
            }
        ?>
    </div>

<?php 
// ── Memanggil Template Bawah ──
include "templates/footer.php"; 
?>