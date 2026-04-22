
<?php
require_once '../../configuration/config.php';
requireLogin();
requireRole(['admin', 'operator']);

$user_name = $_SESSION['nama'];
$user_role = $_SESSION['role'];

// Filter tanggal
$tanggal_dari = $_GET['dari'] ?? date('Y-m-01'); // Awal bulan
$tanggal_sampai = $_GET['sampai'] ?? date('Y-m-d'); // Hari ini

// Laporan Hari Ini
$today = date('Y-m-d');
$total_pesanan_hari_ini = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal_pesan) = '$today'")['total'];

$pesanan_selesai_hari_ini = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai' AND DATE(tanggal_pesan) = '$today'")['total'];

$pendapatan_hari_ini = fetchOne("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE status = 'selesai' AND DATE(tanggal_pesan) = '$today'")['total'];

$pesanan_batal_hari_ini = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'dibatalkan' AND DATE(tanggal_pesan) = '$today'")['total'];

// Laporan Periode (berdasarkan filter)
$total_pesanan = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'")['total'];

$pesanan_selesai = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai' AND DATE(tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'")['total'];

$pesanan_diproses = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'diproses' AND DATE(tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'")['total'];

$pesanan_dibatalkan = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'dibatalkan' AND DATE(tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'")['total'];

$total_pendapatan = fetchOne("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE status = 'selesai' AND DATE(tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'")['total'];

// Laporan Per Produk
$laporan_produk = fetchAll("SELECT 
    pr.nama_produk,
    pr.satuan,
    COUNT(p.id) as jumlah_order,
    SUM(p.jumlah) as total_qty,
    COALESCE(SUM(CASE WHEN p.status = 'selesai' THEN p.total_harga ELSE 0 END), 0) as total_pendapatan
FROM pesanan p
JOIN produk pr ON p.id_produk = pr.id
WHERE DATE(p.tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
GROUP BY p.id_produk
ORDER BY total_pendapatan DESC");

// Laporan Per Status
$laporan_status = fetchAll("SELECT 
    status,
    COUNT(*) as jumlah,
    COALESCE(SUM(total_harga), 0) as total_nilai
FROM pesanan 
WHERE DATE(tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
GROUP BY status
ORDER BY FIELD(status, 'baru', 'diproses', 'selesai', 'dibatalkan')");

// Top Pelanggan
$top_pelanggan = fetchAll("SELECT 
    u.nama_lengkap,
    u.telepon,
    COUNT(p.id) as jumlah_order,
    COALESCE(SUM(CASE WHEN p.status = 'selesai' THEN p.total_harga ELSE 0 END), 0) as total_belanja
FROM pesanan p
JOIN users u ON p.id_user = u.id
WHERE DATE(p.tanggal_pesan) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'
GROUP BY p.id_user
ORDER BY total_belanja DESC
LIMIT 10");

// Laporan Stok
$laporan_stok = fetchAll("SELECT * FROM stok ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Deppit Air</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Additional Styles for Laporan */
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            gap: 15px;
            align-items: end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #666;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
        }

        .print-section {
            text-align: right;
            margin-bottom: 20px;
        }

        .btn-print {
            background: #2196F3;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print:hover {
            background: #1976D2;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #2196F3;
        }

        .summary-item h4 {
            color: #666;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .summary-item .value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        @media print {
            .sidebar, .filter-section, .menu-toggle, .btn-print, .print-section {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
            }
            .card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-tint"></i>
            <h2>Depot Air</h2>
        </div>
        <ul class="menu">
            <li><a href="../admin/dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="../admin/pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
            <li><a href="../admin/stock.php"><i class="fas fa-boxes"></i> Stok & Depot</a></li>
            <li><a href="../admin/laporan.php" class="active"><i class="fas fa-chart-bar"></i> Laporan</a></li>
            <li>
                <a href="../../configuration/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content" id="mainContent">
        <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div id="laporan" class="page">
            <div class="header">
                <h1>Laporan Operasional</h1>
                <div><?= date('d F Y') ?></div>
            </div>

            <!-- Filter Periode -->
            <div class="filter-section">
                <h3 style="margin-bottom: 15px;"><i class="fas fa-filter"></i> Filter Periode Laporan</h3>
                <form method="GET" class="filter-form">
                    <div class="form-group">
                        <label>Dari Tanggal</label>
                        <input type="date" name="dari" value="<?= $tanggal_dari ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="sampai" value="<?= $tanggal_sampai ?>" required>
                    </div>
                    <button type="submit" class="btn primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="laporan.php" class="btn success">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </form>
            </div>

            <!-- Print Button -->
            <div class="print-section">
                <button onclick="window.print()" class="btn-print">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>

            <!-- Laporan Hari Ini -->
            <div class="card">
                <h2><i class="fas fa-calendar-day"></i> Laporan Operasional Hari Ini (<?= date('d F Y') ?>)</h2>
                <div class="stats-grid">
                    <div class="stat-card blue">
                        <div class="stat-info">
                            <h3>Total Pesanan</h3>
                            <div class="number"><?= $total_pesanan_hari_ini ?></div>
                        </div>
                        <i class="fas fa-shopping-cart stat-icon"></i>
                    </div>
                    <div class="stat-card green">
                        <div class="stat-info">
                            <h3>Pesanan Selesai</h3>
                            <div class="number"><?= $pesanan_selesai_hari_ini ?></div>
                        </div>
                        <i class="fas fa-check-circle stat-icon"></i>
                    </div>
                    <div class="stat-card orange">
                        <div class="stat-info">
                            <h3>Pendapatan Hari Ini</h3>
                            <div class="number" style="font-size: 20px;">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?></div>
                        </div>
                        <i class="fas fa-money-bill-wave stat-icon"></i>
                    </div>
                    <div class="stat-card red">
                        <div class="stat-info">
                            <h3>Pesanan Dibatalkan</h3>
                            <div class="number"><?= $pesanan_batal_hari_ini ?></div>
                        </div>
                        <i class="fas fa-times-circle stat-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Laporan Periode -->
            <div class="card">
                <h2><i class="fas fa-calendar-alt"></i> Laporan Periode: <?= date('d M Y', strtotime($tanggal_dari)) ?> - <?= date('d M Y', strtotime($tanggal_sampai)) ?></h2>
                
                <div class="summary-grid">
                    <div class="summary-item">
                        <h4>Total Pesanan</h4>
                        <div class="value"><?= $total_pesanan ?></div>
                    </div>
                    <div class="summary-item">
                        <h4>Selesai</h4>
                        <div class="value" style="color: #4CAF50;"><?= $pesanan_selesai ?></div>
                    </div>
                    <div class="summary-item">
                        <h4>Diproses</h4>
                        <div class="value" style="color: #FF9800;"><?= $pesanan_diproses ?></div>
                    </div>
                    <div class="summary-item">
                        <h4>Dibatalkan</h4>
                        <div class="value" style="color: #f44336;"><?= $pesanan_dibatalkan ?></div>
                    </div>
                    <div class="summary-item" style="border-left-color: #4CAF50;">
                        <h4>Total Pendapatan</h4>
                        <div class="value" style="color: #4CAF50; font-size: 20px;">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>

           
    </main>

    <script src="../../assets/js/script.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('mobile-visible');
        }
    </script>
</body>

</html>