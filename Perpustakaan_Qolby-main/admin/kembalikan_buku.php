<?php
include __DIR__ . '/../koneksi.php';

// Amankan ID peminjaman dari URL
$id_peminjaman = isset($_GET['id_peminjaman']) ? mysqli_real_escape_string($koneksi, $_GET['id_peminjaman']) : '';

if (!empty($id_peminjaman)) {
    $tanggal_hari_ini = date('Y-m-d');

    // Mengubah tanggal dikembalikan dan status menjadi 'dikembalikan'
    $query = "UPDATE peminjaman SET 
                tanggal_dikembalikan = '$tanggal_hari_ini', 
                status = 'dikembalikan' 
              WHERE id_peminjaman = '$id_peminjaman'";
              
    $eksekusi = mysqli_query($koneksi, $query);

    if ($eksekusi) {
        echo "<script>
                alert('Buku berhasil ditandai sebagai dikembalikan!'); 
                window.location.href = 'index.php?page=data_peminjaman';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "'); 
                window.location.href = 'index.php?page=data_peminjaman';
              </script>";
    }
} else {
    echo "<script>
            alert('ID Peminjaman tidak ditemukan!'); 
            window.location.href = 'index.php?page=data_peminjaman';
          </script>";
}
?>