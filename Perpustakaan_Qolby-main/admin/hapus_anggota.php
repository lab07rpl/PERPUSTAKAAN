<?php
include __DIR__ . '/../koneksi.php';


$id = $_GET['id'] ?? '';

if (!empty($id)) {
   
    $query = "DELETE FROM anggota WHERE id_anggota = '$id'";
    $hapus = mysqli_query($koneksi, $query);

    if ($hapus) {
      
        echo "<script>alert('Data Berhasil Dihapus'); window.location.href = 'index.php';</script>";
    } else {
    
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
} else {
    
    header("Location: index.php");
}
?>