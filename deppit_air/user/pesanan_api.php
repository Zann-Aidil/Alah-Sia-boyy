<?php
// Matikan display error
error_reporting(0);
ini_set('display_errors', 0);

// Pastikan session sudah start
session_start();

// Manual connection jika config.php error
$conn = new mysqli('localhost', 'root', '', 'depotair');
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed']));
}

// Helper functions
function escape($data) {
    global $conn;
    return $conn->real_escape_string($data);
}

function query($sql) {
    global $conn;
    return $conn->query($sql);
}

function fetchAll($sql) {
    $result = query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function fetchOne($sql) {
    $result = query($sql);
    return $result ? $result->fetch_assoc() : null;
}

// Set header
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit;
}

// Cek role pelanggan
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pelanggan') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
    exit;
}

$action = $_GET['action'] ?? 'list';
$user_id = $_SESSION['user_id'];
$user_telepon = $_SESSION['telepon'] ?? '';

// Get id_pelanggan dari user
$pelanggan_data = fetchOne("SELECT id FROM pelanggan WHERE telepon = '$user_telepon'");
$id_pelanggan = $pelanggan_data['id'] ?? null;

try {
    switch($action) {
        case 'list':
            if (!$id_pelanggan) {
                echo json_encode(['success' => true, 'data' => [], 'total' => 0]);
                exit;
            }
            
            // Get semua pesanan pelanggan
            $sql = "SELECT p.*, prod.nama_produk, prod.harga, prod.satuan, pel.nama as nama_pelanggan, pel.telepon
                    FROM pesanan p
                    JOIN produk prod ON p.id_produk = prod.id
                    JOIN pelanggan pel ON p.id_pelanggan = pel.id
                    WHERE p.id_pelanggan = $id_pelanggan
                    ORDER BY p.tanggal_pesan DESC";
            
            $pesanan = fetchAll($sql);
            
            echo json_encode([
                'success' => true, 
                'data' => $pesanan,
                'total' => count($pesanan)
            ]);
            exit;
            break;
            
        case 'detail':
            $id = (int)$_GET['id'];
            
            if (!$id_pelanggan) {
                echo json_encode(['success' => false, 'message' => 'Pelanggan tidak ditemukan']);
                exit;
            }
            
            $sql = "SELECT p.*, prod.nama_produk, prod.harga, prod.satuan, pel.nama as nama_pelanggan, pel.telepon, pel.alamat
                    FROM pesanan p
                    JOIN produk prod ON p.id_produk = prod.id
                    JOIN pelanggan pel ON p.id_pelanggan = pel.id
                    WHERE p.id = $id AND p.id_pelanggan = $id_pelanggan";
            
            $pesanan = fetchOne($sql);
            
            if ($pesanan) {
                echo json_encode(['success' => true, 'data' => $pesanan]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
            }
            exit;
            break;
            
        case 'status':
            if (!$id_pelanggan) {
                echo json_encode(['success' => true, 'data' => [], 'total' => 0]);
                exit;
            }
            
            // Get pesanan berdasarkan status
            $status = escape($_GET['status'] ?? 'all');
            
            $sql = "SELECT p.*, prod.nama_produk, prod.harga, prod.satuan
                    FROM pesanan p
                    JOIN produk prod ON p.id_produk = prod.id
                    WHERE p.id_pelanggan = $id_pelanggan";
            
            if ($status != 'all') {
                $sql .= " AND p.status = '$status'";
            }
            
            $sql .= " ORDER BY p.tanggal_pesan DESC";
            
            $pesanan = fetchAll($sql);
            
            echo json_encode([
                'success' => true, 
                'data' => $pesanan,
                'total' => count($pesanan)
            ]);
            exit;
            break;
            
        case 'cancel':
            if (!$id_pelanggan) {
                echo json_encode(['success' => false, 'message' => 'Pelanggan tidak ditemukan']);
                exit;
            }
            
            // Batalkan pesanan (hanya jika status masih 'baru')
            $data = json_decode(file_get_contents('php://input'), true);
            $id = (int)$data['id'];
            
            $pesanan = fetchOne("SELECT status FROM pesanan WHERE id = $id AND id_pelanggan = $id_pelanggan");
            
            if (!$pesanan) {
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
                exit;
            }
            
            if ($pesanan['status'] != 'baru') {
                echo json_encode(['success' => false, 'message' => 'Pesanan tidak dapat dibatalkan. Status: ' . $pesanan['status']]);
                exit;
            }
            
            $sql = "UPDATE pesanan SET status = 'dibatalkan' WHERE id = $id AND id_pelanggan = $id_pelanggan";
            
            if (query($sql)) {
                echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibatalkan']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal membatalkan pesanan']);
            }
            exit;
            break;
            
        case 'statistik':
            if (!$id_pelanggan) {
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'total_pesanan' => 0,
                        'pesanan_baru' => 0,
                        'pesanan_diproses' => 0,
                        'pesanan_selesai' => 0,
                        'pesanan_dibatalkan' => 0,
                        'total_belanja' => 0
                    ]
                ]);
                exit;
            }
            
            // Statistik pesanan pelanggan
            $stats = [
                'total_pesanan' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan")['total'],
                'pesanan_baru' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'baru'")['total'],
                'pesanan_diproses' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'diproses'")['total'],
                'pesanan_selesai' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'selesai'")['total'],
                'pesanan_dibatalkan' => fetchOne("SELECT COUNT(*) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'dibatalkan'")['total'],
                'total_belanja' => fetchOne("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE id_pelanggan = $id_pelanggan AND status = 'selesai'")['total']
            ];
            
            echo json_encode(['success' => true, 'data' => $stats]);
            exit;
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
            exit;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    exit;
}
?>
