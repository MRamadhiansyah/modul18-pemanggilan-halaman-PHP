<?php
$sql    = "SELECT * FROM news ORDER BY id DESC";
$result = $conn->query($sql);
$rows   = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="page-header">
    <div class="breadcrumb-bar">
        <a href="../index.php?page=dashboard">Home</a>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        <span>Berita</span>
    </div>
    <div class="page-title" style="display:flex;align-items:center;gap:8px">Berita <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16l-2 2z"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6z"/></svg></div>
    <div class="page-sub">
        <?= $_SESSION['level'] == 'admin'
            ? 'Kelola seluruh berita — tambah, edit, hapus, dan lihat detail.'
            : 'Daftar berita tersedia. Klik Detail untuk membaca selengkapnya.' ?>
    </div>
</div>

<?php if (isset($_GET['hapus'])): ?>
<div class="alert-g">✅ Berita berhasil dihapus!</div>
<?php endif; ?>
<?php if (isset($_GET['sukses'])): ?>
<div class="alert-g">✅ Berita berhasil disimpan!</div>
<?php endif; ?>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem; gap:12px; flex-wrap:wrap">
    <div style="display:flex; align-items:center; gap:12px">
        <div class="search-wrap">
            <span class="s-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </span>
            <input type="text" class="form-control search-input" id="searchInput" placeholder="Cari judul atau author..." oninput="filterBerita()">
        </div>
        <span style="font-size:13px; color:var(--text-muted); font-weight:600;" id="countLabel"><?= count($rows) ?> berita</span>
    </div>
    <?php if ($_SESSION['level'] == 'admin'): ?>
    <a href="index.php?page=tambah_berita" class="btn-primary-g">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Tambah Berita
    </a>
    <?php endif; ?>
</div>

<div class="glass-card">
    <?php if (empty($rows)): ?>
        <div class="no-data">
            <div style="font-size:40px; margin-bottom:10px;">📭</div>
            <p>Belum ada berita tersedia.</p>
            <?php if ($_SESSION['level'] == 'admin'): ?>
                <a href="index.php?page=tambah_berita" class="btn-primary-g" style="margin-top:10px">+ Tambah Berita</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
    <div class="news-grid" id="newsGrid">
        <?php foreach ($rows as $i => $row): ?>
        <div class="news-item"
             data-title="<?= strtolower(htmlspecialchars($row['title'])) ?>"
             data-author="<?= strtolower(htmlspecialchars($row['author'])) ?>">

            <?php
            $imgPath = "upload/" . $row['image'];
            if (!empty($row['image']) && file_exists($imgPath)):
            ?>
                <img src="<?= $imgPath ?>" class="news-thumb" alt="">
            <?php else: ?>
                <div class="no-thumb">🖼</div>
            <?php endif; ?>

            <div class="news-body">
                <div class="news-title"><?= htmlspecialchars($row['title']) ?></div>
                <p class="news-exc"><?= htmlspecialchars(mb_substr(strip_tags($row['content']), 0, 100)) ?>...</p>
                
                <div class="news-meta">
                    <span class="meta-item">✍️ <?= htmlspecialchars($row['author']) ?></span>
                    <span class="meta-item">🕒 <?= date('d M Y', strtotime($row['date'])) ?></span>
                </div>
                
                <div class="news-actions">
                    <a href="index.php?page=detail_berita&id=<?= $row['id'] ?>" class="btn-act btn-info-d">📄 Detail</a>
                    <?php if ($_SESSION['level'] == 'admin'): ?>
                    <a href="index.php?page=edit_berita&id=<?= $row['id'] ?>" class="btn-act btn-warn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg> Edit</a>
                    <a href="proses/hapus_berita.php?id=<?= $row['id'] ?>" class="btn-act btn-del" onclick="return confirm('Yakin ingin menghapus berita ini?')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg> Hapus</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="no-data" id="noDataMsg" style="display:none">
        <div style="font-size:36px; margin-bottom:10px;"></div>
        <p>Tidak ada berita yang cocok dengan pencarian.</p>
    </div>
    <?php endif; ?>
</div>

<script>
function filterBerita() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const items = document.querySelectorAll('#newsGrid .news-item');
    let visible = 0;
    items.forEach(el => {
        const match = !q || el.dataset.title.includes(q) || el.dataset.author.includes(q);
        el.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    const lbl = document.getElementById('countLabel');
    if (lbl) lbl.textContent = visible + ' berita';
    const noMsg = document.getElementById('noDataMsg');
    if (noMsg) noMsg.style.display = visible === 0 ? 'block' : 'none';
}
</script>