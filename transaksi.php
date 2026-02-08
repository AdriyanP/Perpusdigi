<?php
// File: admin/transaksi.php
session_start();
require_once '../config/database.php';

if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$error = '';
$success = '';

// --- FITUR HAPUS TRANSAKSI ---
if (isset($_GET['hapus'])) {
    $id_hapus = clean_input($_GET['hapus']);
    
    // Cek data transaksi sebelum dihapus untuk mengembalikan stok jika buku belum kembali
    $cek_transaksi = mysqli_query($conn, "SELECT id_buku, status FROM transaksi WHERE id_transaksi='$id_hapus'");
    $data_transaksi = mysqli_fetch_assoc($cek_transaksi);
    
    if ($data_transaksi) {
        // Jika status masih dipinjam, kembalikan stok buku dulu
        if ($data_transaksi['status'] == 'dipinjam') {
            mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku='{$data_transaksi['id_buku']}'");
        }
        
        // Hapus data dari database
        if (mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi='$id_hapus'")) {
            $success = "Data transaksi berhasil dihapus!";
        } else {
            $error = "Gagal menghapus data: " . mysqli_error($conn);
        }
    }
}

// Proses peminjaman buku
if (isset($_POST['pinjam'])) {
    $id_anggota = clean_input($_POST['id_anggota']);
    $id_buku = clean_input($_POST['id_buku']);
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_harus_kembali = $_POST['tanggal_kembali'];

    $cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
    $buku = mysqli_fetch_assoc($cek_stok);

    if ($buku['stok'] > 0) {
        $query = "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, tanggal_harus_kembali, status) 
                  VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam', '$tanggal_harus_kembali', 'dipinjam')";

        if (mysqli_query($conn, $query)) {
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
            $success = "Peminjaman buku berhasil!";
        } else {
            $error = "Gagal meminjam buku: " . mysqli_error($conn);
        }
    } else {
        $error = "Stok buku habis!";
    }
}

// Proses pengembalian buku
if (isset($_GET['kembalikan'])) {
    $id_transaksi = $_GET['kembalikan'];
    $tanggal_kembali = date('Y-m-d');
    $transaksi_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi='$id_transaksi'"));

    if ($transaksi_data && $transaksi_data['status'] == 'dipinjam') {
        $denda = 0;
        $tgl_harus = strtotime($transaksi_data['tanggal_harus_kembali']);
        $tgl_kembali = strtotime($tanggal_kembali);

        if ($tgl_kembali > $tgl_harus) {
        $denda = 0;
}

        $query = "UPDATE transaksi SET tanggal_kembali='$tanggal_kembali', status='dikembalikan', denda='$denda' WHERE id_transaksi='$id_transaksi'";
        if (mysqli_query($conn, $query)) {
            mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku='{$transaksi_data['id_buku']}'");
            $success = "Buku berhasil dikembalikan!";
        }
    }
}

// Filter dan Pencarian
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : '';
$search_query = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$where = [];
if ($status_filter) $where[] = "t.status = '$status_filter'";
if ($search_query) $where[] = "(a.nama LIKE '%$search_query%' OR b.judul LIKE '%$search_query%')";
$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$transaksi_result = mysqli_query($conn, "SELECT t.*, a.nama as nama_anggota, b.judul as judul_buku FROM transaksi t 
    JOIN anggota a ON t.id_anggota = a.id_anggota JOIN buku b ON t.id_buku = b.id_buku 
    $where_sql ORDER BY t.id_transaksi DESC");

$anggota_list = mysqli_query($conn, "SELECT * FROM anggota WHERE status='aktif' ORDER BY nama");
$buku_list = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Peminjaman - Admin</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark mb-4 p-3" style="background: linear-gradient(135deg, #65ca66 0%, #20782d 100%);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">PerpusAdmin</a>
            <div class="ms-auto">
                <a class="btn btn-outline-light btn-sm" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo $error; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
                <form method="GET" class="row g-2">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="dipinjam" <?= $status_filter == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                            <option value="dikembalikan" <?= $status_filter == 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau judul..." value="<?= $search_query ?>">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white pt-3"><h5 class="fw-bold text-primary">Catat Pinjam</h5></div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="small text-muted">Anggota</label>
                                <select name="id_anggota" class="form-select" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    <?php while($a = mysqli_fetch_assoc($anggota_list)): ?>
                                        <option value="<?= $a['id_anggota'] ?>"><?= $a['nama'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted">Buku</label>
                                <select name="id_buku" class="form-select" required>
                                    <option value="">-- Pilih Buku --</option>
                                    <?php while($b = mysqli_fetch_assoc($buku_list)): ?>
                                        <option value="<?= $b['id_buku'] ?>"><?= $b['judul'] ?> (Stok: <?= $b['stok'] ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted">Tgl Pinjam</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted">Tgl Kembali</label>
                                <input type="date" name="tanggal_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                            </div>
                            <button type="submit" name="pinjam" class="btn btn-primary w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white pt-3"><h5 class="fw-bold text-primary">Riwayat Transaksi</h5></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Buku</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($transaksi_result)): ?>
                                    <tr>
                                        <td><strong><?= $row['nama_anggota'] ?></strong></td>
                                        <td class="small"><?= $row['judul_buku'] ?></td>
                                        <td>
                                            <span class="badge <?= $row['status']=='dipinjam'?'bg-warning text-dark':'bg-success' ?>">
                                                <?= ucfirst($row['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <?php if ($row['status'] == 'dipinjam'): ?>
                                                    <a href="?kembalikan=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-outline-success" onclick="return confirm('Selesaikan peminjaman?')">Kembali</a>
                                                <?php endif; ?>
                                                <a href="?hapus=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>