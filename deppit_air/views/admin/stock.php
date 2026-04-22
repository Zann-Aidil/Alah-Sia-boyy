<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deppit Air</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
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
            <li><a href="../admin/stock.php" class="active"><i class="fas fa-boxes"></i> Stok & Depot</a></li>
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

        <div id="stok" class="page">
            <div class="header">
                <h1>Stok & Depot</h1>
            </div>

            <!-- TAMBAHKAN ID="stockGrid" DI SINI -->
            <div class="stock-grid" id="stockGrid">
                <!-- Data akan di-load dari JavaScript -->
                <p>Loading...</p>
            </div>

            <div class="card">
                <h2><i class="fas fa-water"></i> Detail Stok Air</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Jenis Produk</th>
                                <th>Stok Tersedia</th>
                                <th>Stok Minimum</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <!-- TAMBAHKAN ID="stokTableBody" DI SINI -->
                        <tbody id="stokTableBody">
                            <!-- Data akan di-load dari JavaScript -->
                            <tr>
                                <td colspan="5">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h2><i class="fas fa-history"></i> Riwayat Pengisian Ulang</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Sumber</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <!-- TAMBAHKAN ID="riwayatTableBody" DI SINI -->
                        <tbody id="riwayatTableBody">
                            <!-- Data akan di-load dari JavaScript -->
                            <tr>
                                <td colspan="5">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            // Fungsi untuk load data stok
            async function loadStokData() {
                try {
                    const response = await fetch('stock_api.php?action=list');

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('Data stok:', data);

                    // Update stock grid
                    const stockGrid = document.getElementById('stockGrid');
                    if (stockGrid && data.length > 0) {
                        stockGrid.innerHTML = data.map(item => `
                <div class="stock-item">
                    <h3>${item.jenis_stok}</h3>
                    <div class="stock-number">${item.jumlah}</div>
                    <div class="stock-unit">${item.satuan}</div>
                </div>
            `).join('');
                    }

                    // Update tabel detail
                    const tableBody = document.getElementById('stokTableBody');
                    if (tableBody && data.length > 0) {
                        tableBody.innerHTML = data.map(item => `
                <tr>
                    <td>${item.jenis_stok}</td>
                    <td>${item.jumlah} ${item.satuan}</td>
                    <td>${item.minimum_stok} ${item.satuan}</td>
                    <td>
                        <span class="badge ${item.jumlah >= item.minimum_stok ? 'done' : 'cancel'}">
                            ${item.jumlah >= item.minimum_stok ? 'Aman' : 'Rendah'}
                        </span>
                    </td>
                    <td>
                        <button class="btn primary" onclick="updateStok(${item.id}, '${item.jenis_stok}')">Update</button>
                        <button class="btn" onclick="tambahStok(${item.id}, '${item.jenis_stok}')">Tambah</button>
                    </td>
                </tr>
            `).join('');
                    }
                } catch (error) {
                    console.error('Error loading stok:', error);
                    alert('Gagal memuat data stok: ' + error.message);
                }
            }

            // Fungsi untuk load riwayat
            async function loadRiwayat() {
                try {
                    const response = await fetch('stock_api.php?action=riwayat');

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('Data riwayat:', data);

                    const tableBody = document.getElementById('riwayatTableBody');
                    if (tableBody) {
                        if (data.length > 0) {
                            tableBody.innerHTML = data.map(item => `
                    <tr>
                        <td>${formatTanggal(item.tanggal)}</td>
                        <td>${item.jenis}</td>
                        <td>${item.jumlah} ${item.satuan}</td>
                        <td>${item.sumber}</td>
                        <td>${item.petugas}</td>
                    </tr>
                `).join('');
                        } else {
                            tableBody.innerHTML = '<tr><td colspan="5">Belum ada riwayat pengisian</td></tr>';
                        }
                    }
                } catch (error) {
                    console.error('Error loading riwayat:', error);
                    alert('Gagal memuat data riwayat: ' + error.message);
                }
            }

            // Fungsi untuk format tanggal
            function formatTanggal(tanggal) {
                const date = new Date(tanggal);
                const options = {
                    year: 'numeric',
                    month: 'short',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                return date.toLocaleDateString('id-ID', options);
            }

            // Fungsi untuk UPDATE stok (mengganti nilai stok)
            async function updateStok(id, namaStok) {
                const jumlah = prompt(`Update stok ${namaStok}.\nMasukkan jumlah baru:`);
                if (!jumlah || isNaN(jumlah)) {
                    if (jumlah !== null) alert('Jumlah harus berupa angka!');
                    return;
                }

                try {
                    const response = await fetch('stock_api.php?action=update', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id,
                            jumlah: parseInt(jumlah)
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        alert(`Stok ${namaStok} berhasil diupdate menjadi ${jumlah}!`);

                        // Refresh tampilan
                        await loadStokData();
                        await loadRiwayat();
                    } else {
                        alert('Gagal update stok: ' + (result.error || 'Unknown error'));
                    }
                } catch (error) {
                    console.error('Error updating stok:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }

            // Fungsi untuk TAMBAH stok (menambahkan ke stok yang ada)
            async function tambahStok(id, namaStok) {
                const jumlah = prompt(`Tambah stok ${namaStok}.\nMasukkan jumlah yang ingin ditambahkan:`);
                if (!jumlah || isNaN(jumlah)) {
                    if (jumlah !== null) alert('Jumlah harus berupa angka!');
                    return;
                }

                const sumber = prompt('Sumber pengisian (contoh: PDAM, Supplier A):', 'Manual');
                if (!sumber) return;

                const petugas = prompt('Nama petugas:', 'Admin');
                if (!petugas) return;

                try {
                    const response = await fetch('stock_api.php?action=tambah', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id,
                            jumlah: parseInt(jumlah),
                            sumber: sumber,
                            petugas: petugas
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        alert(`Berhasil menambah ${jumlah} ke stok ${namaStok}!`);

                        // Refresh tampilan
                        await loadStokData();
                        await loadRiwayat();
                    } else {
                        alert('Gagal tambah stok: ' + (result.error || 'Unknown error'));
                    }
                } catch (error) {
                    console.error('Error adding stok:', error);
                    alert('Terjadi kesalahan: ' + error.message);
                }
            }

            // Fungsi untuk cek alert stok rendah
            async function cekAlertStok() {
                try {
                    const response = await fetch('stock_api.php?action=alert');
                    const data = await response.json();

                    if (data.length > 0) {
                        const pesan = data.map(item =>
                            `${item.jenis_stok}: ${item.jumlah} ${item.satuan} (min: ${item.minimum_stok})`
                        ).join('\n');

                        console.warn('Stok rendah:', data);
                        // Bisa ditambahkan notifikasi visual di UI
                    }
                } catch (error) {
                    console.error('Error checking alert:', error);
                }
            }

            // Load data saat halaman dibuka
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOM loaded, loading data...');
                loadStokData();
                loadRiwayat();
                cekAlertStok();

                // Auto refresh setiap 30 detik (opsional)
                setInterval(() => {
                    loadStokData();
                    loadRiwayat();
                }, 30000);
            });
        </script>

    </main>

</body>

</html>