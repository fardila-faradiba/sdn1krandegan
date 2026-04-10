<?php
// Konfigurasi Database SD Negeri 1 Krandegan
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sdn1_krandegan');

// Koneksi Database
function connectDB() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conn) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }
    
    mysqli_set_charset($conn, "utf8mb4");
    return $conn;
}

// Fungsi untuk menutup koneksi
function closeDB($conn) {
    mysqli_close($conn);
}

// Fungsi untuk sanitasi input
function sanitize($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fungsi untuk membuat slug
function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}

// Fungsi untuk upload file
function uploadFile($file, $target_dir, $allowed_types = array('jpg', 'jpeg', 'png', 'gif')) {
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Cek apakah file adalah gambar
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return array('status' => false, 'message' => 'File bukan gambar.');
    }
    
    // Cek ukuran file (max 2MB)
    if ($file["size"] > 2000000) {
        return array('status' => false, 'message' => 'Ukuran file terlalu besar. Max 2MB.');
    }
    
    // Cek format file
    if(!in_array($imageFileType, $allowed_types)) {
        return array('status' => false, 'message' => 'Format file tidak diizinkan.');
    }
    
    // Generate nama file unik
    $new_filename = uniqid() . '_' . time() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return array('status' => true, 'filename' => $new_filename);
    } else {
        return array('status' => false, 'message' => 'Gagal upload file.');
    }
}

// Fungsi untuk delete file
function deleteFile($filename, $directory) {
    $file_path = $directory . $filename;
    if(file_exists($file_path)) {
        unlink($file_path);
        return true;
    }
    return false;
}
?>