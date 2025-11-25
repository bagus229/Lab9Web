<?php
// Ambil ID barang dari parameter URL
$id_barang = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Ambil data barang (hanya untuk mendapatkan nama file gambar)
$query_data = mysqli_query($conn, "SELECT gambar FROM data_barang WHERE id_barang = $id_barang");
$data = mysqli_fetch_assoc($query_data);

if (!$data) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location='index.php?page=user/list';</script>";
    exit;
}

$gambar = $data['gambar'];

// 2. Hapus file gambar dari server (jika file ada)
if ($gambar && file_exists($gambar)) {
    unlink($gambar);
}

// 3. Hapus data dari database
$query_delete = "DELETE FROM data_barang WHERE id_barang = $id_barang";

if (mysqli_query($conn, $query_delete)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php?page=user/list';</script>";
} else {
    echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.location='index.php?page=user/list';</script>";
}
?>