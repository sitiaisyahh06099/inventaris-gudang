<?php
$role_halaman = 'staff';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$pesan_error = '';
$pesan_sukses = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barang_id = (int) $_POST['barang_id'];
    $jumlah = (int) $_POST['jumlah'];
    $keterangan = trim($_POST['keterangan']);
    $user_id = $_SESSION['user_id'];

    if ($barang_id == 0) {
        $pesan_error = 'Barangnya dipilih dulu ya.';
    } elseif ($jumlah <= 0) {
        $pesan_error = 'Jumlah harus lebih dari 0 ya.';
    } else {
        // cek dulu stoknya cukup atau nggak
        $stmt = mysqli_prepare($koneksi, "SELECT nama_barang, stok FROM barang WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $barang_id);
        mysqli_stmt_execute($stmt);
        $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$barang) {
            $pesan_error = 'Barangnya nggak ketemu, coba pilih ulang.';
        } elseif ($barang['stok'] < $jumlah) {
            $pesan_error = 'Stok ' . htmlspecialchars($barang['nama_barang']) . ' cuma sisa ' . $barang['stok'] . ', nggak cukup buat keluar ' . $jumlah . '.';
        } else {
            // stok cukup, simpan transaksi keluar
            $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi_keluar (barang_id, user_id, jumlah, keterangan) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iiis", $barang_id, $user_id, $jumlah, $keterangan);

            if (mysqli_stmt_execute($stmt)) {
                // stok barang langsung berkurang
                $stmt = mysqli_prepare($koneksi, "UPDATE barang SET stok = stok - ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ii", $jumlah, $barang_id);
                mysqli_stmt_execute($stmt);
                $pesan_sukses = 'Barang keluar berhasil dicatat, stok sudah dikurangi.';
            } else {
                $pesan_error = 'Data gagal disimpan, coba lagi ya.';
            }
        }
    }
}

// data buat dropdown
$data_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");

$judul_halaman = 'Barang Keluar';
include '../includes/header.php';
include '../includes/sidebar_staff.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Input Barang Keluar</h4>

    <div class="card shadow-sm" style="max-width: 600px;">
        <div class="card-body">
            <?php if ($pesan_error != ''): ?>
                <div class="alert alert-danger"><?= $pesan_error ?></div>
            <?php endif; ?>
            <?php if ($pesan_sukses != ''): ?>
                <div class="alert alert-success"><?= $pesan_sukses ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Pilih Barang</label>
                    <select name="barang_id" class="form-select" required>
                        <option value="">-- pilih barang --</option>
                        <?php while ($brg = mysqli_fetch_assoc($data_barang)): ?>
                            <option value="<?= $brg['id'] ?>">
                                <?= htmlspecialchars($brg['kode_barang'] . ' - ' . $brg['nama_barang']) ?> (stok: <?= $brg['stok'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan (opsional)</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="misal: buat pesanan #123">
                </div>
                <button type="submit" class="btn btn-warning">Simpan Barang Keluar</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
