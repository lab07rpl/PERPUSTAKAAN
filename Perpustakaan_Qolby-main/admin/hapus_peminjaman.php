<?php
include __DIR__ . '/../koneksi.php';

// Tangkap ID yang dikirim dari tombol
$id = $_GET['id'] ?? '';

if ($id) {
    // KUNCI PERBAIKAN: Hapus berdasarkan id_peminjaman
    $query = "DELETE FROM peminjaman WHERE id_peminjaman = '$id'";
    $hapus = mysqli_query($koneksi, $query);

    if ($hapus) {   
        echo "<script>alert('Data peminjaman berhasil dihapus!'); window.location.href = 'index.php?page=data_peminjaman';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "'); window.location.href = 'index.php?page=data_peminjaman';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location.href = 'index.php?page=data_peminjaman';</script>";
}
?>