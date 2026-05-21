<?php
include __DIR__ . '/../koneksi.php';

$id_peminjaman = $_GET['id'] ?? '';

$query_lama = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
$data = mysqli_fetch_assoc($query_lama);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_dikembalikan = $_POST['tanggal_dikembalikan'];

    $nama_peminjam = '';
    $cari_anggota = mysqli_query($koneksi, "SELECT nama FROM anggota WHERE id_anggota = '$id_anggota'");
    if ($row_anggota = mysqli_fetch_assoc($cari_anggota)) {
        $nama_peminjam = $row_anggota['nama'];
    }

  
    $nama_buku = '';
    $cari_buku = mysqli_query($koneksi, "SELECT judul FROM buku WHERE id_buku = '$id_buku'");
    if ($row_buku = mysqli_fetch_assoc($cari_buku)) {
        $nama_buku = $row_buku['judul'];
    }

   
    $query_update = "UPDATE peminjaman SET 
                     id_anggota='$id_anggota', 
                     id_buku='$id_buku', 
                     nama_peminjam='$nama_peminjam',
                     nama_buku='$nama_buku',
                     tanggal_pinjam='$tanggal_pinjam', 
                     tanggal_dikembalikan='$tanggal_dikembalikan' 
                     WHERE id_peminjaman='$id_peminjaman'";

    $update = mysqli_query($koneksi, $query_update);

    if ($update) {
      
        echo "<script>alert('Data Berhasil Diperbarui'); window.location.href = 'index.php?page=data_peminjaman';</script>";
    } else {
        echo "Gagal memperbarui: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Edit Peminjaman - Sistem Perpustakaan</title>
    <link href="../css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Data Peminjaman</h1>
            <div class="card mb-4">
                <div class="card-body">
      
                    <form method="post" enctype="multipart/form-data">
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="id_anggota" value="<?php echo $data['id_anggota'] ?? ''; ?>" required />
                            <label>ID Anggota</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="id_buku" value="<?php echo $data['id_buku'] ?? ''; ?>" required />
                            <label>ID Buku</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="date" name="tanggal_pinjam" value="<?php echo $data['tanggal_pinjam'] ?? ''; ?>" required />
                            <label>Tanggal Pinjam</label>
                        </div>
       
                        
                        <div class="form-floating mb-3">
                            <input class="form-control" type="date" name="tanggal_dikembalikan" value="<?php echo $data['tanggal_dikembalikan'] ?? ''; ?>" required />
                            <label>Tanggal Dikembalikan</label>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="index.php?page=data_peminjaman" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>