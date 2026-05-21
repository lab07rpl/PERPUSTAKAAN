<?php
include __DIR__ . '/../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_anggota = $_POST["id_anggota"] ?? ''; 
    $id_buku = $_POST["id_buku"] ?? ''; 
    $tanggal_pinjam = $_POST["tanggal_pinjam"] ?? '';
    $tanggal_dikembalikan = $_POST["tanggal_dikembalikan"] ?? '';

    // 1. Ambil Nama Peminjam dari tabel anggota
    $nama_peminjam = '';
    $cari_anggota = mysqli_query($koneksi, "SELECT nama FROM anggota WHERE id_anggota = '$id_anggota'");
    if ($row_anggota = mysqli_fetch_assoc($cari_anggota)) {
        $nama_peminjam = $row_anggota['nama'];
    }

    // 2. Ambil Judul Buku dari tabel buku
    $nama_buku = '';
    $cari_buku = mysqli_query($koneksi, "SELECT judul FROM buku WHERE id_buku = '$id_buku'");
    if ($row_buku = mysqli_fetch_assoc($cari_buku)) {
        $nama_buku = $row_buku['judul'];
    }

    // 3. Masukkan ke tabel peminjaman, kali ini kita set status default-nya sebagai 'dipinjam'
    $query = "INSERT INTO peminjaman 
              (id_anggota, id_buku, nama_peminjam, nama_buku, tanggal_pinjam, tanggal_dikembalikan, status)
              VALUES 
              ('$id_anggota', '$id_buku', '$nama_peminjam', '$nama_buku', '$tanggal_pinjam', '$tanggal_dikembalikan', 'dipinjam')";

    $insert = mysqli_query($koneksi, $query);

    if ($insert) {
        echo "<script>alert('Data peminjaman Berhasil Ditambahkan'); window.location.href = 'index.php?page=data_peminjaman';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Tambah Peminjaman - SB Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
       
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Tambah peminjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="admin/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah peminjaman</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-users me-1"></i> Form Tambah peminjaman
            </div>
            <div class="card-body">
                <form action="tambah_peminjaman.php" method="post">
                    <div class="form-floating mb-3">
                        <select class="form-control" name="id_anggota" required>
                            <option value="">Nama peminjam</option>
                            <?php
                            $data_anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
                            while($anggota = mysqli_fetch_array($data_anggota)){
                                echo "<option value='".$anggota['id_anggota']."'>".$anggota['nama']."</option>";
                            }
                            ?>
                        </select>
                        <label>Pilih Anggota</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-control" name="id_buku" required>
                            <option value="">Buku yang dipinjam</option>
                            <?php
                            $data_buku = mysqli_query($koneksi, "SELECT * FROM buku");
                          while($anggota = mysqli_fetch_array($data_anggota)){
    echo "<option value='".$anggota['id_anggota']."'>".$anggota['nama_anggota']."</option>";
}
                             while($buku = mysqli_fetch_array($data_buku)){
                                echo "<option value='".$buku['id_buku']."'>".$buku['judul']."</option>";
                            }
                            ?>
                        </select>
                        <label>Pilih Buku</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control" type="date" name="tanggal_pinjam" required />
                        <label>Tanggal Peminjaman</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="date" name="tanggal_dikembalikan" required />
                        <label>Tanggal Harus Kembali</label>
                    </div> 

                    <div class="d-flex justify-content-between mt-4">
                        <input type="submit" class="btn btn-primary" value="Tambah peminjaman">
                        <input type="reset" class="btn btn-danger" value="Reset">
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<footer class="py-4 bg-light mt-auto">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between small">
            <div class="text-muted">Copyright &copy; Your Website 2023</div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="../js/scripts.js"></script>
</body>
</html>