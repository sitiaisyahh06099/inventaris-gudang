<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// ambil nama file foto dulu sebelum barangnya dihapus dari database
$stmt_foto = mysqli_prepare($koneksi, "SELECT foto FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt_foto, "i", $id);
mysqli_stmt_execute($stmt_foto);
$hasil_foto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_foto));

// barang yang udah punya transaksi nggak boleh dihapus (kena foreign key)
$stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    // barang berhasil dihapus, ikutan hapus file fotonya kalau ada
    // barang berhasil dihapus, ikutan hapus file fotonya kalau ada
    if ($hasil_foto && !empty($hasil_foto['foto']) && file_exists('../assets/img/barang/' . $hasil_foto['foto'])) {
        unlink('../assets/img/barang/' . $hasil_foto['foto']);
    }
    header("Location: barang.php?pesan=hapus");
} else {
    header("Location: barang.php?gagal=hapus");
}
exit;
