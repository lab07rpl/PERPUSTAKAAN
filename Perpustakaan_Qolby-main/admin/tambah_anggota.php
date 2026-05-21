<?php
include __DIR__ . '/../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_anggota = $_POST["nama_anggota"] ?? '';
    $alamat = $_POST["alamat"] ?? '';
    $jk = $_POST["jk"] ?? '';
    $gmail = $_POST["gmail"] ?? '';
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';
    $nama = $_POST["nama"] ?? '';
  
    $query = "INSERT INTO anggota 
    (nama_anggota, alamat, jk, gmail, username, password, nama)
    VALUES 
    ('$nama_anggota', '$alamat', '$jk', '$gmail', '$username', '$password', '$nama')";

    $insert = mysqli_query($koneksi, $query);

    if ($insert) {
        echo "<script>alert('Data Anggota Berhasil Ditambahkan'); window.location.href = '../admin/index.php';</script>";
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
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - SB Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
       
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Tambah Anggota</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah Anggota</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-users me-1"></i> Form Tambah Anggota
            </div>
            <div class="card-body">
                <form action="tambah_anggota.php" method="post">
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="nama_anggota" placeholder="Nama" />
                        <label>Nama Lengkap</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="alamat" placeholder="Alamat" />
                        <label>Alamat</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-control" name="jk">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <label>Jenis Kelamin</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="gmail" placeholder="Email" />
                        <label>Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="username" placeholder="Username" />
                        <label>Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="password" name="password" placeholder="Password" />
                        <label>Password</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" type="text" name="nama" placeholder="Nama Lengkap" />
                        <label>Nama Lengkap</label>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <input type="submit" class="btn btn-primary" value="Tambah Anggota">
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
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="../assets/demo/chart-area-demo.js"></script>
        <script src="../assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="../js/datatables-simple-demo.js"></script>
    </body>
</html>