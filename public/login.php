<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $s = $koneksi->prepare('SELECT id,username,password,nama,role FROM tb_user WHERE username=? LIMIT 1');
        $s->bind_param('s', $username);
        $s->execute();
        $akun = $s->get_result()->fetch_assoc();
        $s->close();

        if ($akun && password_verify($password, $akun['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$akun['id'];
            $_SESSION['username'] = $akun['username'];
            $_SESSION['nama'] = $akun['nama'];
            $_SESSION['role'] = $akun['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Keuangan Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh">
    <div class="container" style="max-width:420px">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="text-center mb-3">Login Keuangan Pribadi</h4>
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2"><?= bersihkan($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input name="username" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>
                <hr>
                <small class="text-muted">
                    Demo Admin: admin / admin123<br>
                    Demo User: user / user123
                </small>
            </div>
        </div>
    </div>
</body>
</html>
