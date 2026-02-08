<?php
// File: user/pilih_menu.php
session_start();
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (is_admin()) {
    redirect('../admin/dashboard.php');
}

// Pencarian buku
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';

// Query buku
$query = "SELECT * FROM buku WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (judul LIKE '%$search%' OR pengarang LIKE '%$search%' OR penerbit LIKE '%$search%')";
}

if (!empty($kategori_filter)) {
    $query .= " AND kategori = '$kategori_filter'";
}

$query .= " ORDER BY judul ASC";
$buku_result = mysqli_query($conn, $query);

// Ambil kategori untuk filter
$kategori_query = mysqli_query($conn, "SELECT DISTINCT kategori FROM buku ORDER BY kategori");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Perpustakaan Digital</title>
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

        .book-card {
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .book-header {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-user-primary mb-4 p-3">
        <div class="container-fluid container">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-book-half me-2"></i> Perpustakaan (User)</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm ms-2" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Cari Buku</h5>
                    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i
                            class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard</a>
                </div>
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                placeholder="Cari judul, pengarang, atau penerbit..."
                                value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php
                            mysqli_data_seek($kategori_query, 0);
                            while ($kat = mysqli_fetch_assoc($kategori_query)):
                                ?>
                                <option value="<?php echo $kat['kategori']; ?>" <?php echo $kategori_filter == $kat['kategori'] ? 'selected' : ''; ?>>
                                    <?php echo $kat['kategori']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="submit" class="btn btn-success"
                            style="background-color: #48bb78; border-color: #48bb78;">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (mysqli_num_rows($buku_result) > 0): ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
                <?php while ($buku = mysqli_fetch_assoc($buku_result)): ?>
                    <div class="col">
                        <div class="card book-card border-0 shadow-sm h-100">
                            <div class="book-header rounded-top">
                                <h5 class="card-title mb-0 fw-bold"><?php echo $buku['judul']; ?></h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled mb-0 small">
                                    <li class="mb-2 d-flex align-items-start text-muted">
                                        <i class="bi bi-upc-scan me-2 text-success"></i>
                                        <span><strong>Kode:</strong> <?php echo $buku['kode_buku']; ?></span>
                                    </li>
                                    <li class="mb-2 d-flex align-items-start text-muted">
                                        <i class="bi bi-person me-2 text-success"></i>
                                        <span><strong>Pengarang:</strong> <?php echo $buku['pengarang']; ?></span>
                                    </li>
                                    <li class="mb-2 d-flex align-items-start text-muted">
                                        <i class="bi bi-building me-2 text-success"></i>
                                        <span><strong>Penerbit:</strong> <?php echo $buku['penerbit']; ?></span>
                                    </li>
                                    <li class="mb-2 d-flex align-items-start text-muted">
                                        <i class="bi bi-calendar me-2 text-success"></i>
                                        <span><strong>Tahun:</strong> <?php echo $buku['tahun_terbit']; ?></span>
                                    </li>
                                    <li class="mb-2 d-flex align-items-start text-muted">
                                        <i class="bi bi-tag me-2 text-success"></i>
                                        <span><strong>Kategori:</strong> <?php echo $buku['kategori']; ?></span>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-footer bg-white border-top-0 pb-3 pt-0">
                                <?php if ($buku['stok'] > 5): ?>
                                    <span class="badge bg-success w-100 py-2 mb-2"><i class="bi bi-check-circle me-1"></i> Tersedia
                                        (<?php echo $buku['stok']; ?>)</span>
                                <?php elseif ($buku['stok'] > 0): ?>
                                    <span class="badge bg-warning text-dark w-100 py-2 mb-2"><i
                                            class="bi bi-exclamation-triangle me-1"></i> Terbatas
                                        (<?php echo $buku['stok']; ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger w-100 py-2 mb-2"><i class="bi bi-x-circle me-1"></i> Habis</span>
                                <?php endif; ?>

                                <?php if ($buku['stok'] > 0): ?>
                                    <button type="button" class="btn btn-outline-primary w-100 btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#confirmModal" data-id="<?php echo $buku['id_buku']; ?>"
                                        data-judul="<?php echo htmlspecialchars($buku['judul']); ?>"
                                        data-pengarang="<?php echo htmlspecialchars($buku['pengarang']); ?>"
                                        data-penerbit="<?php echo htmlspecialchars($buku['penerbit']); ?>"
                                        data-tahun="<?php echo $buku['tahun_terbit']; ?>">
                                        <i class="bi bi-journal-plus me-1"></i> Pinjam Buku
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100 btn-sm" disabled>
                                        <i class="bi bi-journal-x me-1"></i> Tidak Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-journal-x text-muted display-1"></i>
                <h3 class="mt-3 text-muted">Tidak ada buku ditemukan</h3>
                <p class="text-muted">Coba ubah kata kunci pencarian atau filter kategori Anda</p>
                <a href="pilih_menu.php" class="btn btn-outline-success mt-2">Reset Pencarian</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Konfirmasi Peminjaman -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-user-primary text-white">
                    <h5 class="modal-title" id="confirmModalLabel"><i
                            class="bi bi-journal-bookmark-fill me-2"></i>Konfirmasi Peminjaman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin meminjam buku ini?</p>
                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body">
                            <h5 class="fw-bold mb-2 text-primary" id="modal-judul"></h5>
                            <ul class="list-unstyled mb-0 small text-muted">
                                <li><strong>Pengarang:</strong> <span id="modal-pengarang"></span></li>
                                <li><strong>Penerbit:</strong> <span id="modal-penerbit"></span></li>
                                <li><strong>Tahun:</strong> <span id="modal-tahun"></span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="alert alert-info small mb-0">
                        <i class="bi bi-info-circle me-1"></i> Durasi peminjaman adalah 7 hari.
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" action="proses_pinjam.php">
                        <input type="hidden" name="id_buku" id="modal-id-buku">
                        <button type="submit" class="btn btn-success"
                            style="background-color: #48bb78; border-color: #48bb78;">
                            <i class="bi bi-check-circle me-1"></i> Konfirmasi Pinjam
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var confirmModal = document.getElementById('confirmModal');
        confirmModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            var button = event.relatedTarget;

            // Extract info from data-* attributes
            var id = button.getAttribute('data-id');
            var judul = button.getAttribute('data-judul');
            var pengarang = button.getAttribute('data-pengarang');
            var penerbit = button.getAttribute('data-penerbit');
            var tahun = button.getAttribute('data-tahun');

            // Update the modal's content.
            var modalJudul = confirmModal.querySelector('#modal-judul');
            var modalPengarang = confirmModal.querySelector('#modal-pengarang');
            var modalPenerbit = confirmModal.querySelector('#modal-penerbit');
            var modalTahun = confirmModal.querySelector('#modal-tahun');
            var modalIdBuku = confirmModal.querySelector('#modal-id-buku');

            modalJudul.textContent = judul;
            modalPengarang.textContent = pengarang;
            modalPenerbit.textContent = penerbit;
            modalTahun.textContent = tahun;
            modalIdBuku.value = id;
        });
    </script>
</body>

</html>