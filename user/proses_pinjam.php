<?php
// File: user/proses_pinjam.php
session_start();
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_buku'])) {
    $id_buku = clean_input($_POST['id_buku']);
    $user_id = $_SESSION['user_id'];

    // Ambil data anggota
    $anggota_query = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE user_id='$user_id'");
    $anggota = mysqli_fetch_assoc($anggota_query);
    $id_anggota = $anggota['id_anggota'];

    // Cek stok buku
    $cek_stok = mysqli_query($conn, "SELECT stok, judul FROM buku WHERE id_buku='$id_buku'");
    $buku = mysqli_fetch_assoc($cek_stok);

    if ($buku && $buku['stok'] > 0) {
        // Cek apakah user sedang meminjam buku yang sama
        $cek_pinjam = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_anggota='$id_anggota' AND id_buku='$id_buku' AND status='dipinjam'");

        if (mysqli_num_rows($cek_pinjam) > 0) {
            echo "<script>alert('Anda sedang meminjam buku ini. Harap kembalikan terlebih dahulu.'); window.location.href='pilih_menu.php';</script>";
        } else {
            $tanggal_pinjam = date('Y-m-d');
            $tanggal_harus_kembali = date('Y-m-d', strtotime('+7 days'));

            // Insert transaksi
            $query = "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, tanggal_harus_kembali, status) 
                      VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam', '$tanggal_harus_kembali', 'dipinjam')";

            if (mysqli_query($conn, $query)) {
                // Kurangi stok
                mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
                echo "<script>alert('Peminjaman berhasil! Silakan ambil buku di perpustakaan.'); window.location.href='transaksi.php';</script>";
            } else {
                echo "<script>alert('Gagal memproses peminjaman.'); window.location.href='pilih_menu.php';</script>";
            }
        }
    } else {
        echo "<script>alert('Stok buku habis!'); window.location.href='pilih_menu.php';</script>";
    }
} else {
    redirect('pilih_menu.php');
}
?>