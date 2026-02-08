<?php
// File: admin/dashboard.php
session_start();
require_once '../config/database.php';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

// Statistik
$total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota"))['total'];
$total_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE status='dipinjam'"))['total'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"))['total'];

// Ambil 5 transaksi terbaru
$latest_transaksi = mysqli_query($conn, "SELECT t.*, a.nama as nama_anggota, b.judul as judul_buku 
                                         FROM transaksi t
                                         JOIN anggota a ON t.id_anggota = a.id_anggota
                                         JOIN buku b ON t.id_buku = b.id_buku
                                         ORDER BY t.id_transaksi DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css"> -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .stat-card {
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .menu-card {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
            color: inherit;
        }

        .icon-large {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 p-3"
        style="background: linear-gradient(135deg, #65ca66 0%, #20782d 100%) !important;">
        <div class="container-fluid container">
            <a class="navbar-brand" href="#"><i class="bi bi-book-half me-2"></i> PerpusAdmin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="text-white">Halo, <?php echo $_SESSION['nama_lengkap']; ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h4 mb-1">Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?>!</h2>
                <p class="text-muted mb-0">Dashboard Administrator Perpustakaan</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card bg-primary text-white h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Buku</h6>
                                <h2 class="my-2 display-6 fw-bold"><?php echo $total_buku; ?></h2>
                            </div>
                            <i class="bi bi-book fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Anggota</h6>
                                <h2 class="my-2 display-6 fw-bold"><?php echo $total_anggota; ?></h2>
                            </div>
                            <i class="bi bi-people fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Sedang Dipinjam</h6>
                                <h2 class="my-2 display-6 fw-bold"><?php echo $total_pinjam; ?></h2>
                            </div>
                            <i class="bi bi-journal-album fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Transaksi</h6>
                                <h2 class="my-2 display-6 fw-bold"><?php echo $total_transaksi; ?></h2>
                            </div>
                            <i class="bi bi-arrow-left-right fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold text-dark mb-0">Catatan Transaksi Terbaru</h5>
                <a href="transaksi.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($latest_transaksi) > 0):
                                while($row = mysqli_fetch_assoc($latest_transaksi)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td class="fw-bold"><?php echo $row['nama_anggota']; ?></td>
                                <td><?php echo $row['judul_buku']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'dipinjam'): ?>
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada data transaksi.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <h4 class="mb-3 border-bottom pb-2">Menu Utama</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <a href="kelola_buku.php" class="card h-100 menu-card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <div class="icon-large text-primary"><i class="bi bi-journal-bookmark"></i></div>
                        <h5 class="card-title">Kelola Buku</h5>
                        <p class="card-text text-muted">Tambah, edit, dan hapus data buku perpustakaan.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="kelola_anggota.php" class="card h-100 menu-card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <div class="icon-large text-success"><i class="bi bi-person-lines-fill"></i></div>
                        <h5 class="card-title">Kelola Anggota</h5>
                        <p class="card-text text-muted">Manajemen data anggota dan status keanggotaan.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="transaksi.php" class="card h-100 menu-card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <div class="icon-large text-warning"><i class="bi bi-arrow-repeat"></i></div>
                        <h5 class="card-title">Transaksi</h5>
                        <p class="card-text text-muted">Proses peminjaman dan pengembalian buku.</p>
                    </div>
                </a>
            </div>
        </div>

        <footer class="mt-5 text-center text-muted py-3">
            <small>&copy; 2026 Perpustakaan Digital. All rights reserved.</small>
        </footer>
    </div>

    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>