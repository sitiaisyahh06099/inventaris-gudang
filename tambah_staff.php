<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($nama) || empty($username) || empty($password)) {
        $pesan_error = 'Semua kolom wajib diisi ya.';
    } elseif (strlen($password) < 6) {
        $pesan_error = 'Password minimal 6 karakter biar aman.';
    } else {
        // cek username jangan sampai dobel
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $pesan_error = 'Username sudah dipakai, pilih yang lain.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'staff')");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $password_hash);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: staff.php?pesan=tambah");
                exit;
            } else {
                $pesan_error = 'Data gagal disimpan, coba lagi ya.';
            }
        }
    }
}

$judul_halaman = 'Tambah Staff';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Tambah Akun Staff</h4>

    <div class="card shadow-sm" style="max-width: 500px;">
        <div class="card-body">
            <?php if ($pesan_error != ''): ?>
                <div class="alert alert-danger"><?= $pesan_error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="staff.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
