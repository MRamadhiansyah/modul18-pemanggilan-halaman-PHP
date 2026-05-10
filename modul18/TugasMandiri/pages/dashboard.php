<?php
$total_berita = $conn->query("SELECT COUNT(*) as t FROM news")->fetch_assoc()['t'];
$total_user   = $conn->query("SELECT COUNT(*) as t FROM tb_user")->fetch_assoc()['t'];
$total_admin  = $conn->query("SELECT COUNT(*) as t FROM tb_user WHERE level='admin'")->fetch_assoc()['t'];
$berita_baru  = $conn->query("SELECT * FROM news ORDER BY id DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
?>

<div class="page-header">
    <div class="breadcrumb-bar">Home 
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        <span>Dashboard</span>
    </div>
    <div class="page-title">Dashboard</div>
    <div class="page-sub">Selamat datang kembali, <strong style="color:var(--text-main)"><?= htmlspecialchars($_SESSION['username']) ?></strong>!</div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="s-icon blue"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16l-2 2z"/>
        <path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6z"/></svg></div>
        <div>
            <div class="s-label">Total Berita</div>
            <div class="s-value"><?= $total_berita ?></div>
        </div>
    </div>
    <?php if ($_SESSION['level'] == 'admin'): ?>
    <div class="stat-card">
        <div class="s-icon purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div>
            <div class="s-label">Total User</div>
            <div class="s-value"><?= $total_user ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="s-icon green"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0z"/></svg></div>
        <div>
            <div class="s-label">Total Admin</div>
            <div class="s-value"><?= $total_admin ?></div>
        </div>
    </div>
    <?php else: ?>
    <div class="stat-card" style="grid-column: span 2;">
        <div class="s-icon purple"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div>
            <div class="s-label">Level Akses</div>
            <div class="s-value" style="font-size:18px;margin-top:4px">User — Hanya baca & lihat detail</div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="glass-card">
    <div class="card-head">
        <h6> Berita Terbaru</h6>
        <a href="index.php?page=berita" class="btn-act btn-info-d">Lihat Semua →</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Author</th>
                    <th>Tanggal</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($berita_baru)): ?>
                <tr><td colspan="4" style="text-align:center; padding:30px; color:var(--text-muted)">Belum ada berita.</td></tr>
            <?php else: foreach ($berita_baru as $b): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($b['title']) ?></strong></td>
                    <td style="color:var(--text-muted)"><?= htmlspecialchars($b['author']) ?></td>
                    <td style="color:var(--text-muted);font-size:13px"><?= date('d M Y', strtotime($b['date'])) ?></td>
                    <td>
                        <a href="index.php?page=detail_berita&id=<?= $b['id'] ?>" class="btn-act btn-info-d">Detail</a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>