<?php
include __DIR__ . '/../koneksi.php';

// 1. Tangkap ID Anggota dari URL (misal: edit_anggota.php?id=1)
$id_anggota = $_GET['id'] ?? '';

// 2. Ambil data lama anggota buat ditampilkan di form input
$query_lama = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = '$id_anggota'");
$data = mysqli_fetch_assoc($query_lama);

// Jika tombol "Simpan Perubahan" diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_anggota = $_POST["nama_anggota"] ?? '';
    $nama         = $_POST["nama"] ?? '';
    $alamat       = $_POST["alamat"] ?? '';
    $jk           = $_POST["jk"] ?? '';
    $gmail        = $_POST["gmail"] ?? '';
    $username     = $_POST["username"] ?? '';

    // 3. Query UPDATE khusus untuk tabel anggota
    $query_update = "UPDATE anggota SET 
                     nama_anggota='$nama_anggota', 
                     nama='$nama', 
                     alamat='$alamat', 
                     jk='$jk', 
                     gmail='$gmail', 
                     username='$username' 
                     WHERE id_anggota='$id_anggota'";

    $update = mysqli_query($koneksi, $query_update);

    if ($update) {
        // Redirect balik ke halaman daftar anggota (sesuaikan dengan nama page lu, misal: data_anggota)
        echo "<script>alert('Data Anggota Berhasil Diperbarui'); window.location.href = 'index.php?page=data_anggota';</script>";
    } else {
        echo "Gagal memperbarui data anggota: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Edit Anggota - Sistem Perpustakaan</title>
    <link href="../css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Data Anggota</h1>
            <div class="card mb-4">
                <div class="card-body">
      
                    <form method="post">
                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="nama_anggota" value="<?php echo $data['nama_anggota'] ?? ''; ?>" required />
                            <label>Nama Anggota (Lengkap)</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="nama" value="<?php echo $data['nama'] ?? ''; ?>" required />
                            <label>Nama Panggilan</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" type="text" name="username" value="<?php echo $data['username'] ?? ''; ?>" required />
                            <label>Username</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" type="email" name="gmail" value="<?php echo $data['gmail'] ?? ''; ?>" required />
                            <label>Gmail</label>
                        </div>

                        <div class="form-floating mb-3">
                            <select class="form-control" name="jk" required>
                                <option value="L" <?php echo (isset($data['jk']) && $data['jk'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="P" <?php echo (isset($data['jk']) && $data['jk'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                            <label>Jenis Kelamin</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="alamat" style="height: 100px" required><?php echo $data['alamat'] ?? ''; ?></textarea>
                            <label>Alamat</label>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="index.php?page=data_anggota" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>
</body>
</html>