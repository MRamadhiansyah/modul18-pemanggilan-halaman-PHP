<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
        .register-header {
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            border-radius: 16px 16px 0 0;
            padding: 28px;
            text-align: center;
        }
        .form-control:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,0.15); }
        .btn-register {background: linear-gradient(135deg, #0ea5e9, #6366f1);; border: none; padding: 10px; font-weight: 600; }
        .btn-register:hover { background: linear-gradient(135deg, #047857, #065f46); transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-sm-10">
            <div class="card register-card">
                <div class="register-header text-white">
                    <h4 class="mb-1 fw-bold">Daftar Akun</h4>
                    <small class="opacity-75">Akun baru otomatis sebagai Level User</small>
                </div>
                <div class="card-body p-4">

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger py-2 small">❌ Username sudah digunakan!</div>
                    <?php endif; ?>

                    <?php if (isset($_GET['sukses'])): ?>
                        <div class="alert alert-success py-2 small">
                            ✅ Register berhasil! Silakan <a href="login.php">login</a>.
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="proses_register.php">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Username</label>
                            <div class="input-group">
                                <span class="input-group-text">👤</span>
                                <input type="text" name="username" class="form-control" placeholder="Buat username" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">🔒</span>
                                <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                            </div>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" name="submit" class="btn btn-success btn-register">
                                Daftar Sekarang
                            </button>
                        </div>
                    </form>

                    <div class="alert alert-warning py-2 small mb-0">
                        ⚠️ Akun baru otomatis terdaftar sebagai <strong>user</strong>.<br>
                        Untuk level admin, ubah via phpMyAdmin.
                    </div>

                    <hr class="my-3">
                    <p class="text-center mb-0 small">
                        Sudah punya akun? <a href="login.php" class="text-primary fw-semibold">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>