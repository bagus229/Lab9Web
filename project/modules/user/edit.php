<?php
// Ambil ID barang dari parameter URL
$id_barang = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Ambil data barang yang akan diedit
$query_data = mysqli_query($conn, "SELECT * FROM data_barang WHERE id_barang = $id_barang");
$data = mysqli_fetch_assoc($query_data);

// Cek jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location='index.php?page=user/list';</script>";
    exit;
}
?>

<h2>Edit Barang: <?= htmlspecialchars($data['nama']) ?></h2>

<form method="post" enctype="multipart/form-data">
    
    <label>Nama Barang:</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>"><br><br>

    <label>Kategori:</label><br>
    <select name="kategori">
        <option value="Komputer" <?= ($data['kategori'] == 'Komputer') ? 'selected' : '' ?>>Komputer</option>
        <option value="Elektronik" <?= ($data['kategori'] == 'Elektronik') ? 'selected' : '' ?>>Elektronik</option>
        <option value="Hand Phone" <?= ($data['kategori'] == 'Hand Phone') ? 'selected' : '' ?>>Hand Phone</option>
    </select><br><br>

    <label>Harga Jual:</label><br>
    <input type="number" name="harga_jual" value="<?= htmlspecialchars($data['harga_jual']) ?>"><br><br>

    <label>Harga Beli:</label><br>
    <input type="number" name="harga_beli" value="<?= htmlspecialchars($data['harga_beli']) ?>"><br><br>

    <label>Stok:</label><br>
    <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']) ?>"><br><br>

    <label>Gambar Saat Ini:</label><br>
    <?php if ($data['gambar']): ?>
        <img src="<?= htmlspecialchars($data['gambar']) ?>" width="100"><br>
        <small>Biarkan kosong jika tidak ingin mengubah gambar.</small>
    <?php else: ?>
        <small>Tidak ada gambar saat ini.</small>
    <?php endif; ?><br>

    <label>Ganti File Gambar:</label><br>
    <input type="file" name="file_gambar"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
// 2. Proses Update Data
if (isset($_POST['update'])) {

    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga_jual = mysqli_real_escape_string($conn, $_POST['harga_jual']);
    $harga_beli = mysqli_real_escape_string($conn, $_POST['harga_beli']);
    $stok       = mysqli_real_escape_string($conn, $_POST['stok']);
    
    $gambar_lama = $data['gambar'];
    $gambar_baru = $gambar_lama;

    // A. Proses upload gambar baru (jika ada)
    if ($_FILES['file_gambar']['error'] == 0 && $_FILES['file_gambar']['size'] > 0) {
        
        // Hapus gambar lama (jika ada)
        if ($gambar_lama && file_exists($gambar_lama)) {
            unlink($gambar_lama);
        }

        // Upload gambar baru
        $filename = str_replace(' ', '_', $_FILES['file_gambar']['name']);
        $target_path = "gambar/$filename";
        
        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $target_path)) {
            $gambar_baru = $target_path;
        } else {
             // Jika gagal upload, gunakan gambar lama
            $gambar_baru = $gambar_lama; 
            echo "<script>alert('Gagal mengupload gambar baru!');</script>";
        }
    }

    // B. Buat query UPDATE
    $query_update = "UPDATE data_barang SET 
        nama='$nama', 
        kategori='$kategori', 
        harga_jual='$harga_jual', 
        harga_beli='$harga_beli', 
        stok='$stok', 
        gambar='$gambar_baru' 
        WHERE id_barang = $id_barang";

    // C. Eksekusi query
    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php?page=user/list';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($conn) . "');</script>";
    }
}
?>