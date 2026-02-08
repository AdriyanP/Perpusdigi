<?php
// File: admin/kelola_anggota.php
session_start();
require_once '../config/database.php';

if (!is_logged_in() || !is_admin()) {
    redirect('../login.php');
}

$error = '';
$success = '';

// Proses edit anggota
if (isset($_POST['edit'])) {
    $id_anggota = $_POST['id_anggota'];
    $nama = clean_input($_POST['nama']);
    $alamat = clean_input($_POST['alamat']);
    $no_telepon = clean_input($_POST['no_telepon']);
    $email = clean_input($_POST['email']);
    $status = clean_input($_POST['status']);

    $query = "UPDATE anggota SET nama='$nama', alamat='$alamat', no_telepon='$no_telepon', 
              email='$email', status='$status' WHERE id_anggota='$id_anggota'";

    if (mysqli_query($conn, $query)) {
        $success = "Data anggota berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate anggota: " . mysqli_error($conn);
    }
}

// Proses hapus anggota
if (isset($_GET['hapus'])) {
    $id_anggota = $_GET['hapus'];

    // Hapus user terkait juga
    $get_user_id = mysqli_query($conn, "SELECT user_id FROM anggota WHERE id_anggota='$id_anggota'");
    $user_data = mysqli_fetch_assoc($get_user_id);

    if ($user_data) {
        mysqli_query($conn, "DELETE FROM users WHERE id='{$user_data['user_id']}'");
    }

    if (mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota='$id_anggota'")) {
        $success = "Anggota berhasil dihapus!";
    } else {
        $error = "Gagal menghapus anggota: " . mysqli_error($conn);
    }
}

// Ambil data anggota
$anggota_query = "SELECT a.*, u.username FROM anggota a 
                  LEFT JOIN users u ON a.user_id = u.id 
                  ORDER BY a.id_anggota DESC";
$anggota_result = mysqli_query($conn, $anggota_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Admin Perpustakaan</title>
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

        <div class="card shadow-sm border-0 mb-4">
            <div
                class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold text-primary"><i class="bi bi-people me-2"></i>Daftar Anggota Perpustakaan
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Alamat</th>
                                <th>Tgl Daftar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($anggota_result)):
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td class="small"><?php echo $row['username'] ?? '-'; ?></td>
                                    <td class="fw-bold"><?php echo $row['nama']; ?></td>
                                    <td class="small"><?php echo $row['email'] ?? '-'; ?></td>
                                    <td class="small"><?php echo $row['no_telepon'] ?? '-'; ?></td>
                                    <td class="small text-truncate" style="max-width: 150px;"
                                        title="<?php echo $row['alamat']; ?>">
                                        <?php echo $row['alamat']; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_daftar'])); ?></td>
                                    <td>
                                        <?php if ($row['status'] == 'aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Non-Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="transaksi.php?id_anggota=<?php echo $row['id_anggota']; ?>"
                                                class="btn btn-info text-white" title="Lihat Transaksi">
                                                <i class="bi bi-clock-history"></i>
                                            </a>
                                            <button onclick='editAnggota(<?php echo json_encode($row); ?>)'
                                                class="btn btn-warning text-white" title="Edit"><i
                                                    class="bi bi-pencil"></i></button>
                                            <a href="?hapus=<?php echo $row['id_anggota']; ?>"
                                                onclick="return confirm('Yakin hapus anggota ini? User login terkait juga akan dihapus.')"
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

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="id_anggota" id="edit_id_anggota">

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="edit_nama" class="form-control" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telepon" id="edit_no_telepon" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Non-Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit" class="btn btn-success">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editAnggota(data) {
            document.getElementById('edit_id_anggota').value = data.id_anggota;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_email').value = data.email || '';
            document.getElementById('edit_no_telepon').value = data.no_telepon || '';
            document.getElementById('edit_alamat').value = data.alamat || '';
            document.getElementById('edit_status').value = data.status;

            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }
    </script>
</body>

</html>