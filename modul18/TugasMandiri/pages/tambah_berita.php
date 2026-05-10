<?php
if ($_SESSION['level'] != 'admin') {
    echo '<div class="alert-r">⛔ <strong>Akses Ditolak!</strong> Halaman ini hanya untuk Admin. <a href="index.php?page=dashboard" style="text-decoration:underline">Kembali</a></div>';
    return;
}
?>

<div class="page-header">
    <div class="breadcrumb-bar">Home / Berita / Tambah</div>
    <div class="page-title">Tambah Berita ✍️</div>
    <div class="page-sub">Isi formulir di bawah untuk menambahkan berita baru.</div>
</div>

<div class="glass-card" style="max-width:800px">
    <div class="card-head">
        <h6>📝 Form Tambah Berita</h6>
        <a href="index.php?page=berita" class="btn-act btn-info-d">← Kembali</a>
    </div>
    <div class="card-body-p">
        <form action="proses/tambah_berita.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">JUDUL BERITA <span style="color:var(--danger)">*</span></label>
                <input type="text" name="title" class="form-control" placeholder="Masukkan judul berita" required>
            </div>

            <div class="mb-3">
                <label class="form-label">KONTEN <span style="color:var(--danger)">*</span></label>
                <textarea name="content" class="form-control" rows="8" placeholder="Tulis isi berita di sini..." required></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">AUTHOR <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($_SESSION['username']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">GAMBAR <span style="color:var(--danger)">*</span></label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:6px">Format: JPG, JPEG, PNG, GIF</div>
                </div>
            </div>

            <hr style="border:0; border-top:1px solid var(--border); margin:20px 0;">

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-primary-g">Upload Berita</button>
                <a href="index.php?page=berita" class="btn-act btn-info-d" style="padding:8px 16px;">Batal</a>
            </div>
        </form>
    </div>
</div>