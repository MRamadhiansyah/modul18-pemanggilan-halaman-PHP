<?php
// Pastikan session sudah dimulai di index.php
if ($_SESSION['level'] != 'admin') {
    // Gunakan return atau echo, jangan langsung header jika ini di-include dalam index.php
    echo '<div class="alert-r">⛔ Akses Ditolak! Anda bukan Admin.</div>';
    return;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $conn->query("SELECT * FROM news WHERE id = $id");

if ($result->num_rows === 0) {
    echo '<div class="alert-r">❌ Berita tidak ditemukan! <a href="index.php?page=berita">Kembali</a></div>';
    return;
}
$row = $result->fetch_assoc();
?>

<div class="glass-card" style="max-width:800px">
    <div class="card-head">
        <h6>✏️ Form Edit Berita</h6>
        <a href="index.php?page=berita" class="btn-act btn-info-d">← Kembali</a>
    </div>
    <div class="card-body-p">
        <form action="proses/edit_berita.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="gambar_lama" value="<?= $row['image'] ?>">

            <div class="mb-3">
                <label class="form-label">JUDUL BERITA</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">KONTEN</label>
                <textarea name="content" class="form-control" rows="8" required><?= htmlspecialchars($row['content']) ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">AUTHOR</label>
                    <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($row['author']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">GANTI GAMBAR (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn-primary-g">💾 Simpan Perubahan</button>
        </form>
    </div>
</div>