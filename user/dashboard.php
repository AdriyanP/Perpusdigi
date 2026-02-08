<?php
// File: user/dashboard.php
session_start();
require_once '../config/database.php';

// Cek login dan role user
if (!is_logged_in()) {
    redirect('../login.php');
}

if (is_admin()) {
    redirect('../admin/dashboard.php');
}

// Ambil data anggota
$user_id = $_SESSION['user_id'];
$anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE user_id='$user_id'");
$anggota = mysqli_fetch_assoc($anggota_query);

// Statistik user
$total_pinjam = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as total FROM transaksi WHERE id_anggota='{$anggota['id_anggota']}' AND status='dipinjam'"
))['total'];

$total_riwayat = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as total FROM transaksi WHERE id_anggota='{$anggota['id_anggota']}'"
))['total'];

$total_denda = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT SUM(denda) as total FROM transaksi WHERE id_anggota='{$anggota['id_anggota']}'"
))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Perpustakaan</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css"> -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .bg-user-primary {
            background-color: #48bb78 !important;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%) !important;
        }

        .text-user-primary {
            color: #48bb78 !important;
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
    <nav class="navbar navbar-expand-lg navbar-dark bg-user-primary mb-4 p-3">
        <div class="container-fluid container">
            <a class="navbar-brand" href="#"><i class="bi bi-book-half me-2"></i> Perpustakaan Digital</a>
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
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body p-4">
                <h2 class="h4 mb-1">Selamat Datang, <?php echo $anggota['nama']; ?>!</h2>
                <div class="d-flex align-items-center gap-3 mt-2">
                    <span class="badge <?php echo $anggota['status'] == 'aktif' ? 'bg-success' : 'bg-danger'; ?> fs-6">
                        Status: <?php echo ucfirst($anggota['status']); ?>
                    </span>
                    <small class="text-muted">Member sejak:
                        <?php echo date('d F Y', strtotime($anggota['tanggal_daftar'])); ?></small>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card bg-primary text-white h-100 stat-card" style="background-color: #48bb78 !important;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Sedang Dipinjam</h6>
                                <h2 class="my-2 display-6 fw-bold"><?php echo $total_pinjam; ?></h2>
                            </div>
                            <i class="bi bi-book fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Riwayat</h6>
                                <h2 class="my-2 display-6 fw-bold"><?php echo $total_riwayat; ?></h2>
                            </div>
                            <i class="bi bi-clock-history fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark h-100 stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Denda</h6>
                                <h2 class="my-2 display-6 fw-bold fs-4">Rp
                                    <?php echo number_format($total_denda, 0, ',', '.'); ?>
                                </h2>
                            </div>
                            <i class="bi bi-cash-coin fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="mb-3 border-bottom pb-2">Menu Utama</h4>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6">
                <a href="pilih_menu.php" class="card h-100 menu-card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <div class="icon-large text-user-primary"><i class="bi bi-search"></i></div>
                        <h5 class="card-title">Daftar Buku</h5>
                        <p class="card-text text-muted">Cari dan lihat koleksi buku perpustakaan.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="transaksi.php" class="card h-100 menu-card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <div class="icon-large text-warning"><i class="bi bi-journal-check"></i></div>
                        <h5 class="card-title">Peminjaman Saya</h5>
                        <p class="card-text text-muted">Lihat status buku yang sedang dipinjam dan riwayat.</p>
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