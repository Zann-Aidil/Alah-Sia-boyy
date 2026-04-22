<?php

session_start();


define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'depotair');

// Koneksi Database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Koneksi gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Fungsi helper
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

// Fungsi Autentikasi
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../configuration/login.php');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function isPelanggan() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'pelanggan';
}

function requireRole($roles) {
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles)) {
        header('Location: ../../configuration/unauthorized.php');
        exit;
    }
}

// Fungsi untuk get base URL
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $script = dirname($_SERVER['SCRIPT_NAME']);
    return $protocol . "://" . $host . $script;
}
?>
