<?php
$page_title = "Ubah Barang";

// Cek ID
if (!isset($_GET['id'])) {
    header('Location: index.php?page=user/list');
    exit;
}

$id = (int)$_GET['id'];

// Ambil data berdasarkan ID
$sql = "SELECT * FROM data_barang WHERE id_barang = '$id'";
$result = query($sql);

if (countRows($result) == 0) {
    echo '<div class="alert alert-error">❌ Data tidak ditemukan!</div>';
    echo '<a href="index.php?page=user/list" class="btn">Kembali</a>';
    exit;
}

$data = fetch($result);

// Proses form submit
if (isset($_POST['submit'])) {
    $nama = escape($_POST['nama']);
    $kategori = escape($_POST['kategori']);
    $harga_jual = (int)$_POST['harga_jual'];
    $harga_beli = (int)$_POST['harga_beli'];
    $stok = (int)$_POST['stok'];
    $gambar_lama = escape($_POST['gambar_lama']);
    $gambar = $gambar_lama;
    
    // Handle upload gambar baru
    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] == 0) {
        $file_gambar = $_FILES['file_gambar'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        
        if (in_array($file_gambar['type'], $allowed_types)) {
            $filename = time() . '_' . str_replace(' ', '_', $file_gambar['name']);
            $destination_dir = 'gambar/';
            
            if (!is_dir($destination_dir)) {
                mkdir($destination_dir, 0755, true);
            }
            
            $destination = $destination_dir . $filename;
            
            if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
                // Hapus gambar lama
                if (!empty($gambar_lama) && file_exists($gambar_lama)) {
                    unlink($gambar_lama);
                }
                $gambar = $destination;
            }
        }
    }
    
    // Query UPDATE
    $sql = "UPDATE data_barang SET 
            nama = '$nama',
            kategori = '$kategori',
            harga_jual = '$harga_jual',
            harga_beli = '$harga_beli',
            stok = '$stok',
            gambar = '$gambar'
            WHERE id_barang = '$id'";
    
    if (query($sql)) {
        header('Location: index.php?page=user/list&status=ok');
        exit;
    } else {
        $error = "Gagal mengupdate data!";
    }
}
?>

<div class="page-header">
    <h2>✏️ Ubah Data Barang</h2>
</div>

<?php if (isset($error)): ?>
<div class="alert alert-error">
    <p>❌ <?php echo $error; ?></p>
</div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data" class="form-modern">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($data['gambar']); ?>">
        
        <div class="form-grid">
            <div class="form-group">
                <label for="nama">Nama Barang <span class="required">*</span></label>
                <input type="text" 
                       id="nama" 
                       name="nama" 
                       value="<?php echo htmlspecialchars($data['nama']); ?>"
                       placeholder="Masukkan nama barang" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="kategori">Kategori <span class="required">*</span></label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Elektronik" <?php echo ($data['kategori'] == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                    <option value="Komputer" <?php echo ($data['kategori'] == 'Komputer') ? 'selected' : ''; ?>>Komputer</option>
                    <option value="Hand Phone" <?php echo ($data['kategori'] == 'Hand Phone') ? 'selected' : ''; ?>>Hand Phone</option>
                    <option value="Aksesoris" <?php echo ($data['kategori'] == 'Aksesoris') ? 'selected' : ''; ?>>Aksesoris</option>
                    <option value="Lainnya" <?php echo ($data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="harga_beli">Harga Beli <span class="required">*</span></label>
                <input type="number" 
                       id="harga_beli" 
                       name="harga_beli" 
                       value="<?php echo $data['harga_beli']; ?>"
                       min="0" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="harga_jual">Harga Jual <span class="required">*</span></label>
                <input type="number" 
                       id="harga_jual" 
                       name="harga_jual" 
                       value="<?php echo $data['harga_jual']; ?>"
                       min="0" 
                       required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="stok">Stok <span class="required">*</span></label>
            <input type="number" 
                   id="stok" 
                   name="stok" 
                   value="<?php echo $data['stok']; ?>"
                   min="0" 
                   required>
        </div>
        
        <div class="form-group">
            <label>Gambar Saat Ini</label>
            <?php if (!empty($data['gambar']) && file_exists($data['gambar'])): ?>
                <div class="current-image">
                    <img src="<?php echo htmlspecialchars($data['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($data['nama']); ?>"
                         style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                </div>
            <?php else: ?>
                <p class="text-muted">Tidak ada gambar</p>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="file_gambar">Upload Gambar Baru (Opsional)</label>
            <input type="file" 
                   id="file_gambar" 
                   name="file_gambar" 
                   accept="image/*">
            <small class="form-text">Kosongkan jika tidak ingin mengubah gambar</small>
        </div>
        
        <div class="form-actions">
            <button type="submit" name="submit" class="btn btn-primary">
                💾 Simpan Perubahan
            </button>
            <a href="index.php?page=user/list" class="btn btn-secondary">
                ↩️ Kembali
            </a>
        </div>
    </form>
</div>