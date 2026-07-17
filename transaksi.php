<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

// gabung transaksi masuk & keluar dari semua staff, urutkan dari yang terbaru
$sql = "SELECT 'masuk' AS jenis, tm.tanggal, b.nama_barang, tm.jumlah, u.nama AS nama_staff,
               s.nama_supplier AS keterangan
        FROM transaksi_masuk tm
        JOIN barang b ON tm.barang_id = b.id
        JOIN users u ON tm.user_id = u.id
        JOIN supplier s ON tm.supplier_id = s.id
        UNION ALL
        SELECT 'keluar' AS jenis, tk.tanggal, b.nama_barang, tk.jumlah, u.nama AS nama_staff,
               tk.keterangan
        FROM transaksi_keluar tk
        JOIN barang b ON tk.barang_id = b.id
        JOIN users u ON tk.user_id = u.id
        ORDER BY tanggal DESC";
$semua_transaksi = mysqli_query($koneksi, $sql);

$judul_halaman = 'Semua Transaksi';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Semua Transaksi</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (mysqli_num_rows($semua_transaksi) == 0): ?>
                <p class="text-muted mb-0">Belum ada transaksi sama sekali.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Staff</th>
                                <th>Supplier / Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($trx = mysqli_fetch_assoc($semua_transaksi)): ?>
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
                                <td><?= htmlspecialchars($trx['nama_staff']) ?></td>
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
