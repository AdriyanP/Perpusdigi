<?php
// File: user/transaksi.php
session_start();
require_once '../config/database.php';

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

// Ambil transaksi user
$transaksi_query = "SELECT t.*, b.judul, b.kode_buku, b.pengarang 
                    FROM transaksi t
                    JOIN buku b ON t.id_buku = b.id_buku
                    WHERE t.id_anggota = '{$anggota['id_anggota']}'
                    ORDER BY t.id_transaksi DESC";
$transaksi_result = mysqli_query($conn, $transaksi_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Saya - Perpustakaan Digital</title>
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

        .nav-tabs .nav-link.active {
            color: #48bb78;
            border-bottom-color: #48bb78;
            font-weight: bold;
        }

        .nav-tabs .nav-link {
            color: #666;
        }

        .loan-card {
            border-left: 5px solid #48bb78;
        }

        .loan-card.overdue {
            border-left-color: #dc3545;
        }

        .loan-card.returned {
            border-left-color: #6c757d;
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
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <ul class="nav nav-tabs nav-fill flex-grow-1" id="peminjamanTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="active-tab" data-bs-toggle="tab"
                                data-bs-target="#active-content" type="button" role="tab"><i
                                    class="bi bi-journal-bookmark me-2"></i>Sedang Dipinjam</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="history-tab" data-bs-toggle="tab"
                                data-bs-target="#history-content" type="button" role="tab"><i
                                    class="bi bi-clock-history me-2"></i>Riwayat
                                Pengembalian</button>
                        </li>
                    </ul>
                    <a href="dashboard.php" class="btn btn-outline-secondary ms-3"><i class="bi bi-arrow-left me-1"></i>
                        Kembali</a>
                </div>

                <div class="tab-content" id="peminjamanTabContent">
                    <div class="tab-pane fade show active" id="active-content" role="tabpanel">
                        <?php
                        $has_active = false;
                        mysqli_data_seek($transaksi_result, 0);
                        while ($row = mysqli_fetch_assoc($transaksi_result)):
                            if ($row['status'] == 'dipinjam'):
                                $has_active = true;
                                $is_terlambat = strtotime($row['tanggal_harus_kembali']) < strtotime(date('Y-m-d'));
                                $sisa_hari = floor((strtotime($row['tanggal_harus_kembali']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                                ?>

                                <?php if ($is_terlambat): ?>
                                    <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2"></i>
                                        <div>
                                            <strong>Perhatian:</strong> Buku "<?php echo $row['judul']; ?>" sudah melewati batas
                                            waktu pengembalian.
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div
                                    class="card mb-3 shadow-sm border-0 loan-card <?php echo $is_terlambat ? 'overdue' : ''; ?>">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-primary mb-1"><?php echo $row['judul']; ?></h5>
                                        <p class="card-text text-muted small mb-3">
                                            <span class="me-3"><i class="bi bi-upc-scan me-1"></i>
                                                <?php echo $row['kode_buku']; ?></span>
                                            <span><i class="bi bi-person me-1"></i> <?php echo $row['pengarang']; ?></span>
                                        </p>

                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <small class="text-muted d-block">Tanggal Pinjam</small>
                                                <span class="fw-medium"><i class="bi bi-calendar3 me-1 text-primary"></i>
                                                    <?php echo date('d F Y', strtotime($row['tanggal_pinjam'])); ?></span>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block">Harus Kembali</small>
                                                <span
                                                    class="fw-medium <?php echo $is_terlambat ? 'text-danger' : 'text-success'; ?>">
                                                    <i class="bi bi-calendar-check me-1"></i>
                                                    <?php echo date('d F Y', strtotime($row['tanggal_harus_kembali'])); ?>
                                                </span>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted d-block">Status</small>
                                                <?php if ($is_terlambat): ?>
                                                    <span class="badge bg-danger mb-2">Terlambat <?php echo abs($sisa_hari); ?>
                                                        hari</span>
                                                <?php elseif ($sisa_hari <= 2): ?>
                                                    <span class="badge bg-warning text-dark mb-2">Segera kembali
                                                        (<?php echo $sisa_hari; ?> hari lagi)</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success mb-2">Aktif (<?php echo $sisa_hari; ?> hari
                                                        lagi)</span>
                                                <?php endif; ?>

                                                <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                                    data-bs-toggle="modal" data-bs-target="#returnModal"
                                                    data-id="<?php echo $row['id_transaksi']; ?>"
                                                    data-judul="<?php echo htmlspecialchars($row['judul']); ?>"
                                                    data-denda="<?php echo $is_terlambat ? ($sisa_hari * -1 * 1000) : 0; ?>">
                                                    <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endif;
                        endwhile;

                        if (!$has_active):
                            ?>
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-journal-check display-1"></i>
                                <h4 class="mt-3">Tidak ada buku yang sedang dipinjam</h4>
                                <p>Anda belum meminjam buku apapun saat ini.</p>
                                <a href="pilih_menu.php" class="btn btn-outline-success">Cari Buku</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane fade" id="history-content" role="tabpanel">
                        <?php
                        $has_history = false;
                        mysqli_data_seek($transaksi_result, 0);
                        while ($row = mysqli_fetch_assoc($transaksi_result)):
                            if ($row['status'] == 'dikembalikan'):
                                $has_history = true;
                                ?>
                                <div class="card mb-3 shadow-sm border-0 loan-card returned">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-dark mb-1"><?php echo $row['judul']; ?></h5>
                                        <p class="card-text text-muted small mb-3">
                                            <span class="me-3"><i class="bi bi-upc-scan me-1"></i>
                                                <?php echo $row['kode_buku']; ?></span>
                                            <span><i class="bi bi-person me-1"></i> <?php echo $row['pengarang']; ?></span>
                                        </p>

                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <small class="text-muted d-block">Tanggal Pinjam</small>
                                                <span
                                                    class="fw-medium"><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></span>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block">Tanggal Kembali</small>
                                                <span
                                                    class="fw-medium text-success"><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></span>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block">Denda</small>
                                                <span
                                                    class="fw-bold <?php echo $row['denda'] > 0 ? 'text-danger' : 'text-muted'; ?>">
                                                    <?php echo $row['denda'] > 0 ? 'Rp ' . number_format($row['denda'], 0, ',', '.') : '-'; ?>
                                                </span>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block">Status</small>
                                                <span class="badge bg-secondary">Selesai</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endif;
                        endwhile;

                        if (!$has_history):
                            ?>
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-clock-history display-1"></i>
                                <h4 class="mt-3">Belum ada riwayat</h4>
                                <p>Riwayat peminjaman yang sudah selesai akan muncul di sini.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Pengembalian -->
    <div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="returnModalLabel"><i class="bi bi-arrow-return-left me-2"></i>Konfirmasi Pengembalian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin mengembalikan buku ini?</p>
                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body">
                            <h5 class="fw-bold mb-2 text-primary" id="return-judul"></h5>
                            <div id="denda-info" class="alert alert-warning small mb-0 d-none">
                                <i class="bi bi-exclamation-triangle me-1"></i> Estimasi Denda: <strong>Rp <span id="return-denda"></span></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="confirm-return-btn" class="btn btn-danger">
                        <i class="bi bi-check-circle me-1"></i> Ya, Kembalikan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var returnModal = document.getElementById('returnModal');
        returnModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var judul = button.getAttribute('data-judul');
            var denda = parseInt(button.getAttribute('data-denda'));
            
            var modalJudul = returnModal.querySelector('#return-judul');
            var modalDendaSpan = returnModal.querySelector('#return-denda');
            var dendaInfo = returnModal.querySelector('#denda-info');
            var confirmBtn = returnModal.querySelector('#confirm-return-btn');

            modalJudul.textContent = judul;
            confirmBtn.href = "proses_kembali.php?id=" + id;

            if (denda > 0) {
                modalDendaSpan.textContent = new Intl.NumberFormat('id-ID').format(denda);
                dendaInfo.classList.remove('d-none');
            } else {
                dendaInfo.classList.add('d-none');
            }
        });
    </script>
</body>
</html>