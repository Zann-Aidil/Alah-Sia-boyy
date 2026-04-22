<?php
require_once '../configuration/config.php';
requireLogin();
requireRole(['pelanggan']);

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['nama'];
$user_alamat = $_SESSION['alamat'] ?? '';
$user_telepon = $_SESSION['telepon'] ?? '';

$success = '';
$error = '';

// Get produk
$produk_list = fetchAll("SELECT id, nama_produk, harga, satuan, deskripsi FROM produk ORDER BY nama_produk");

if (empty($produk_list)) {
    $error = "Belum ada produk tersedia. Hubungi admin.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = (int)$_POST['id_produk'];
    $jumlah = (int)$_POST['jumlah'];
    $alamat = escape($_POST['alamat']);
    $metode_pembayaran = escape($_POST['metode_pembayaran']);
    $catatan = escape($_POST['catatan'] ?? '');
    
    // Validasi
    if ($jumlah < 1) {
        $error = "Jumlah pesanan minimal 1!";
    } elseif (empty($alamat)) {
        $error = "Alamat pengiriman harus diisi!";
    } else {
        // Hitung total
        $produk = fetchOne("SELECT harga, nama_produk FROM produk WHERE id = $id_produk");
        
        if (!$produk) {
            $error = "Produk tidak ditemukan!";
        } else {
            $total = $produk['harga'] * $jumlah;
            
            // Cek atau buat data pelanggan
            $pelanggan = fetchOne("SELECT id FROM pelanggan WHERE telepon = '$user_telepon'");
            
            if (!$pelanggan) {
                // Buat pelanggan baru
                $sql_pelanggan = "INSERT INTO pelanggan (nama, telepon, email, alamat) 
                                  VALUES ('$user_name', '$user_telepon', '{$_SESSION['email']}', '$alamat')";
                query($sql_pelanggan);
                $id_pelanggan = $conn->insert_id;
            } else {
                $id_pelanggan = $pelanggan['id'];
            }
            
            // Insert pesanan
            $sql = "INSERT INTO pesanan (id_pelanggan, id_produk, jumlah, total_harga, alamat_pengiriman, catatan, status, tanggal_pesan)
                    VALUES ($id_pelanggan, $id_produk, $jumlah, $total, '$alamat', '$catatan', 'baru', NOW())";
            
            if (query($sql)) {
                $pesanan_id = $conn->insert_id;
                $nomor_pesanan = "PS" . str_pad($pesanan_id, 4, '0', STR_PAD_LEFT);
                $success = "Pesanan berhasil dibuat! Nomor pesanan: <strong>#$nomor_pesanan</strong>";
                
                // Reset form
                $_POST = array();
            } else {
                $error = "Terjadi kesalahan. Silakan coba lagi.";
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
    <title>Pemesanan - Deppit Air</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        .header {
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-menu {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .nav-menu a:hover, .nav-menu a.active {
            background: rgba(255,255,255,0.2);
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .page-header h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #666;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert i {
            font-size: 20px;
            margin-top: 2px;
        }

        .alert a {
            color: inherit;
            font-weight: bold;
            text-decoration: underline;
        }

        .order-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 15px;
        }

        .form-group label .required {
            color: #f44336;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group .help-text {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        .payment-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .payment-option {
            position: relative;
        }

        .payment-option input[type="radio"] {
            display: none;
        }

        .payment-option label {
            display: block;
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: normal;
        }

        .payment-option label:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .payment-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: #f0f3ff;
            font-weight: 600;
        }

        .payment-option label i {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 10px;
            display: block;
        }

        .order-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid #dee2e6;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #dee2e6;
            font-size: 16px;
        }

        .summary-item:last-child {
            border-bottom: none;
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .summary-item span:first-child {
            color: #666;
        }

        .summary-item:last-child span:first-child {
            color: #333;
        }

        .btn-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: translateX(-3px);
        }

        .product-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }


         .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: white;
            color: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .order-form {
                padding: 25px;
            }

            .payment-options {
                grid-template-columns: 1fr;
            }
            
            .nav-menu {
                display: none;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-tint"></i>
                <span>Depot Air</span>
            </div>
            <nav class="nav-menu">
                <a href="homepage.php"><i class="fas fa-home"></i> Beranda</a>
                <a href="pesanan.php" class="active"><i class="fas fa-shopping-cart"></i> Pesan</a>
                <a href="status_pesanan.php"><i class="fas fa-list"></i> Status Pesanan</a>
                <div class="user-info">
                    <div class="user-avatar"><?= substr($user_name, 0, 1) ?></div>
                    <span><?= $user_name ?></span>
                    <a href="../configuration/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <a href="homepage.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="page-header">
            <h1><i class="fas fa-shopping-cart"></i> Formulir Pemesanan</h1>
            <p>Lengkapi form di bawah ini untuk memesan air</p>
        </div>

        <?php if ($success): ?>
        <div class="alert success">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Berhasil!</strong><br>
                <?= $success ?><br>
                <a href="status_pesanan.php">Lihat status pesanan →</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Error:</strong> <?= $error ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($produk_list)): ?>
        <form method="POST" class="order-form" id="orderForm">
            <div class="form-group">
                <label>Pilih Produk <span class="required">*</span></label>
                <select name="id_produk" id="produk" onchange="hitungTotal(); updateProdukInfo()" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($produk_list as $p): ?>
                    <option value="<?= $p['id'] ?>" 
                            data-harga="<?= $p['harga'] ?>" 
                            data-nama="<?= htmlspecialchars($p['nama_produk']) ?>">
                        <?= $p['nama_produk'] ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <div class="product-info" id="productInfo" style="display:none;">
                    <i class="fas fa-info-circle"></i> <span id="productDetail"></span>
                </div>
            </div>

            <div class="form-group">
                <label>Jumlah <span class="required">*</span></label>
                <input type="number" name="jumlah" id="jumlah" value="1" min="1" max="100" onchange="hitungTotal()" required>
                <div class="help-text">Minimal pemesanan 1 unit</div>
            </div>

            <div class="form-group">
                <label>Alamat Pengiriman <span class="required">*</span></label>
                <textarea name="alamat" required placeholder="Masukkan alamat lengkap pengiriman..."><?= htmlspecialchars($user_alamat) ?></textarea>
                <div class="help-text">Pastikan alamat lengkap dan jelas</div>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran <span class="required">*</span></label>
                <div class="payment-options">
                    <div class="payment-option">
                        <input type="radio" name="metode_pembayaran" value="tunai" id="tunai" checked>
                        <label for="tunai">
                            <i class="fas fa-money-bill-wave"></i>
                            Tunai
                        </label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="metode_pembayaran" value="transfer" id="transfer">
                        <label for="transfer">
                            <i class="fas fa-university"></i>
                            Transfer
                        </label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="metode_pembayaran" value="ewallet" id="ewallet">
                        <label for="ewallet">
                            <i class="fas fa-wallet"></i>
                            E-Wallet
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Catatan (Opsional)</label>
                <textarea name="catatan" placeholder="Contoh: Tolong antar jam 2 siang, atau permintaan khusus lainnya..."></textarea>
            </div>

            <div class="order-summary">
                <div class="summary-item">
                    <span>Produk:</span>
                    <span id="produkName">-</span>
                </div>
                <div class="summary-item">
                    <span>Jumlah:</span>
                    <span id="jumlahDisplay">1 unit</span>
                </div>
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span id="subtotal">Rp 0</span>
                </div>
                <div class="summary-item">
                    <span>TOTAL BAYAR:</span>
                    <span id="total">Rp 0</span>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="fas fa-paper-plane"></i> Kirim Pesanan
            </button>
        </form>
        <?php endif; ?>
    </div>

    <script>
        function hitungTotal() {
            const select = document.getElementById('produk');
            const selectedOption = select.options[select.selectedIndex];
            
            if (!selectedOption.value) {
                document.getElementById('subtotal').textContent = 'Rp 0';
                document.getElementById('total').textContent = 'Rp 0';
                document.getElementById('produkName').textContent = '-';
                document.getElementById('jumlahDisplay').textContent = '0 unit';
                return;
            }
            
            const harga = parseInt(selectedOption.dataset.harga);
            const nama = selectedOption.dataset.nama;
            const jumlah = parseInt(document.getElementById('jumlah').value);
            const total = harga * jumlah;
            
            document.getElementById('produkName').textContent = nama;
            document.getElementById('jumlahDisplay').textContent = jumlah + ' unit';
            document.getElementById('subtotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
        
        function updateProdukInfo() {
            const select = document.getElementById('produk');
            const selectedOption = select.options[select.selectedIndex];
            const info = document.getElementById('productInfo');
            const detail = document.getElementById('productDetail');
            
            if (selectedOption.value) {
                const harga = parseInt(selectedOption.dataset.harga);
                detail.textContent = `Harga: Rp ${harga.toLocaleString('id-ID')} per unit`;
                info.style.display = 'block';
            } else {
                info.style.display = 'none';
            }
        }

        // Form validation
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            const produk = document.getElementById('produk').value;
            const jumlah = parseInt(document.getElementById('jumlah').value);
            const alamat = document.querySelector('textarea[name="alamat"]').value.trim();
            
            if (!produk) {
                e.preventDefault();
                alert('Silakan pilih produk terlebih dahulu!');
                return false;
            }
            
            if (jumlah < 1) {
                e.preventDefault();
                alert('Jumlah pesanan minimal 1!');
                return false;
            }
            
            if (!alamat) {
                e.preventDefault();
                alert('Alamat pengiriman harus diisi!');
                return false;
            }
            
            // Konfirmasi sebelum submit
            const konfirmasi = confirm('Apakah Anda yakin ingin mengirim pesanan ini?');
            if (!konfirmasi) {
                e.preventDefault();
                return false;
            }
            
            // Disable button saat submit
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        });

        // Initialize on load
        window.onload = function() {
            hitungTotal();
            updateProdukInfo();
        };
    </script>
</body>
</html>
