<?php
$role_halaman = 'staff';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$pesan_error = '';
$pesan_sukses = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $barang_id = (int) $_POST['barang_id'];
    $supplier_id = (int) $_POST['supplier_id'];
    $jumlah = (int) $_POST['jumlah'];
    $user_id = $_SESSION['user_id'];

    if ($barang_id == 0 || $supplier_id == 0) {
        $pesan_error = 'Barang dan supplier harus dipilih dulu.';
    } elseif ($jumlah <= 0) {
        $pesan_error = 'Jumlah harus lebih dari 0 ya.';
    } else {
        // simpan transaksi masuk
        $stmt = mysqli_prepare($koneksi, "INSERT INTO transaksi_masuk (barang_id, supplier_id, user_id, jumlah) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiii", $barang_id, $supplier_id, $user_id, $jumlah);

        if (mysqli_stmt_execute($stmt)) {
            // stok barang langsung nambah
            $stmt = mysqli_prepare($koneksi, "UPDATE barang SET stok = stok + ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ii", $jumlah, $barang_id);
            mysqli_stmt_execute($stmt);
            $pesan_sukses = 'Barang masuk berhasil dicatat, stok sudah bertambah.';
        } else {
            $pesan_error = 'Data gagal disimpan, coba lagi ya.';
        }
    }
}

// data buat dropdown
$data_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
$data_supplier = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY nama_supplier ASC");

$judul_halaman = 'Barang Masuk';
include '../includes/header.php';
include '../includes/sidebar_staff.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Input Barang Masuk</h4>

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
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- pilih supplier --</option>
                        <?php while ($sup = mysqli_fetch_assoc($data_supplier)): ?>
                            <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['nama_supplier']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Barang Masuk</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
