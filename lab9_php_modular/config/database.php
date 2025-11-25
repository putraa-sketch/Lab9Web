<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'latihan1');

// Koneksi Database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek Koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset untuk mencegah masalah encoding
mysqli_set_charset($conn, "utf8");

/**
 * Fungsi untuk menjalankan query
 */
function query($sql) {
    global $conn;
    return mysqli_query($conn, $sql);
}

/**
 * Fungsi untuk fetch single data
 */
function fetch($result) {
    return mysqli_fetch_assoc($result);
}

/**
 * Fungsi untuk fetch all data
 */
function fetchAll($result) {
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Fungsi untuk escape string (mencegah SQL injection)
 */
function escape($string) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($string));
}

/**
 * Fungsi untuk menghitung jumlah rows
 */
function countRows($result) {
    return mysqli_num_rows($result);
}
?>