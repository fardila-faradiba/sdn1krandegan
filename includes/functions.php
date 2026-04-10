<?php
// Functions untuk Website SD Negeri 1 Krandegan
require_once __DIR__ . '/../config/database.php';

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi cek login admin
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Fungsi redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Fungsi ambil berita terbaru
function getLatestBerita($conn, $limit = 3) {
    $query = "SELECT * FROM berita WHERE status = 'publish' ORDER BY created_at DESC LIMIT $limit";
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi ambil detail berita
function getBeritaBySlug($conn, $slug) {
    $slug = sanitize($conn, $slug);
    $query = "SELECT * FROM berita WHERE slug = '$slug' AND status = 'publish'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi update views berita
function updateBeritaViews($conn, $id) {
    $query = "UPDATE berita SET views = views + 1 WHERE id = $id";
    mysqli_query($conn, $query);
}

// Fungsi ambil pengumuman aktif
function getActivePengumuman($conn, $limit = 5) {
    $today = date('Y-m-d');
    $query = "SELECT * FROM pengumuman 
              WHERE status = 'aktif' 
              AND tanggal_mulai <= '$today' 
              AND (tanggal_selesai >= '$today' OR tanggal_selesai IS NULL)
              ORDER BY prioritas DESC, created_at DESC 
              LIMIT $limit";
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi ambil galeri
function getGaleri($conn, $kategori = null, $limit = null) {
    $query = "SELECT * FROM galeri";
    
    if ($kategori) {
        $kategori = sanitize($conn, $kategori);
        $query .= " WHERE kategori = '$kategori'";
    }
    
    $query .= " ORDER BY created_at DESC";
    
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi ambil guru & staff
function getGuruStaff($conn, $status = null) {
    $query = "SELECT * FROM guru_staff";
    
    if ($status) {
        $status = sanitize($conn, $status);
        $query .= " WHERE status = '$status'";
    }
    
    $query .= " ORDER BY urutan ASC, nama ASC";
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi untuk excerpt/ringkasan text
function excerpt($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $text = substr($text, 0, strrpos($text, ' '));
    return $text . '...';
}

// Fungsi hitung total records
function countRecords($conn, $table, $where = '') {
    $query = "SELECT COUNT(*) as total FROM $table";
    if ($where) {
        $query .= " WHERE $where";
    }
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Fungsi ambil semua berita dengan paginasi
function getAllBerita($conn, $limit, $offset = 0) {
    $query = "SELECT * FROM berita WHERE status = 'publish' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi ambil semua galeri dengan paginasi
function getAllGaleri($conn, $limit, $offset = 0) {
    $query = "SELECT * FROM galeri ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi format tanggal
function formatTanggal($date_string) {
    $months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $date = new DateTime($date_string);
    $day = $date->format('d');
    $month = $months[(int)$date->format('m') - 1];
    $year = $date->format('Y');
    return $day . ' ' . $month . ' ' . $year;
}

?>