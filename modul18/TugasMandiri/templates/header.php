<?php if (!isset($page)) {
    $page = 'dashboard';
} ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita — Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 250px;
            --topbar-h: 58px;
            --bg-main: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --primary: #0ea5e9;
            --primary-hover: #0284c7;
            --border: #e2e8f0;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --warning: #f59e0b;
            --warning-bg: #fffbeb;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius: 12px;

        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Inter', system-ui, sans-serif;
        }

        /* Style Sidebar & Topbar (Diringkas untuk kerapihan) */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-main);
        }

        .brand-sub {
            font-size: 11px;
            color: var(--text-muted);
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
        }

        .nav-section {
            font-size: 10px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 8px;
            margin: 12px 0 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: var(--bg-panel);
            color: var(--text-main);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.15), rgba(99, 102, 241, 0.1));
            color: #38bdf8;
            border: 1px solid rgba(14, 165, 233, 0.2);
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }

        .user-card {
            background: var(--bg-panel);
            border-radius: 12px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .av-admin {
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            color: #fff;
        }

        .av-user {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
        }

        .u-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 99px;
        }

        .b-admin {
            background: rgba(14, 165, 233, 0.15);
            color: #38bdf8;
        }

        .b-user {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
        }

        /* Style Tombol Logout Merah Modern */
        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            margin-top: 15px;
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fecaca;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            width: 100%;
        }

        .logout-btn:hover {
            background: var(--danger);
            color: #ffffff;
            border-color: #dc2626;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
            transform: translateY(-1px);
        }

        .logout-btn svg {
            transition: transform 0.3s ease;
        }

        .logout-btn:hover svg {
            transform: translateX(3px);
        }

        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 900;
        }

        .url-pill {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #38bdf8;
        }

        .main-wrapper {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            min-height: calc(100vh - var(--topbar-h));
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
            padding: 28px 28px 20px;
        }

        .footer-bar {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 14px 28px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .breadcrumb-bar {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .breadcrumb-bar a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-bar a:hover {
            color: var(--primary);
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .page-sub {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Cards */
        .glass-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            border-radius: var(--radius);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-head {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #f8fafc;
        }

        .card-head h6 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .card-body-p {
            padding: 20px;
        }

        /* Buttons */
        .btn-primary-g {
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary-g:hover {
            background: var(--primary-hover);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .btn-act {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
        }

        .btn-act svg {
            width: 14px;
            height: 14px;
        }

        .btn-info-d {
            background: #f0f9ff;
            color: #0284c7;
            border-color: #bae6fd;
        }

        .btn-info-d:hover {
            background: #e0f2fe;
        }

        .btn-warn {
            background: var(--warning-bg);
            color: #d97706;
            border-color: #fde68a;
        }

        .btn-warn:hover {
            background: #fef3c7;
        }

        .btn-del {
            background: var(--danger-bg);
            color: var(--danger);
            border-color: #fecaca;
        }

        .btn-del:hover {
            background: #fee2e2;
        }

        /* Alerts */
        .alert-g {
            background: var(--success-bg);
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .alert-r {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .alert-y {
            background: var(--warning-bg);
            color: #d97706;
            border: 1px solid #fde68a;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        /* Forms */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            color: var(--text-main);
            background: #fff;
            transition: 0.2s;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin: -8px;
        }

        .col-md-6 {
            width: 50%;
            padding: 8px;
            box-sizing: border-box;
        }

        @media (max-width: 768px) {
            .col-md-6 {
                width: 100%;
            }
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text-main);
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        /* Tags */
        .tag {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }

        .tag-admin {
            background: #e0e7ff;
            color: #4f46e5;
        }

        .tag-user {
            background: #d1fae5;
            color: #059669;
        }

        .search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }


        .search-wrap .s-icon {
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-49%);
            pointer-events: none;
            display: flex;
            align-items: center;
            color: #64748b;
            z-index: 10;
        }


        .search-input {
            padding: 10px 16px 10px 42px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            background: #ffffff;
            width: 280px;
            outline: none;
            transition: all 0.2s;
        }

        /* Dashboard Stats */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-sm);
            transition: 0.2s;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .s-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .s-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .s-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-main);
            margin-top: 4px;
            line-height: 1;
        }

        /* News Grid (khusus berita.php) */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
            padding: 20px;
            background: #f8fafc;
        }

        .news-item {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px;
            display: flex;
            gap: 14px;
            transition: 0.2s;
            box-shadow: var(--shadow-sm);
        }

        .news-item:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .news-thumb {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
        }

        .no-thumb {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .news-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .news-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-exc {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0 0 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.5;
        }

        .news-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: auto;
            padding-bottom: 10px;
        }

        .meta-item {
            font-size: 11px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 500;
        }

        .news-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }
    </style>
</head>

<body>

    <div class="topbar">
        <div style="display:flex;gap:10px">
            <span style="font-size:13px;color:var(--text-muted)">Halo,</span>
            <strong style="font-size:14px"><?= htmlspecialchars($_SESSION['username']) ?></strong>
            <span class="u-badge <?= $_SESSION['level'] == 'admin' ? 'b-admin' : 'b-user' ?>">
                <?= strtoupper($_SESSION['level']) ?>
            </span>
        </div>
    </div>