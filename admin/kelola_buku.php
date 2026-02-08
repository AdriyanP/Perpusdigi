<?php
// File: admin/kelola_buku.php
session_start();
require_once '../config/database.php';

// Cek login dan role admin
if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$error = '';
$success = '';

// Proses tambah buku
if (isset($_POST['tambah'])) {
    $kode_buku = clean_input($_POST['kode_buku']);
    $judul = clean_input($_POST['judul']);
    $pengarang = clean_input($_POST['pengarang']);
    $penerbit = clean_input($_POST['penerbit']);
    $tahun_terbit = clean_input($_POST['tahun_terbit']);
    $kategori = clean_input($_POST['kategori']);
    $stok = clean_input($_POST['stok']);

    $query = "INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun_terbit, kategori, stok) 
              VALUES ('$kode_buku', '$judul', '$pengarang', '$penerbit', '$tahun_terbit', '$kategori', '$stok')";

    if (mysqli_query($conn, $query)) {
        $success = "Buku berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan buku: " . mysqli_error($conn);
    }
}

// Proses edit buku
if (isset($_POST['edit'])) {
    $id_buku = $_POST['id_buku'];
    $kode_buku = clean_input($_POST['kode_buku']);
    $judul = clean_input($_POST['judul']);
    $pengarang = clean_input($_POST['pengarang']);
    $penerbit = clean_input($_POST['penerbit']);
    $tahun_terbit = clean_input($_POST['tahun_terbit']);
    $kategori = clean_input($_POST['kategori']);
    $stok = clean_input($_POST['stok']);

    $query = "UPDATE buku SET kode_buku='$kode_buku', judul='$judul', pengarang='$pengarang', 
              penerbit='$penerbit', tahun_terbit='$tahun_terbit', kategori='$kategori', stok='$stok' 
              WHERE id_buku='$id_buku'";

    if (mysqli_query($conn, $query)) {
        $success = "Buku berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate buku: " . mysqli_error($conn);
    }
}

// Proses hapus buku
if (isset($_GET['hapus'])) {
    $id_buku = $_GET['hapus'];
    $query = "DELETE FROM buku WHERE id_buku='$id_buku'";

    if (mysqli_query($conn, $query)) {
        $success = "Buku berhasil dihapus!";
    } else {
        $error = "Gagal menghapus buku: " . mysqli_error($conn);
    }
}

// Ambil data buku
$buku_query = "SELECT * FROM buku ORDER BY id_buku DESC";
$buku_result = mysqli_query($conn, $buku_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin Perpustakaan</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css"> -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 p-3"
        style="background: linear-gradient(135deg, #65ca66 0%, #20782d 100%) !important;">
        <div class="container-fluid container">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-book-half me-2"></i> PerpusAdmin</a>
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
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h5 class="card-title fw-bold text-primary"><i class="bi bi-plus-circle me-2"></i>Tambah Buku
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Kode Buku</label>
                                <input type="text" name="kode_buku" class="form-control" required
                                    placeholder="Contoh: B001">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Judul Buku</label>
                                <input type="text" name="judul" class="form-control" required
                                    placeholder="Judul Lengkap">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Pengarang</label>
                                    <input type="text" name="pengarang" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control" required>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Tahun</label>
                                    <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted">Stok</label>
                                    <input type="number" name="stok" class="form-control" min="0" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Kategori</label>
                                <input type="text" name="kategori" class="form-control" required
                                    placeholder="Fiksi/Sains/dll">
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="tambah" class="btn btn-primary"><i
                                        class="bi bi-save me-2"></i>Simpan Buku</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div
                        class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="card-title fw-bold text-primary"><i class="bi bi-list-ul me-2"></i>Daftar Buku</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Judul</th>
                                        <th>Pengarang</th>
                                        <th>Tahun</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($buku_result)):
                                        ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span
                                                    class="badge bg-light text-dark border"><?php echo $row['kode_buku']; ?></span>
                                            </td>
                                            <td class="fw-bold"><?php echo $row['judul']; ?></td>
                                            <td class="small text-muted"><?php echo $row['pengarang']; ?></td>
                                            <td><?php echo $row['tahun_terbit']; ?></td>
                                            <td>
                                                <?php if ($row['stok'] > 0): ?>
                                                    <span class="badge bg-success"><?php echo $row['stok']; ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Habis</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button onclick='editBuku(<?php echo json_encode($row); ?>)'
                                                        class="btn btn-warning text-white" title="Edit"><i
                                                            class="bi bi-pencil"></i></button>
                                                    <a href="?hapus=<?php echo $row['id_buku']; ?>"
                                                        onclick="return confirm('Yakin hapus buku ini?')"
                                                        class="btn btn-danger" title="Hapus"><i class="bi bi-trash"></i></a>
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

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="id_buku" id="edit_id_buku">

                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Kode Buku</label>
                                <input type="text" name="kode_buku" id="edit_kode_buku" class="form-control" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Kategori</label>
                                <input type="text" name="kategori" id="edit_kategori" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul" id="edit_judul" class="form-control" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Pengarang</label>
                                <input type="text" name="pengarang" id="edit_pengarang" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penerbit</label>
                                <input type="text" name="penerbit" id="edit_penerbit" class="form-control" required>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun_terbit" id="edit_tahun_terbit" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" id="edit_stok" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit" class="btn btn-success">Update Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editBuku(data) {
            document.getElementById('edit_id_buku').value = data.id_buku;
            document.getElementById('edit_kode_buku').value = data.kode_buku;
            document.getElementById('edit_judul').value = data.judul;
            document.getElementById('edit_pengarang').value = data.pengarang;
            document.getElementById('edit_penerbit').value = data.penerbit;
            document.getElementById('edit_tahun_terbit').value = data.tahun_terbit;
            document.getElementById('edit_kategori').value = data.kategori;
            document.getElementById('edit_stok').value = data.stok;

            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }
    </script>
</body>

</html>