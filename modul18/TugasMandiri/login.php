<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0b1120;
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 50%, #8b5cf6 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            top: -100px; left: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            bottom: -80px; right: -80px;
        }
        .left-content { position: relative; z-index: 1; text-align: center; color: #fff; }
        .left-icon { font-size: 72px; margin-bottom: 20px; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.2)); }
        .left-content h1 { font-size: 32px; font-weight: 800; margin-bottom: 12px; }
        .left-content p { font-size: 15px; opacity: 0.85; line-height: 1.7; max-width: 320px; }
        .feature-list { margin-top: 32px; text-align: left; }
        .feature-item {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 14px; font-size: 14px; opacity: 0.9;
        }
        .feature-dot {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 16px;
        }

        /* RIGHT PANEL */
        .right-panel {
            width: 440px;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 48px;
        }
        .login-box { width: 100%; }
        .login-box h2 { font-size: 26px; font-weight: 800; color: #f1f5f9; margin-bottom: 4px; }
        .login-box .sub { font-size: 14px; color: #64748b; margin-bottom: 32px; }

        .form-label { font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            font-size: 18px; color: #475569; pointer-events: none;
        }
        .form-control {
            background: #1e293b !important;
            border: 1.5px solid #334155 !important;
            color: #f1f5f9 !important;
            border-radius: 10px !important;
            padding: 11px 14px 11px 42px !important;
            font-size: 14px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            transition: border-color 0.2s, box-shadow 0.2s !important;
        }
        .form-control:focus {
            border-color: #0ea5e9 !important;
            box-shadow: 0 0 0 3px rgba(14,165,233,0.15) !important;
            outline: none !important;
        }
        .form-control::placeholder { color: #475569 !important; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            border: none;
            color: #fff;
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.15s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-login:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; }
        .divider hr { flex: 1; border-color: #1e293b; }
        .divider span { font-size: 12px; color: #475569; }

        .alert-custom {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
            border: none;
        }
        .alert-err { background: rgba(239,68,68,0.15); color: #fca5a5; }
        .alert-ok  { background: rgba(34,197,94,0.15); color: #86efac; }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #64748b;
            margin-top: 20px;
        }
        .register-link a { color: #0ea5e9; font-weight: 600; text-decoration: none; }
        .register-link a:hover { color: #38bdf8; }

        .demo-card {
            background: rgba(14,165,233,0.08);
            border: 1px solid rgba(14,165,233,0.2);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #7dd3fc;
            margin-top: 16px;
            line-height: 1.8;
        }
        .demo-card strong { color: #38bdf8; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 32px 24px; }
        }
    </style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="left-panel">
    <div class="left-content">
        <div class="left-icon">📰</div>
        <h1>Portal Berita</h1>
        <p>Platform manajemen berita modern dengan sistem autentikasi berlevel.</p>
        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-dot">🛡️</div>
                <span>Autentikasi Session PHP yang aman</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot">👑</div>
                <span>Level Admin — akses penuh CRUD</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot">👤</div>
                <span>Level User — baca & detail berita</span>
            </div>
        </div>
    </div>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">
    <div class="login-box">
        <h2>Selamat Datang 👋</h2>
        <p class="sub">Masuk ke akun Anda untuk melanjutkan</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert-custom alert-err">❌ Username atau password salah!</div>
        <?php endif; ?>

        <?php if (isset($_GET['logout'])): ?>
            <div class="alert-custom alert-ok">✅ Anda berhasil logout.</div>
        <?php endif; ?>

        <form method="POST" action="proses_login.php">
            <div class="mb-3">
                <label class="form-label">USERNAME</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">PASSWORD</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-login">
                🚀 &nbsp;Masuk Sekarang
            </button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>