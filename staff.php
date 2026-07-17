<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$data_staff = mysqli_query($koneksi, "SELECT * FROM users WHERE role = 'staff' ORDER BY nama ASC");

$judul_halaman = 'Akun Staff';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="col-md-10 konten">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Akun Staff Gudang</h4>
        <a href="tambah_staff.php" class="btn btn-primary">+ Tambah Staff</a>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php
            if ($_GET['pesan'] == 'tambah') echo 'Akun staff baru berhasil dibuat.';
            if ($_GET['pesan'] == 'hapus') echo 'Akun staff berhasil dihapus.';
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['gagal']) && $_GET['gagal'] == 'hapus'): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            Akun ini nggak bisa dihapus karena sudah punya riwayat transaksi.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($stf = mysqli_fetch_assoc($data_staff)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($stf['nama']) ?></td>
                            <td><?= htmlspecialchars($stf['username']) ?></td>
                            <td><?= date('d-m-Y', strtotime($stf['created_at'])) ?></td>
                            <td>
                                <a href="hapus_staff.php?id=<?= $stf['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin mau hapus akun staff ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
