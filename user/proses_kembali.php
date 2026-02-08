<?php
// File: user/proses_kembali.php
session_start();
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if (isset($_GET['id'])) {
    $id_transaksi = clean_input($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Ambil data anggota
    $anggota_query = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE user_id='$user_id'");
    $anggota = mysqli_fetch_assoc($anggota_query);
    $id_anggota = $anggota['id_anggota'];

    // Cek apakah transaksi valid milik user ini
    $cek_transaksi = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi='$id_transaksi' AND id_anggota='$id_anggota' AND status='dipinjam'");
    $transaksi = mysqli_fetch_assoc($cek_transaksi);

    if ($transaksi) {
        $tanggal_kembali = date('Y-m-d');

        // Hitung denda jika terlambat
        $denda = 0;
        $tanggal_harus_kembali = strtotime($transaksi['tanggal_harus_kembali']);
        $tanggal_kembali_aktual = strtotime($tanggal_kembali);

        if ($tanggal_kembali_aktual > $tanggal_harus_kembali) {
            $selisih_hari = floor(($tanggal_kembali_aktual - $tanggal_harus_kembali) / (60 * 60 * 24));
            $denda = $selisih_hari * 1000; // Rp 1000 per hari
        }

        // Update status transaksi
        $query = "UPDATE transaksi SET tanggal_kembali='$tanggal_kembali', status='dikembalikan', denda='$denda' WHERE id_transaksi='$id_transaksi'";

        if (mysqli_query($conn, $query)) {
            // Kembalikan stok buku
            mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku='{$transaksi['id_buku']}'");

            $msg = "Buku berhasil dikembalikan!";
            if ($denda > 0) {
                $msg .= " Denda keterlambatan: Rp " . number_format($denda, 0, ',', '.');
            }

            echo "<script>alert('$msg'); window.location.href='transaksi.php';</script>";
        } else {
            echo "<script>alert('Gagal mengembalikan buku.'); window.location.href='transaksi.php';</script>";
        }
    } else {
        echo "<script>alert('Transaksi tidak valid.'); window.location.href='transaksi.php';</script>";
    }
} else {
    redirect('transaksi.php');
}
?>