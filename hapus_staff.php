<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// pastikan yang dihapus cuma akun staff, akun admin jangan sampai kehapus
$stmt = mysqli_prepare($koneksi, "DELETE FROM users WHERE id = ? AND role = 'staff'");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: staff.php?pesan=hapus");
} else {
    // gagal biasanya karena staff-nya udah punya transaksi (foreign key)
    header("Location: staff.php?gagal=hapus");
}
exit;
