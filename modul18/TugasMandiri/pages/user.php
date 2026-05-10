<?php
if ($_SESSION['level'] != 'admin') {
    echo '<div class="alert-r">⛔ <strong>Akses Ditolak!</strong> Halaman ini hanya untuk Admin. <a href="index.php?page=dashboard" style="text-decoration:underline">Kembali</a></div>';
    return;
}

$result = $conn->query("SELECT * FROM tb_user ORDER BY level ASC, id ASC");
?>

<div class="page-header">
    <div class="breadcrumb-bar">Home / Manajemen User</div>
    <div class="page-title">Manajemen User 👥</div>
    <div class="page-sub">Kelola akun pengguna — ubah level dan hapus akun.</div>
</div>

<?php if (isset($_GET['hapus'])): ?>
    <div class="alert-g">✅ User berhasil dihapus!</div>
<?php endif; ?>
<?php if (isset($_GET['update'])): ?>
    <div class="alert-g">✅ Level user berhasil diubah!</div>
<?php endif; ?>
<?php if (isset($_GET['error']) && $_GET['error'] == 'self'): ?>
    <div class="alert-r">❌ Tidak bisa mengubah atau menghapus akun sendiri!</div>
<?php endif; ?>

<div class="glass-card">
    <div class="card-head">
        <h6>Daftar User</h6>
        <span style="font-size:13px; font-weight:600; color:var(--text-muted)"><?= $result->num_rows ?> akun terdaftar</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:50px; text-align:center;">No</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th style="width:250px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="color:var(--text-muted); text-align:center;"><?= $no++ ?></td>
                    <td>
                        <div style="display:flex; align-items:center; gap:12px">
                            <div style="width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:800;
                                background:<?= $row['level']=='admin' ? '#e0e7ff' : '#d1fae5' ?>;
                                color:<?= $row['level']=='admin' ? '#4f46e5' : '#059669' ?>;">
                                <?= strtoupper(substr($row['username'],0,2)) ?>
                            </div>
                            <div>
                                <strong style="font-size:15px"><?= htmlspecialchars($row['username']) ?></strong>
                                <?php if ($row['username'] == $_SESSION['username']): ?>
                                    <span class="tag" style="background:#f1f5f9; color:var(--text-muted); margin-left:8px">Anda</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="tag <?= $row['level']=='admin' ? 'tag-admin' : 'tag-user' ?>">
                            <?= strtoupper($row['level']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['username'] != $_SESSION['username']): ?>
                            <a href="proses/ubah_level.php?id=<?= $row['id'] ?>&level=<?= $row['level']=='admin' ? 'user' : 'admin' ?>"
                               class="btn-act <?= $row['level']=='admin' ? 'btn-info-d' : 'btn-warn' ?>"
                               onclick="return confirm('Ubah level <?= htmlspecialchars($row['username']) ?> menjadi <?= $row['level']=='admin' ? 'user' : 'admin' ?>?')">
                              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px"><path d="M21 2v6h-6"/><path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M3 22v-6h6"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/></svg>Jadikan <?= $row['level']=='admin' ? 'User' : 'Admin' ?>
                            </a>
                            <a href="proses/hapus_user.php?id=<?= $row['id'] ?>"
                               class="btn-act btn-del"
                               style="margin-left:6px"
                               onclick="return confirm('Yakin hapus user <?= htmlspecialchars($row['username']) ?>?')">
                                🗑 Hapus
                            </a>
                        <?php else: ?>
                            <span style="font-size:13px; color:var(--text-muted); font-style:italic;">— akun aktif</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="alert-y">
    💡 Akun baru yang register otomatis masuk sebagai <strong>user</strong>. Admin dapat mengubah levelnya dari halaman ini.
</div>