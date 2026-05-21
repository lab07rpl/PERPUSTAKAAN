<?php
include __DIR__ . '/../koneksi.php';


$id_buku = $_GET['id'];


$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id = '$id_buku'");
$data = mysqli_fetch_assoc($query);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if (!empty($foto)) {
   
        move_uploaded_file($tmp, "../images/admin/cover/" . $foto);
        $update = mysqli_query($koneksi, "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun_terbit', foto='$foto' WHERE id='$id_buku'");
    } else {

        $update = mysqli_query($koneksi, "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun_terbit' WHERE id='$id_buku'");
    }

    if ($update) {
        echo "<script>alert('Data Berhasil Diperbarui'); window.location.href = 'index.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Edit Buku - Sistem Perpustakaan</title>
    <link href="../css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Data Buku</h1>
            <div class="card mb-4">
                <div class="card-body">
                    
                    <form method="post" enctype="multipart/form-data">
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="judul" value="<?php echo $data['judul']; ?>" required />
                            <label>Judul Buku</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="penulis" value="<?php echo $data['penulis']; ?>" required />
                            <label>Penulis</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="penerbit" value="<?php echo $data['penerbit']; ?>" required />
                            <label>Penerbit</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" type="number" name="tahun_terbit" value="<?php echo $data['tahun_terbit']; ?>" required />
                            <label>Tahun Terbit</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Sampul (Kosongkan jika tidak ingin ganti)</label><br>
                            <img src="../images/admin/cover/<?php echo $data['foto']; ?>" width="100" class="mb-2">
                            <input class="form-control" type="file" name="foto" />
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>