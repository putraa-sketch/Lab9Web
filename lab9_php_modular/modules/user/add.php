<?php
$page_title = "Tambah Barang";

// Proses form submit
if (isset($_POST['submit'])) {
    $nama = escape($_POST['nama']);
    $kategori = escape($_POST['kategori']);
    $harga_jual = (int)$_POST['harga_jual'];
    $harga_beli = (int)$_POST['harga_beli'];
    $stok = (int)$_POST['stok'];
    $gambar = null;
    
    // Handle upload gambar
    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] == 0) {
        $file_gambar = $_FILES['file_gambar'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        
        // Validasi tipe file
        if (in_array($file_gambar['type'], $allowed_types)) {
            // Buat nama file unique
            $filename = time() . '_' . str_replace(' ', '_', $file_gambar['name']);
            $destination_dir = 'gambar/';
            
            // Buat folder jika belum ada
            if (!is_dir($destination_dir)) {
                mkdir($destination_dir, 0755, true);
            }
            
            $destination = $destination_dir . $filename;
            
            // Upload file
            if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
                $gambar = $destination;
            }
        }
    }
    
    // Query INSERT
    $sql = "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) 
            VALUES ('$nama', '$kategori', '$harga_jual', '$harga_beli', '$stok', '$gambar')";
    
    if (query($sql)) {
        header('Location: index.php?page=user/list&status=ok');
        exit;
    } else {
        $error = "Gagal menyimpan data!";
    }
}
?>

<div class="page-header">
    <h2>➕ Tambah Barang Baru</h2>
</div>

<?php if (isset($error)): ?>
<div class="alert alert-error">
    <p>❌ <?php echo $error; ?></p>
</div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data" class="form-modern">
        <div class="form-grid">
            <div class="form-group">
                <label for="nama">Nama Barang <span class="required">*</span></label>
                <input type="text" 
                       id="nama" 
                       name="nama" 
                       placeholder="Masukkan nama barang" 
                       required 
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="kategori">Kategori <span class="required">*</span></label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Komputer">Komputer</option>
                    <option value="Hand Phone">Hand Phone</option>
                    <option value="Aksesoris">Aksesoris</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="harga_beli">Harga Beli <span class="required">*</span></label>
                <input type="number" 
                       id="harga_beli" 
                       name="harga_beli" 
                       placeholder="0" 
                       min="0" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="harga_jual">Harga Jual <span class="required">*</span></label>
                <input type="number" 
                       id="harga_jual" 
                       name="harga_jual" 
                       placeholder="0" 
                       min="0" 
                       required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="stok">Stok <span class="required">*</span></label>
            <input type="number" 
                   id="stok" 
                   name="stok" 
                   placeholder="0" 
                   min="0" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="file_gambar">Gambar Produk</label>
            <input type="file" 
                   id="file_gambar" 
                   name="file_gambar" 
                   accept="image/*">
            <small class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</small>
        </div>
        
        <div class="form-actions">
            <button type="submit" name="submit" class="btn btn-primary">
                💾 Simpan Data
            </button>
            <a href="index.php?page=user/list" class="btn btn-secondary">
                ↩️ Kembali
            </a>
        </div>
    </form>
</div>

<div class="form-info">
    <h4>ℹ️ Petunjuk Pengisian:</h4>
    <ul>
        <li>Field yang bertanda <span class="required">*</span> wajib diisi</li>
        <li>Harga beli harus lebih kecil dari harga jual</li>
        <li>Upload gambar dalam format JPG, PNG, atau GIF</li>
        <li>Pastikan semua data diisi dengan benar sebelum menyimpan</li>
    </ul>
</div>