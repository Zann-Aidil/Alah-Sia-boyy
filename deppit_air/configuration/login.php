<?php
require_once 'config.php';

// Jika sudah login, redirect ke halaman sesuai role


$error = '';

// Cek error dari URL parameter
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid':
            $error = 'Username atau password salah!';
            break;
        case 'inactive':
            $error = 'Akun Anda tidak aktif!';
            break;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    $user = fetchOne("SELECT * FROM users WHERE username = '$username'");
    
    if ($user) {
        if ($user['status'] != 'active') {
            // Redirect dengan error inactive
            header('Location: login.php?error=inactive');
            exit;
        }
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['telepon'] = $user['telepon'];
            $_SESSION['alamat'] = $user['alamat'];
            
            query("UPDATE users SET last_login = NOW() WHERE id = " . $user['id']);
            
            if ($remember) {
                setcookie('remember_user', $username, time() + (86400 * 30), "/");
            } else {
                // Hapus cookie jika tidak dicentang
                if (isset($_COOKIE['remember_user'])) {
                    setcookie('remember_user', '', time() - 3600, "/");
                }
            }
            
            // Redirect berdasarkan role
            if ($user['role'] == 'pelanggan') {
                header('Location: ../user/homepage.php');
            } else {
                // admin, manager, operator, driver
                header('Location: ../views/admin/dashboard.php'); // ✅ DIPERBAIKI
            }
            exit;
        }
    }
    
    header('Location: login.php?error=invalid');
    exit;
}

$remembered_user = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Depot Air</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/login.css">
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <i class="fas fa-tint"></i>
            <h1>Depot Air</h1>
            <p>Platform Jual Beli Air Bersih</p>
        </div>

        <?php if ($error): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $error ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert success">
                <i class="fas fa-check-circle"></i>
                <span>Registrasi berhasil! Silakan login.</span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['logout'])): ?>
            <div class="alert success">
                <i class="fas fa-check-circle"></i>
                <span>Anda telah logout.</span>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" value="<?= htmlspecialchars($remembered_user) ?>" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="remember" id="remember" <?= $remembered_user ? 'checked' : '' ?>>
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="divider">
            <span>atau</span>
        </div>

        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </div>
    </div>
</body>

</html>
