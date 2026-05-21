<?php
include __DIR__ . '/../koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Daftar Peminjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="admin/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Daftar Peminjaman</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-users me-1"></i>
                Data Peminjaman
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Nama Buku</th>
                            <th>Tanggal Balik</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Nama Buku</th>
                            <th>Tanggal Balik</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM peminjaman");
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($query)) {
                            // Menentukan warna badge berdasarkan status
                            $status = $data['status'] ?? 'dipinjam'; // Default jika database kosong
                            $badge_color = ($status == 'dikembalikan') ? 'bg-success' : 'bg-warning text-dark';
                            
                            echo "<tr>
                                    <td>" . $no++ . "</td>
                                    <td>" . $data['nama_peminjam'] . "</td>
                                    <td>" . $data['tanggal_pinjam'] . "</td>
                                    <td>" . $data['nama_buku'] . "</td>
                                    <td>" . ($data['tanggal_dikembalikan'] ? $data['tanggal_dikembalikan'] : '-') . "</td>
                                    <td><span class='badge $badge_color'>" . ucfirst($status) . "</span></td>
                                    <td>";
                                    
                                    // Tombol 'Dikembalikan' hanya muncul jika statusnya masih 'dipinjam'
                                    if ($status != 'dikembalikan') {
                                        echo "<a href='kembalikan_buku.php?id_peminjaman=" . $data['id_peminjaman'] . "' class='btn btn-sm btn-success me-1' onclick='return confirm(\"Apakah buku ini sudah benar-benar dikembalikan?\")'>Dikembalikan</a>";
                                    }

                                    echo "<a href='edit_peminjaman.php?id=" . $data['id_peminjaman'] . "' class='btn btn-sm btn-primary me-1'>Edit</a>
                                         <a href='hapus_peminjaman.php?id=" . $data['id_peminjaman'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus peminjaman ini?\")'>Hapus</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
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