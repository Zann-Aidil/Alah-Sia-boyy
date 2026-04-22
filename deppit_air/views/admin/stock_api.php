<?php
require_once('../../configuration/config.php');
header('Content-Type: application/json');

$action = $_GET['action'] ?? 'list';

switch($action) {
    case 'list':
        try {
            $stok = fetchAll("SELECT * FROM stok ORDER BY id");
            echo json_encode($stok);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
        break;
       
    case 'update':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int)$data['id'];
        $jumlah = (int)$data['jumlah'];
        
        $sql = "UPDATE stok SET jumlah = $jumlah, updated_at = NOW() WHERE id = $id";
        
        if (query($sql)) {
            // Ambil data terbaru setelah update
            $updated = fetchOne("SELECT * FROM stok WHERE id = $id");
            echo json_encode(['success' => true, 'data' => $updated]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to update']);
        }
        exit;
        break;
       
    case 'tambah':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int)$data['id'];
        $jumlah = (int)$data['jumlah'];
        $sumber = escape($data['sumber'] ?? 'Manual');
        $petugas = escape($data['petugas'] ?? 'Admin');
        
        // Ambil info stok
        $stok = fetchOne("SELECT jenis_stok, satuan FROM stok WHERE id = $id");
        
        // Update stok (tambahkan)
        query("UPDATE stok SET jumlah = jumlah + $jumlah, updated_at = NOW() WHERE id = $id");
        
        // Catat riwayat
        $sql = "INSERT INTO riwayat_pengisian (jenis, jumlah, satuan, sumber, petugas, tanggal)
                VALUES ('{$stok['jenis_stok']}', $jumlah, '{$stok['satuan']}', '$sumber', '$petugas', NOW())";
        
        if (query($sql)) {
            // Ambil data terbaru
            $updated = fetchOne("SELECT * FROM stok WHERE id = $id");
            echo json_encode(['success' => true, 'data' => $updated]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to add stock']);
        }
        exit;
        break;
       
    case 'riwayat':
        try {
            $limit = (int)($_GET['limit'] ?? 50);
            $sql = "SELECT * FROM riwayat_pengisian ORDER BY tanggal DESC LIMIT $limit";
            $riwayat = fetchAll($sql);
            echo json_encode($riwayat);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
        break;
       
    case 'alert':
        try {
            $sql = "SELECT * FROM stok WHERE jumlah < minimum_stok";
            $alert = fetchAll($sql);
            echo json_encode($alert);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
        exit;
}
?>
