<?php if (!isset($page)) {
    $page = 'dashboard';
} ?>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon" style="display: flex; align-items: center; justify-content: center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16l-2 2z"></path>
                <line x1="14" y1="8" x2="18" y2="8"></line>
                <line x1="14" y1="12" x2="18" y2="12"></line>
                <line x1="14" y1="16" x2="18" y2="16"></line>
            </svg>
        </div>
        <div>
            <div class="brand-name">Portal Berita</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>

        <a href="index.php?page=dashboard" class="nav-item <?= $page == 'dashboard' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px;">
            <span class="icon" style="display: flex;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </span>
            Dashboard
        </a>

        <a href="index.php?page=berita" class="nav-item <?= $page == 'berita' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px;">
            <span class="icon" style="display: flex;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                </svg>
            </span>
            Berita
        </a>

        <?php if ($_SESSION['level'] == 'admin'): ?>
            <div class="nav-section">Administrasi</div>

            <a href="index.php?page=user" class="nav-item <?= $page == 'user' ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px;">
                <span class="icon" style="display: flex;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </span>
                Manajemen User
            </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="avatar <?= $_SESSION['level'] == 'admin' ? 'av-admin' : 'av-user' ?>">
                <?= strtoupper(substr($_SESSION['username'], 0, 2)) ?>
            </div>
            <div>
                <div class="u-name"><?= htmlspecialchars($_SESSION['username']) ?></div>
                <span class="u-badge <?= $_SESSION['level'] == 'admin' ? 'b-admin' : 'b-user' ?>"><?= strtoupper($_SESSION['level']) ?></span>
            </div>
        </div>

        <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin ingin keluar dari sistem?')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            Logout
        </a>
    </div>
</div>