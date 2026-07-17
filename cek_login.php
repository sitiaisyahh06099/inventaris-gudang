<?php
// Cek session login, dipanggil di paling atas tiap halaman admin/staff
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Cek role sesuai folder halamannya
// $role_halaman diset di tiap halaman sebelum include file ini
if (isset($role_halaman) && $_SESSION['role'] != $role_halaman) {
    // kalau rolenya nggak cocok, lempar balik ke dashboard dia sendiri
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../staff/dashboard.php");
    }
    exit;
}
