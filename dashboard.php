<?php
$role_halaman = 'staff';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM barang"))['jml'];
$stok_menipis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM barang WHERE stok < 10"))['jml'];

// transaksi hari ini yang diinput staff ini
$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($koneksi, "SELECT
    (SELECT COUNT(*) FROM transaksi_masuk WHERE user_id = ? AND DATE(tanggal) = CURDATE()) +
    (SELECT COUNT(*) FROM transaksi_keluar WHERE user_id = ? AND DATE(tanggal) = CURDATE()) AS jml");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$transaksi_hari_ini = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['jml'];

// daftar semua barang (read-only buat staff)
$data_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");

$judul_halaman = 'Dashboard Staff';
include '../includes/header.php';
include '../includes/sidebar_staff.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Dashboard</h4>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-ringkasan shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Total Barang</div>
                        <h3 class="mb-0"><?= $total_barang ?></h3>
                        <small class="text-muted">jenis barang terdaftar</small>
                    </div>
                    <i class="bi bi-box-seam ikon-ringkasan text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-ringkasan menipis shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Stok Menipis</div>
                        <h3 class="mb-0"><?= $stok_menipis ?></h3>
                        <small class="text-muted">barang dengan stok &lt; 10</small>
                    </div>
                    <i class="bi bi-exclamation-triangle ikon-ringkasan text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-ringkasan transaksi shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted">Transaksi Saya Hari Ini</div>
                        <h3 class="mb-0"><?= $transaksi_hari_ini ?></h3>
                        <small class="text-muted">yang kamu input hari ini</small>
                    </div>
                    <i class="bi bi-arrow-left-right ikon-ringkasan text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong><i class="bi bi-box-seam"></i> Daftar Barang &amp; Stok</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($brg = mysqli_fetch_assoc($data_barang)): ?>
                        <tr>
                            <td><?= htmlspecialchars($brg['kode_barang']) ?></td>
                            <td><?= htmlspecialchars($brg['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($brg['kategori']) ?></td>
                            <td><?= htmlspecialchars($brg['satuan']) ?></td>
                            <td>
                                <?php if ($brg['stok'] < 10): ?>
                                    <span class="badge bg-danger"><?= $brg['stok'] ?> (menipis)</span>
                                <?php else: ?>
                                    <?= $brg['stok'] ?>
                                <?php endif; ?>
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
