<?php
require_once '../configuration/config.php';
requireLogin();
requireRole(['pelanggan']);

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['nama'];
$user_telepon = $_SESSION['telepon'] ?? '';

// Get id_pelanggan dari user
$pelanggan = fetchOne("SELECT id FROM pelanggan WHERE telepon = '$user_telepon'");
$id_pelanggan = $pelanggan['id'] ?? null;

// Get pesanan user
$pesanan = [];
if ($id_pelanggan) {
    $pesanan = fetchAll("SELECT p.*, pr.nama_produk, pr.harga, pr.satuan
                         FROM pesanan p
                         JOIN produk pr ON p.id_produk = pr.id
                         WHERE p.id_pelanggan = $id_pelanggan
                         ORDER BY p.tanggal_pesan DESC");
}

// Statistik pesanan
$stats = [
    'total' => 0,
    'baru' => 0,
    'diproses' => 0,
    'selesai' => 0,
    'dibatalkan' => 0
];

if ($id_pelanggan) {
    $stats['total'] = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan")['total'];
    $stats['baru'] = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'baru'")['total'];
    $stats['diproses'] = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'diproses'")['total'];
    $stats['selesai'] = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'selesai'")['total'];
    $stats['dibatalkan'] = fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'dibatalkan'")['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - Deppit Air</title>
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
            max-width: 1200px;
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

        /* Statistik Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-card.total .stat-icon { background: #667eea; }
        .stat-card.baru .stat-icon { background: #1976d2; }
        .stat-card.diproses .stat-icon { background: #f57c00; }
        .stat-card.selesai .stat-icon { background: #388e3c; }
        .stat-card.dibatalkan .stat-icon { background: #d32f2f; }

        .stat-info h3 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
            font-size: 14px;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 10px 20px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .filter-tab:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .filter-tab.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .order-list {
            display: grid;
            gap: 20px;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .order-id {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .order-date {
            color: #666;
            font-size: 14px;
        }

        .badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge.baru {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge.diproses {
            background: #fff3e0;
            color: #f57c00;
        }

        .badge.selesai {
            background: #e8f5e9;
            color: #388e3c;
        }

        .badge.dibatalkan {
            background: #ffebee;
            color: #d32f2f;
        }

        .order-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .order-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .info-item {
            display: flex;
            gap: 10px;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            min-width: 120px;
        }

        .info-value {
            color: #333;
        }

        .order-total {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            text-align: right;
        }

        .empty-state {
            background: white;
            padding: 60px 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .empty-state i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #666;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
            box-shadow: 0 5px 20px rgba(220, 53, 69, 0.4);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 14px;
        }

        .timeline {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .timeline-item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .timeline-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .timeline-icon.inactive {
            background: #e0e0e0;
            color: #999;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .timeline-time {
            color: #999;
            font-size: 13px;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 9999;
            animation: slideInRight 0.3s ease-out;
            max-width: 400px;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }

        .notification.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .notification.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .notification i {
            font-size: 20px;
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
            .order-body {
                grid-template-columns: 1fr;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .order-total {
                text-align: left;
            }

            .nav-menu {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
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
                <a href="pesanan.php"><i class="fas fa-shopping-cart"></i> Pesan</a>
                <a href="status_pesanan.php" class="active"><i class="fas fa-list"></i> Status Pesanan</a>
                <div class="user-info">
                    <div class="user-avatar"><?= substr($user_name, 0, 1) ?></div>
                    <span><?= $user_name ?></span>
                    <a href="../configuration/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-list-alt"></i> Status Pesanan</h1>
            <p>Lihat riwayat dan status pesanan Anda</p>
        </div>

        <!-- Statistik Cards -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $stats['total'] ?></h3>
                    <p>Total Pesanan</p>
                </div>
            </div>

            <div class="stat-card baru">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $stats['baru'] ?></h3>
                    <p>Pesanan Baru</p>
                </div>
            </div>

            <div class="stat-card diproses">
                <div class="stat-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $stats['diproses'] ?></h3>
                    <p>Diproses</p>
                </div>
            </div>

            <div class="stat-card selesai">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $stats['selesai'] ?></h3>
                    <p>Selesai</p>
                </div>
            </div>

            <div class="stat-card dibatalkan">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $stats['dibatalkan'] ?></h3>
                    <p>Dibatalkan</p>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <div class="filter-tab active" onclick="filterOrders('all')">
                <i class="fas fa-list"></i> Semua (<?= $stats['total'] ?>)
            </div>
            <div class="filter-tab" onclick="filterOrders('baru')">
                <i class="fas fa-clock"></i> Baru (<?= $stats['baru'] ?>)
            </div>
            <div class="filter-tab" onclick="filterOrders('diproses')">
                <i class="fas fa-cog"></i> Diproses (<?= $stats['diproses'] ?>)
            </div>
            <div class="filter-tab" onclick="filterOrders('selesai')">
                <i class="fas fa-check"></i> Selesai (<?= $stats['selesai'] ?>)
            </div>
            <div class="filter-tab" onclick="filterOrders('dibatalkan')">
                <i class="fas fa-times"></i> Dibatalkan (<?= $stats['dibatalkan'] ?>)
            </div>
        </div>

        <?php if (empty($pesanan)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>Belum Ada Pesanan</h3>
            <p>Anda belum melakukan pemesanan apapun</p>
            <a href="pesanan.php" class="btn">
                <i class="fas fa-plus"></i> Buat Pesanan
            </a>
        </div>
        <?php else: ?>
        <div class="order-list" id="orderList">
            <?php foreach ($pesanan as $order): ?>
            <div class="order-card" data-status="<?= $order['status'] ?>">
                <div class="order-header">
                    <div>
                        <div class="order-id">#PS<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></div>
                        <div class="order-date">
                            <i class="far fa-calendar"></i>
                            <?= date('d M Y, H:i', strtotime($order['tanggal_pesan'])) ?>
                        </div>
                    </div>
                    <span class="badge <?= $order['status'] ?>">
                        <?php
                        $status_label = [
                            'baru' => 'Pesanan Baru',
                            'diproses' => 'Sedang Diproses',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan'
                        ];
                        echo $status_label[$order['status']] ?? ucfirst($order['status']);
                        ?>
                    </span>
                </div>

                <div class="order-body">
                    <div class="order-info">
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-box"></i> Produk:</span>
                            <span class="info-value"><?= $order['nama_produk'] ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-list-ol"></i> Jumlah:</span>
                            <span class="info-value"><?= $order['jumlah'] ?> <?= $order['satuan'] ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-map-marker-alt"></i> Alamat:</span>
                            <span class="info-value"><?= htmlspecialchars($order['alamat_pengiriman']) ?></span>
                        </div>
                        <?php if ($order['catatan']): ?>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-sticky-note"></i> Catatan:</span>
                            <span class="info-value"><?= htmlspecialchars($order['catatan']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="order-total">
                            Rp <?= number_format($order['total_harga'], 0, ',', '.') ?>
                        </div>
                        <?php if ($order['status'] == 'baru'): ?>
                        <button class="btn btn-danger btn-sm" onclick="cancelOrder(<?= $order['id'] ?>)" style="margin-top: 10px;">
                            <i class="fas fa-times"></i> Batalkan Pesanan
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Pesanan Dibuat</div>
                            <div class="timeline-time"><?= date('d M Y, H:i', strtotime($order['tanggal_pesan'])) ?></div>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-icon <?= in_array($order['status'], ['diproses', 'selesai']) ? '' : 'inactive' ?>">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Pesanan Diproses</div>
                            <div class="timeline-time">
                                <?= in_array($order['status'], ['diproses', 'selesai']) ? 'Sedang dalam pengiriman' : 'Menunggu diproses' ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($order['status'] == 'selesai' && $order['tanggal_selesai']): ?>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Pesanan Selesai</div>
                            <div class="timeline-time"><?= date('d M Y, H:i', strtotime($order['tanggal_selesai'])) ?></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($order['status'] == 'dibatalkan'): ?>
                    <div class="timeline-item">
                        <div class="timeline-icon" style="background: #dc3545;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Pesanan Dibatalkan</div>
                            <div class="timeline-time">Pesanan ini telah dibatalkan</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Filter orders by status
        function filterOrders(status) {
            const cards = document.querySelectorAll('.order-card');
            const tabs = document.querySelectorAll('.filter-tab');
            
            // Update active tab
            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.closest('.filter-tab').classList.add('active');
            
            // Show/hide cards
            let visibleCount = 0;
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show empty state if no results
            const orderList = document.getElementById('orderList');
            const existingEmpty = document.querySelector('.empty-filter');
            
            if (visibleCount === 0 && !existingEmpty) {
                const emptyDiv = document.createElement('div');
                emptyDiv.className = 'empty-state empty-filter';
                emptyDiv.innerHTML = `
                    <i class="fas fa-inbox"></i>
                    <h3>Tidak Ada Pesanan</h3>
                    <p>Tidak ada pesanan dengan status ${status === 'all' ? 'apapun' : status}</p>
                `;
                orderList.appendChild(emptyDiv);
            } else if (visibleCount > 0 && existingEmpty) {
                existingEmpty.remove();
            }
        }

        // Cancel order with live update
        function cancelOrder(id) {
            if (!confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
                return;
            }
            
            // Show loading
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membatalkan...';
            
            fetch('pesanan_api.php?action=cancel', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update card status
                    const card = btn.closest('.order-card');
                    const badge = card.querySelector('.badge');
                    const timeline = card.querySelector('.timeline');
                    
                    // Update badge
                    badge.className = 'badge dibatalkan';
                    badge.textContent = 'Dibatalkan';
                    
                    // Update card data-status
                    card.dataset.status = 'dibatalkan';
                    
                    // Remove cancel button
                    btn.remove();
                    
                    // Add canceled timeline
                    const cancelTimeline = document.createElement('div');
                    cancelTimeline.className = 'timeline-item';
                    cancelTimeline.innerHTML = `
                        <div class="timeline-icon" style="background: #dc3545;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Pesanan Dibatalkan</div>
                            <div class="timeline-time">Baru saja</div>
                        </div>
                    `;
                    timeline.appendChild(cancelTimeline);
                    
                    // Update statistics
                    updateStatistics('cancel');
                    
                    // Show success message
                    showNotification('Pesanan berhasil dibatalkan!', 'success');
                } else {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    showNotification('Gagal membatalkan pesanan: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.disabled = false;
                btn.innerHTML = originalText;
                showNotification('Terjadi kesalahan saat membatalkan pesanan', 'error');
            });
        }

        // Update statistics after cancel
        function updateStatistics(action) {
            if (action === 'cancel') {
                // Update Baru (kurang 1)
                const baruCard = document.querySelector('.stat-card.baru h3');
                const baruCount = parseInt(baruCard.textContent);
                baruCard.textContent = Math.max(0, baruCount - 1);
                
                // Update Dibatalkan (tambah 1)
                const dibatalkanCard = document.querySelector('.stat-card.dibatalkan h3');
                if (dibatalkanCard) {
                    const dibatalkanCount = parseInt(dibatalkanCard.textContent);
                    dibatalkanCard.textContent = dibatalkanCount + 1;
                }
                
                // Update filter tabs
                const baruTab = document.querySelector('.filter-tab:nth-child(2)');
                if (baruTab) {
                    baruTab.innerHTML = `<i class="fas fa-clock"></i> Baru (${Math.max(0, baruCount - 1)})`;
                }
                
                const dibatalkanTab = document.querySelector('.filter-tab:nth-child(5)');
                if (dibatalkanTab) {
                    const currentCount = parseInt(dibatalkanTab.textContent.match(/\d+/)[0]);
                    dibatalkanTab.innerHTML = `<i class="fas fa-times"></i> Dibatalkan (${currentCount + 1})`;
                }
            }
        }

        // Show notification
        function showNotification(message, type) {
            // Remove existing notification
            const existing = document.querySelector('.notification');
            if (existing) existing.remove();
            
            // Create notification
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            
            // Add to body
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>
