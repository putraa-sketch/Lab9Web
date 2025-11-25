<?php
// Cek ID
if (!isset($_GET['id'])) {
    header('Location: index.php?page=user/list');
    exit;
}

$id = (int)$_GET['id'];

// Ambil data untuk mendapatkan nama file gambar
$sql = "SELECT gambar FROM data_barang WHERE id_barang = '$id'";
$result = query($sql);

if (countRows($result) > 0) {
    $data = fetch($result);
    
    // Hapus file gambar jika ada
    if (!empty($data['gambar']) && file_exists($data['gambar'])) {
        unlink($data['gambar']);
    }
    
    // Hapus data dari database
    $sql_delete = "DELETE FROM data_barang WHERE id_barang = '$id'";
    
    if (query($sql_delete)) {
        header('Location: index.php?page=user/list&status=deleted');
    } else {
        header('Location: index.php?page=user/list&status=err');
    }
} else {
    header('Location: index.php?page=user/list&status=err');
}

exit;
?>