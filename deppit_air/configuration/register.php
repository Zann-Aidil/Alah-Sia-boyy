<?php
require_once 'config.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_lengkap = escape($_POST['nama_lengkap']);
    $username     = escape($_POST['username']);
    $email        = escape($_POST['email']);
    $telepon      = escape($_POST['telepon']);
    $alamat       = escape($_POST['alamat'] ?? '');
    $password     = $_POST['password'];
    $confirm      = $_POST['confirm_password'];

    // Validasi password minimal 6 karakter
    if (strlen($password) < 5) {
        $error = "Password minimal 6 karakter!";
    } 
    // Validasi password sama dengan konfirmasi
    elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak sama!";
    } 
    else {
        // Cek username sudah ada atau belum
        $checkUser = fetchOne("SELECT id FROM users WHERE username='$username'");
        if ($checkUser) {
            $error = "Username sudah digunakan!";
        } else {

            // Cek email sudah ada atau belum
            $checkEmail = fetchOne("SELECT id FROM users WHERE email='$email'");
            if ($checkEmail) {
                $error = "Email sudah terdaftar!";
            } else {

                // Hash password sebelum disimpan
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // INSERT ke database dengan password yang sudah di-hash
                $sql = "INSERT INTO users (username, password, nama_lengkap, email, telepon, alamat, role, status)
                        VALUES (
                            '$username',
                            '$hashed_password',
                            '$nama_lengkap',
                            '$email',
                            '$telepon',
                            '$alamat',
                            'pelanggan',
                            'active'
                        )";

                if (query($sql)) {
                    // Redirect ke login dengan pesan sukses
                    header("Location: login.php?registered=1");
                    exit;
                } else {
                    $error = "Terjadi kesalahan, data gagal disimpan.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Deppit Air</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/register.css">
</head>

<body>
     <div class="register-container">
        <div class="logo">
            <i class="fas fa-tint"></i>
            <h1>Depot Air</h1>
            <p>Daftar Akun Baru</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $error ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required 
                           value="<?= isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : '' ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Username <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" name="username" placeholder="Username" required 
                               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email" required 
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Nomor Telepon <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fas fa-phone"></i>
                    <input type="tel" name="telepon" placeholder="08xxxxxxxxxx" required 
                           value="<?= isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <div class="input-group">
                    
                    <textarea name="alamat" placeholder="Alamat lengkap (opsional)" rows="2"><?= isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : '' ?></textarea>
                </div>
            </div>
            
            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" 
                           required minlength="6" onkeyup="checkPasswordStrength()">
                </div>
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Konfirmasi Password <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Ulangi password" 
                           required minlength="5">
                </div>
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>
        
        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
    
    <script>
        // Password strength checker
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBar');
            
            let strength = 0;
            if (password.length >= 5) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            strengthBar.className = 'password-strength-bar';
            if (strength === 0) {
                strengthBar.style.width = '0';
            } else if (strength <= 2) {
                strengthBar.classList.add('weak');
                strengthBar.style.width = '33%';
            } else if (strength === 3) {
                strengthBar.classList.add('medium');
                strengthBar.style.width = '66%';
            } else {
                strengthBar.classList.add('strong');
                strengthBar.style.width = '100%';
            }
        }

        // Validasi password match sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirm = document.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak sama!');
                return false;
            }
            
            if (password.length < 5) {
                e.preventDefault();
                alert('Password minimal 5 karakter!');
                return false;
            }
        });
    </script>
</body>

</html>
