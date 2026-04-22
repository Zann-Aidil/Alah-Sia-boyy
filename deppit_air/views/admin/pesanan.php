<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deppit Air - Pesanan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .close {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
            <li><a href="../admin/pesanan.php" class="active"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
            <li><a href="../admin/stock.php"><i class="fas fa-boxes"></i> Stok & Depot</a></li>
            <li><a href="../admin/laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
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

        <div id="pesanan" class="page">
            <div class="header">
                <h1>Manajemen Pesanan</h1>
                <button class="btn primary" onclick="showTambahPesananModal()">
                    <i class="fas fa-plus"></i> Tambah Pesanan
                </button>
            </div>

            <!-- Statistik Cards -->
            <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); margin-bottom: 20px;">
                <div class="stat-card blue">
                    <div class="stat-info">
                        <h3>Total</h3>
                        <div class="number" id="statTotal">0</div>
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-info">
                        <h3>Baru</h3>
                        <div class="number" id="statBaru">0</div>
                    </div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-info">
                        <h3>Diproses</h3>
                        <div class="number" id="statDiproses">0</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>Selesai</h3>
                        <div class="number" id="statSelesai">0</div>
                    </div>
                </div>
                <div class="stat-card red">
                    <div class="stat-info">
                        <h3>Dibatalkan</h3>
                        <div class="number" id="statDibatalkan">0</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="tabs">
                    <button class="tab active" onclick="showTab('all')" data-status="all">Semua Pesanan</button>
                    <button class="tab" onclick="showTab('baru')" data-status="baru">Pesanan Baru</button>
                    <button class="tab" onclick="showTab('diproses')" data-status="diproses">Diproses</button>
                    <button class="tab" onclick="showTab('selesai')" data-status="selesai">Selesai</button>
                    <button class="tab" onclick="showTab('dibatalkan')" data-status="dibatalkan">Dibatalkan</button>
                </div>

                <div id="pesananTableContainer">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Telepon</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pesananTableBody">
                                <tr>
                                    <td colspan="9" style="text-align: center;">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Pesanan -->
        <div id="detailModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Detail Pesanan</h2>
                    <span class="close" onclick="closeDetailModal()">&times;</span>
                </div>
                <div id="detailContent">
                    Loading...
                </div>
            </div>
        </div>

        <!-- Modal Tambah Pesanan -->
        <div id="tambahModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Tambah Pesanan Baru</h2>
                    <span class="close" onclick="closeTambahModal()">&times;</span>
                </div>
                <form id="formTambahPesanan" onsubmit="submitTambahPesanan(event)">
                    <div class="form-group">
                        <label>Nama Pelanggan *</label>
                        <input type="text" name="nama_pelanggan" required>
                    </div>
                    <div class="form-group">
                        <label>Telepon *</label>
                        <input type="tel" name="telepon" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Pengiriman *</label>
                        <textarea name="alamat" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Produk *</label>
                        <select name="id_produk" id="selectProduk" required>
                            <option value="">Pilih Produk</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah *</label>
                        <input type="number" name="jumlah" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="catatan" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="prioritas"> Pesanan Prioritas
                        </label>
                    </div>
                    <button type="submit" class="btn primary">Simpan Pesanan</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        let currentStatus = 'all';

        // Format rupiah
        function formatRupiah(angka) {
            return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
        }

        // Format tanggal
        function formatTanggal(datetime) {
            const date = new Date(datetime);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Get badge class
        function getBadgeClass(status) {
            const badges = {
                'baru': 'new',
                'diproses': 'process',
                'selesai': 'done',
                'dibatalkan': 'cancel'
            };
            return badges[status] || 'new';
        }

        // Get status label
        function getStatusLabel(status) {
            const labels = {
                'baru': 'Baru',
                'diproses': 'Diproses',
                'selesai': 'Selesai',
                'dibatalkan': 'Dibatalkan'
            };
            return labels[status] || status;
        }

        // Load statistik
        async function loadStatistik() {
            try {
                const response = await fetch('pesanan_api.php?action=statistik');
                const stats = await response.json();

                document.getElementById('statTotal').textContent = stats.total || 0;
                document.getElementById('statBaru').textContent = stats.baru || 0;
                document.getElementById('statDiproses').textContent = stats.diproses || 0;
                document.getElementById('statSelesai').textContent = stats.selesai || 0;
                document.getElementById('statDibatalkan').textContent = stats.dibatalkan || 0;
            } catch (error) {
                console.error('Error loading statistik:', error);
            }
        }

        // Load pesanan
        async function loadPesanan(status = 'all') {
            currentStatus = status;

            try {
                const response = await fetch(`pesanan_api.php?action=list&status=${status}`);
                const pesanan = await response.json();

                console.log('Data pesanan:', pesanan);

                const tableBody = document.getElementById('pesananTableBody');

                if (pesanan && pesanan.length > 0) {
                    tableBody.innerHTML = pesanan.map(p => `
                        <tr>
                            <td>#PS${String(p.id).padStart(3, '0')}</td>
                            <td>${p.nama_pelanggan}</td>
                            <td>${p.telepon}</td>
                            <td>${p.nama_produk}</td>
                            <td>${p.jumlah}</td>
                            <td>${formatRupiah(p.total_harga)}</td>
                            <td><span class="badge ${getBadgeClass(p.status)}">${getStatusLabel(p.status)}</span></td>
                            <td>${formatTanggal(p.tanggal_pesan)}</td>
                            <td>
                                <button class="btn primary" onclick="showDetail(${p.id})">Detail</button>
                                ${p.status === 'baru' ? `
                                    <button class="btn success" onclick="updateStatus(${p.id}, 'diproses', '${p.nama_pelanggan}')">Proses</button>
                                    <button class="btn danger" onclick="updateStatus(${p.id}, 'dibatalkan', '${p.nama_pelanggan}')">Batal</button>
                                ` : ''}
                                ${p.status === 'diproses' ? `
                                    <button class="btn success" onclick="updateStatus(${p.id}, 'selesai', '${p.nama_pelanggan}')">Selesai</button>
                                ` : ''}
                            </td>
                        </tr>
                    `).join('');
                } else {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="9" style="text-align: center;">Tidak ada pesanan ${status !== 'all' ? 'dengan status ' + getStatusLabel(status) : ''}</td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error loading pesanan:', error);
                alert('Gagal memuat data pesanan: ' + error.message);
            }
        }

        // Show tab
        function showTab(status) {
            // Update active tab
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');

            // Load pesanan
            loadPesanan(status);
        }

        // Show detail
        async function showDetail(id) {
            try {
                const response = await fetch(`pesanan_api.php?action=detail&id=${id}`);
                const pesanan = await response.json();

                const content = `
                    <div style="line-height: 1.8;">
                        <p><strong>ID Pesanan:</strong> #PS${String(pesanan.id).padStart(3, '0')}</p>
                        <p><strong>Status:</strong> <span class="badge ${getBadgeClass(pesanan.status)}">${getStatusLabel(pesanan.status)}</span></p>
                        <hr>
                        <h3>Informasi Pelanggan</h3>
                        <p><strong>Nama:</strong> ${pesanan.nama_pelanggan}</p>
                        <p><strong>Telepon:</strong> ${pesanan.telepon}</p>
                        <p><strong>Email:</strong> ${pesanan.email || '-'}</p>
                        <p><strong>Alamat:</strong> ${pesanan.alamat_pengiriman}</p>
                        <hr>
                        <h3>Detail Pesanan</h3>
                        <p><strong>Produk:</strong> ${pesanan.nama_produk}</p>
                        <p><strong>Jumlah:</strong> ${pesanan.jumlah} ${pesanan.satuan || 'unit'}</p>
                        <p><strong>Harga Satuan:</strong> ${formatRupiah(pesanan.harga)}</p>
                        <p><strong>Total:</strong> ${formatRupiah(pesanan.total_harga)}</p>
                        <p><strong>Prioritas:</strong> ${pesanan.prioritas ? 'Ya' : 'Tidak'}</p>
                        ${pesanan.catatan ? `<p><strong>Catatan:</strong> ${pesanan.catatan}</p>` : ''}
                        <hr>
                        <p><strong>Tanggal Pesan:</strong> ${formatTanggal(pesanan.tanggal_pesan)}</p>
                        ${pesanan.tanggal_selesai ? `<p><strong>Tanggal Selesai:</strong> ${formatTanggal(pesanan.tanggal_selesai)}</p>` : ''}
                    </div>
                `;

                document.getElementById('detailContent').innerHTML = content;
                document.getElementById('detailModal').style.display = 'block';
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memuat detail pesanan');
            }
        }

        // Update status
        async function updateStatus(id, status, nama) {
            const confirmMsg = status === 'diproses' ? 'Proses' :
                status === 'selesai' ? 'Selesaikan' :
                'Batalkan';

            if (!confirm(`${confirmMsg} pesanan dari ${nama}?`)) {
                return;
            }

            try {
                const response = await fetch('pesanan_api.php?action=update_status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id,
                        status
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert(`Pesanan berhasil di${status === 'diproses' ? 'proses' : status === 'selesai' ? 'selesaikan' : 'batalkan'}!`);
                    loadPesanan(currentStatus);
                    loadStatistik();
                } else {
                    alert('Gagal update status: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            }
        }

        // Show tambah pesanan modal
        async function showTambahPesananModal() {
            // Load produk list
            try {
                const response = await fetch('pesanan_api.php?action=produk_list');
                const produk = await response.json();

                const select = document.getElementById('selectProduk');
                select.innerHTML = '<option value="">Pilih Produk</option>' +
                    produk.map(p => `<option value="${p.id}">${p.nama_produk} - ${formatRupiah(p.harga)}</option>`).join('');

                document.getElementById('tambahModal').style.display = 'block';
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memuat data produk');
            }
        }

        // Submit tambah pesanan
        async function submitTambahPesanan(e) {
            e.preventDefault();

            const formData = new FormData(e.target);
            const data = {
                nama_pelanggan: formData.get('nama_pelanggan'),
                telepon: formData.get('telepon'),
                alamat: formData.get('alamat'),
                id_produk: formData.get('id_produk'),
                jumlah: formData.get('jumlah'),
                catatan: formData.get('catatan'),
                prioritas: formData.get('prioritas') ? true : false
            };

            try {
                const response = await fetch('pesanan_api.php?action=create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alert('Pesanan berhasil ditambahkan!');
                    closeTambahModal();
                    e.target.reset();
                    loadPesanan(currentStatus);
                    loadStatistik();
                } else {
                    alert('Gagal menambahkan pesanan: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            }
        }

        // Close modals
        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        function closeTambahModal() {
            document.getElementById('tambahModal').style.display = 'none';
        }

        // Toggle sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        }

        // Init
        document.addEventListener('DOMContentLoaded', function() {
            loadPesanan('all');
            loadStatistik();

            // Auto refresh setiap 30 detik
            setInterval(() => {
                loadPesanan(currentStatus);
                loadStatistik();
            }, 30000);
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const detailModal = document.getElementById('detailModal');
            const tambahModal = document.getElementById('tambahModal');
            if (event.target == detailModal) {
                closeDetailModal();
            }
            if (event.target == tambahModal) {
                closeTambahModal();
            }
        }
    </script>
</body>

</html>