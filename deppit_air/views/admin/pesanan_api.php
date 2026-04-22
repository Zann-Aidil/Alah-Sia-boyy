<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Matikan display error agar tidak mengganggu JSON

require_once "../../configuration/config.php";
header('Content-Type: application/json');

$action = $_GET['action'] ?? 'list';

try {
    switch($action) {
        case 'list':
            $status = $_GET['status'] ?? 'all';
            
            $sql = "SELECT p.*, pel.nama as nama_pelanggan, pel.telepon, prod.nama_produk, prod.harga
                    FROM pesanan p
                    JOIN pelanggan pel ON p.id_pelanggan = pel.id
                    JOIN produk prod ON p.id_produk = prod.id";
            
            if ($status != 'all') {
                $sql .= " WHERE p.status = '$status'";
            }
            
            $sql .= " ORDER BY p.tanggal_pesan DESC";
            
            $pesanan = fetchAll($sql);
            echo json_encode($pesanan);
            exit;
            break;
            
        case 'detail':
            $id = (int)$_GET['id'];
            $sql = "SELECT p.*, pel.nama as nama_pelanggan, pel.telepon, pel.email, pel.alamat,
                    prod.nama_produk, prod.harga, prod.satuan
                    FROM pesanan p
                    JOIN pelanggan pel ON p.id_pelanggan = pel.id
                    JOIN produk prod ON p.id_produk = prod.id
                    WHERE p.id = $id";
            
            $pesanan = fetchOne($sql);
            echo json_encode($pesanan);
            exit;
            break;
            
        case 'create':
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Cek atau buat pelanggan baru
            $nama = escape($data['nama_pelanggan']);
            $telepon = escape($data['telepon']);
            $alamat = escape($data['alamat']);
            
            $checkPelanggan = fetchOne("SELECT id FROM pelanggan WHERE telepon = '$telepon'");
            
            if ($checkPelanggan) {
                $id_pelanggan = $checkPelanggan['id'];
            } else {
                query("INSERT INTO pelanggan (nama, telepon, alamat) VALUES ('$nama', '$telepon', '$alamat')");
                $id_pelanggan = $conn->insert_id;
            }
            
            // Buat pesanan
            $id_produk = (int)$data['id_produk'];
            $jumlah = (int)$data['jumlah'];
            $prioritas = isset($data['prioritas']) ? 1 : 0;
            $catatan = escape($data['catatan'] ?? '');
            
            // Hitung total
            $produk = fetchOne("SELECT harga FROM produk WHERE id = $id_produk");
            $total = $produk['harga'] * $jumlah;
            
            $sql = "INSERT INTO pesanan (id_pelanggan, id_produk, jumlah, total_harga, prioritas, alamat_pengiriman, catatan, status, tanggal_pesan)
                    VALUES ($id_pelanggan, $id_produk, $jumlah, $total, $prioritas, '$alamat', '$catatan', 'baru', NOW())";
            
            if (query($sql)) {
                echo json_encode(['success' => true, 'id' => $conn->insert_id]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to insert']);
            }
            exit;
            break;
            
        case 'update_status':
            $data = json_decode(file_get_contents('php://input'), true);
            $id = (int)$data['id'];
            $status = escape($data['status']);
            
            $sql = "UPDATE pesanan SET status = '$status'";
            
            if ($status == 'selesai') {
                $sql .= ", tanggal_selesai = NOW()";
                
                // Update stok
                $pesanan = fetchOne("SELECT id_produk, jumlah FROM pesanan WHERE id = $id");
                $produk = fetchOne("SELECT nama_produk FROM produk WHERE id = " . $pesanan['id_produk']);
                
                if (strpos($produk['nama_produk'], 'Galon') !== false) {
                    query("UPDATE stok SET jumlah = jumlah - " . $pesanan['jumlah'] . " WHERE jenis_stok = 'Air Galon Terisi'");
                }
            }
            
            $sql .= " WHERE id = $id";
            
            if (query($sql)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to update']);
            }
            exit;
            break;
            
        case 'statistik':
            $today = date('Y-m-d');
            
            $stats = [
                'total' => fetchOne("SELECT COUNT(*) as total FROM pesanan")['total'],
                'baru' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'baru'")['total'],
                'diproses' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'diproses'")['total'],
                'selesai' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai'")['total'],
                'dibatalkan' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE status = 'dibatalkan'")['total'],
                'hari_ini' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal_pesan) = '$today'")['total']
            ];
            
            echo json_encode($stats);
            exit;
            break;

        case 'produk_list':
            $produk = fetchAll("SELECT * FROM produk ORDER BY nama_produk");
            echo json_encode($produk);
            exit;
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
            exit;
    }
} catch (Exception $e) {
    // Tangkap error dan kembalikan sebagai JSON
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
?>
