<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deppit Air - Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <i class="fas fa-tint"></i>
                <h2>Depot Air</h2>
            </div>
            <ul class="menu">
                <li><a href="../admin/dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="../admin/pesanan.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
                <li><a href="../admin/stock.php"><i class="fas fa-boxes"></i> Stok & Depot</a></li>
                <li><a href="../admin/laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                <li>
                    <a href="../../configuration/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>

            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content" id="mainContent">
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Dashboard Page -->
            <div id="dashboard" class="page">
                <div class="header">
                    <h1>Dashboard</h1>
                    <div id="currentDate">Loading...</div>
                </div>

                <!-- Alerts -->
                <div id="alertContainer">
                    <!-- Alert akan di-load dari JavaScript -->
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card blue">
                        <div class="stat-info">
                            <h3>Pesanan Hari Ini</h3>
                            <div class="number" id="pesananHariIni">0</div>
                        </div>
                        <i class="fas fa-shopping-bag stat-icon"></i>
                    </div>

                    <div class="stat-card green">
                        <div class="stat-info">
                            <h3>Stok Air Tersedia</h3>
                            <div class="number" id="stokAir">0 L</div>
                        </div>
                        <i class="fas fa-water stat-icon"></i>
                    </div>

                    <div class="stat-card orange">
                        <div class="stat-info">
                            <h3>Pesanan Diproses</h3>
                            <div class="number" id="pesananDiproses">0</div>
                        </div>
                        <i class="fas fa-clock stat-icon"></i>
                    </div>

                    <div class="stat-card red">
                        <div class="stat-info">
                            <h3>Pesanan Prioritas</h3>
                            <div class="number" id="pesananPrioritas">0</div>
                        </div>
                        <i class="fas fa-exclamation-triangle stat-icon"></i>
                    </div>
                </div>

                <!-- Priority Orders -->
                <div class="card">
                    <h2><i class="fas fa-star"></i> Pesanan Prioritas</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="priorityOrdersTable">
                                <tr>
                                    <td colspan="7">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Format tanggal Indonesia
        function formatTanggalIndonesia() {
            const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const date = new Date();
            return `${date.getDate()} ${bulan[date.getMonth()]} ${date.getFullYear()}`;
        }

        // Format waktu dari datetime
        function formatWaktu(datetime) {
            const date = new Date(datetime);
            return date.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Load data dashboard
        async function loadDashboardData() {
            try {
                const response = await fetch('dashboard_api.php?action=stats');

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                console.log('Dashboard data:', data);

                // Update tanggal
                document.getElementById('currentDate').textContent = formatTanggalIndonesia();

                // Update stat cards
                document.getElementById('pesananHariIni').textContent = data.pesanan_hari_ini || 0;
                document.getElementById('stokAir').textContent = `${data.stok_air.jumlah} ${data.stok_air.satuan}`;
                document.getElementById('pesananDiproses').textContent = data.pesanan_diproses || 0;
                document.getElementById('pesananPrioritas').textContent = data.pesanan_prioritas || 0;

                // Update alert notifikasi stok
                updateAlertStok(data.notifikasi_stok);

                // Update tabel pesanan prioritas
                updatePriorityOrders(data.detail_prioritas);

            } catch (error) {
                console.error('Error loading dashboard:', error);
                alert('Gagal memuat data dashboard: ' + error.message);
            }
        }

        // Update alert stok rendah
        function updateAlertStok(notifikasiStok) {
            const alertContainer = document.getElementById('alertContainer');

            if (notifikasiStok && notifikasiStok.length > 0) {
                const alerts = notifikasiStok.map(item => `
                    <div class="alert danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong>Perhatian!</strong> Stok ${item.jenis_stok} tinggal ${item.jumlah} ${item.satuan}. 
                        Segera lakukan pengisian ulang! (Min: ${item.minimum_stok} ${item.satuan})
                    </div>
                `).join('');

                alertContainer.innerHTML = alerts;
            } else {
                alertContainer.innerHTML = `
                    <div class="alert success">
                        <i class="fas fa-check-circle"></i>
                        <strong>Bagus!</strong> Semua stok dalam kondisi aman.
                    </div>
                `;
            }
        }

        // Update tabel pesanan prioritas
        function updatePriorityOrders(orders) {
            const tableBody = document.getElementById('priorityOrdersTable');

            if (orders && orders.length > 0) {
                tableBody.innerHTML = orders.map(order => `
                    <tr>
                        <td>#PS${String(order.id).padStart(3, '0')}</td>
                        <td>${order.nama}</td>
                        <td>${order.nama_produk}</td>
                        <td>${order.jumlah} ${order.satuan || 'unit'}</td>
                        <td>${formatWaktu(order.tanggal_pesan)}</td>
                        <td><span class="badge priority">Prioritas</span></td>
                        <td>
                            <button class="btn success" onclick="prosesPesanan(${order.id}, '${order.nama}')">
                                Proses
                            </button>
                            <button class="btn danger" onclick="batalkanPesanan(${order.id}, '${order.nama}')">
                                Batal
                            </button>
                        </td>
                    </tr>
                `).join('');
            } else {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center;">Tidak ada pesanan prioritas saat ini</td>
                    </tr>
                `;
            }
        }

        // Proses pesanan
        async function prosesPesanan(idPesanan, namaPelanggan) {
            if (!confirm(`Proses pesanan dari ${namaPelanggan}?`)) {
                return;
            }

            try {
                const response = await fetch('dashboard_api.php?action=proses_pesanan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_pesanan: idPesanan
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert(`Pesanan #PS${String(idPesanan).padStart(3, '0')} berhasil diproses!`);
                    loadDashboardData(); // Refresh data
                } else {
                    alert('Gagal memproses pesanan: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        }

        // Batalkan pesanan
        async function batalkanPesanan(idPesanan, namaPelanggan) {
            if (!confirm(`Batalkan pesanan dari ${namaPelanggan}?`)) {
                return;
            }

            try {
                const response = await fetch('dashboard_api.php?action=batalkan_pesanan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_pesanan: idPesanan
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert(`Pesanan #PS${String(idPesanan).padStart(3, '0')} berhasil dibatalkan!`);
                    loadDashboardData(); // Refresh data
                } else {
                    alert('Gagal membatalkan pesanan: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            }
        }

        // Toggle sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        }

        // Load data saat halaman dibuka
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Loading dashboard...');
            loadDashboardData();

            // Auto refresh setiap 30 detik
            setInterval(() => {
                loadDashboardData();
            }, 30000);
        });
    </script>
</body>

</html>