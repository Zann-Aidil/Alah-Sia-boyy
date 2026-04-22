<?php
require_once '../../configuration/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? 'stats';

switch($action) {
    case 'stats':
        // Statistik Dashboard
        $response = [];

        // 1. Jumlah pesanan hari ini
        $today = date('Y-m-d');
        $sql = "SELECT COUNT(*) as total FROM pesanan WHERE DATE(tanggal_pesan) = '$today'";
        $result = fetchOne($sql);
        $response['pesanan_hari_ini'] = $result['total'];

        // 2. Stok air tersedia
        $sql = "SELECT jumlah, satuan FROM stok WHERE jenis_stok = 'Air Curah'";
        $result = fetchOne($sql);
        $response['stok_air'] = [
            'jumlah' => $result['jumlah'] ?? 0,
            'satuan' => $result['satuan'] ?? 'liter',
            'tersedia' => ($result['jumlah'] ?? 0) > 0
        ];

        // 3. Pesanan perlu prioritas
        $sql = "SELECT COUNT(*) as total FROM pesanan WHERE prioritas = TRUE AND status != 'selesai' AND status != 'dibatalkan'";
        $result = fetchOne($sql);
        $response['pesanan_prioritas'] = $result['total'];

        // 4. Notifikasi stok galon
        $sql = "SELECT * FROM stok WHERE jenis_stok LIKE '%Galon%' AND jumlah < minimum_stok";
        $result = fetchAll($sql);
        $response['notifikasi_stok'] = $result;

        // 5. Detail pesanan prioritas
        $sql = "SELECT p.*, pel.nama, prod.nama_produk
                FROM pesanan p
                JOIN pelanggan pel ON p.id_pelanggan = pel.id
                JOIN produk prod ON p.id_produk = prod.id
                WHERE p.prioritas = TRUE AND p.status != 'selesai' AND p.status != 'dibatalkan'
                ORDER BY p.tanggal_pesan ASC
                LIMIT 10";
        $response['detail_prioritas'] = fetchAll($sql);

        // 6. Pesanan diproses
        $sql = "SELECT COUNT(*) as total FROM pesanan WHERE status = 'diproses'";
        $result = fetchOne($sql);
        $response['pesanan_diproses'] = $result['total'];

        echo json_encode($response);
        exit; // PENTING!
        break;

    case 'proses_pesanan':
        // Update status pesanan ke diproses
        $data = json_decode(file_get_contents('php://input'), true);
        $id_pesanan = (int)$data['id_pesanan'];
        
        $sql = "UPDATE pesanan SET status = 'diproses' WHERE id = $id_pesanan";
        
        if (query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Pesanan berhasil diproses']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memproses pesanan']);
        }
        exit;
        break;

    case 'batalkan_pesanan':
        // Batalkan pesanan
        $data = json_decode(file_get_contents('php://input'), true);
        $id_pesanan = (int)$data['id_pesanan'];
        
        $sql = "UPDATE pesanan SET status = 'dibatalkan' WHERE id = $id_pesanan";
        
        if (query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibatalkan']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal membatalkan pesanan']);
        }
        exit;
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        exit;
}
?>
