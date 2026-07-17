<?php
$role_halaman = 'staff';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// riwayat transaksi yang diinput staff ini aja
$sql = "SELECT 'masuk' AS jenis, tm.tanggal, b.nama_barang, tm.jumlah, s.nama_supplier AS keterangan
        FROM transaksi_masuk tm
        JOIN barang b ON tm.barang_id = b.id
        JOIN supplier s ON tm.supplier_id = s.id
        WHERE tm.user_id = ?
        UNION ALL
        SELECT 'keluar' AS jenis, tk.tanggal, b.nama_barang, tk.jumlah, tk.keterangan
        FROM transaksi_keluar tk
        JOIN barang b ON tk.barang_id = b.id
        WHERE tk.user_id = ?
        ORDER BY tanggal DESC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$riwayat = mysqli_stmt_get_result($stmt);

$judul_halaman = 'Riwayat Transaksi Saya';
include '../includes/header.php';
include '../includes/sidebar_staff.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Riwayat Transaksi Saya</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (mysqli_num_rows($riwayat) == 0): ?>
                <p class="text-muted mb-0">Kamu belum pernah input transaksi.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Supplier / Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($trx = mysqli_fetch_assoc($riwayat)): ?>
                            <tr>
                                <td><?= date('d-m-Y H:i', strtotime($trx['tanggal'])) ?></td>
                                <td>
                                    <?php if ($trx['jenis'] == 'masuk'): ?>
                                        <span class="badge bg-success">Masuk</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($trx['nama_barang']) ?></td>
                                <td><?= $trx['jumlah'] ?></td>
                                <td><?= htmlspecialchars($trx['keterangan'] ?? '-') ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
