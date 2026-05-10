<?php
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $conn->query("SELECT * FROM news WHERE id = $id");

if ($result->num_rows === 0) {
    echo '<div class="alert-r">❌ Berita tidak ditemukan! <a href="index.php?page=berita" style="color:inherit;text-decoration:underline">Kembali</a></div>';
    return;
}
$row = $result->fetch_assoc();
?>

<div class="page-header">
    <div class="breadcrumb-bar">
        <a href="index.php?page=dashboard">Home</a>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        <a href="index.php?page=berita">Berita</a>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        <span>Detail</span>
    </div>
    <div class="page-title">Detail Berita 📄</div>
    <div class="page-sub">Membaca konten berita secara lengkap.</div>
</div>

<div class="glass-card">
    <div class="card-head">
        <h6>📄 <?= htmlspecialchars($row['title']) ?></h6>
        <div style="display:flex;gap:8px">
            <a href="index.php?page=berita" class="btn-act btn-info-d">← Kembali</a>
            <?php if ($_SESSION['level'] == 'admin'): ?>
                <a href="index.php?page=edit_berita&id=<?= $row['id'] ?>" class="btn-act btn-warn">✏️ Edit</a>
                <a href="proses/hapus_berita.php?id=<?= $row['id'] ?>" class="btn-act btn-del" onclick="return confirm('Yakin hapus?')">🗑 Hapus</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body-p">
        <?php if (!empty($row['image'])): ?>
        <img src="upload/<?= $row['image'] ?>"
             style="width:100%; max-height:400px; object-fit:cover; border-radius:12px; margin-bottom:24px; border:1px solid var(--border)"
             onerror="this.style.display='none'"
             alt="Gambar Berita">
        <?php endif; ?>

        <h3 style="font-size:24px; font-weight:800; color:var(--text-main); margin-top:0; margin-bottom:12px">
            <?= htmlspecialchars($row['title']) ?>
        </h3>

        <div style="display:flex; gap:20px; margin-bottom:20px; font-size:13px; color:var(--text-muted); font-weight:500;">
            <span>✍️ <?= htmlspecialchars($row['author']) ?></span>
            <span>🕒 <?= date('d F Y', strtotime($row['date'])) ?></span>
        </div>

        <hr style="border:0; border-top:1px solid var(--border); margin-bottom:24px">

        <div style="line-height:1.8; font-size:15px; color:var(--text-main)">
            <?= nl2br(htmlspecialchars($row['content'])) ?>
        </div>
    </div>
</div>