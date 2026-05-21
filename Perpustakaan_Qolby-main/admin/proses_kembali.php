<?php
include __DIR__ . '/../koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan ada parameter ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Update tanggal_dikembalikan menjadi tanggal dan waktu hari ini
    $query = "UPDATE peminjaman SET tanggal_dikembalikan = NOW() WHERE id = '$id'";
    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>
                alert('Buku berhasil ditandai sebagai dikembalikan!');
                window.location.href = 'daftar_peminjaman.php'; // Sesuaikan dengan nama file halaman tabelmu
              </script>";
    } else {
        echo "<script>
                alert('Gagal memproses pengembalian: " . mysqli_error($koneksi) . "');
                window.location.href = 'daftar_peminjaman.php';
              </script>";
    }
} else {
    header("Location: daftar_peminjaman.php");
}
?>
