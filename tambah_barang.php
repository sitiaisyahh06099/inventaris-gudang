<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = trim($_POST['kode_barang']);
    $nama_barang = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $satuan = trim($_POST['satuan']);
    $stok = (int) $_POST['stok'];
    $harga = (float) $_POST['harga'];
    $nama_foto = null;

    if (empty($kode_barang) || empty($nama_barang) || empty($kategori) || empty($satuan)) {
        $pesan_error = 'Semua kolom wajib diisi ya.';
    } elseif ($stok < 0 || $harga < 0) {
        $pesan_error = 'Stok dan harga nggak boleh minus.';
    } else {
        // proses upload foto kalau ada file yang dipilih
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
            $tipe_ok = ['image/jpeg', 'image/png', 'image/webp'];
            $ukuran_maks = 2 * 1024 * 1024; // 2MB

            $cek_tipe = mime_content_type($_FILES['foto']['tmp_name']);

            if (!in_array($cek_tipe, $tipe_ok)) {
                $pesan_error = 'Foto harus format JPG, PNG, atau WEBP ya.';
            } elseif ($_FILES['foto']['size'] > $ukuran_maks) {
                $pesan_error = 'Ukuran foto maksimal 2MB.';
            } else {
                $ekstensi = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $nama_foto = 'barang_' . uniqid() . '.' . strtolower($ekstensi);
                $folder_tujuan = '../assets/img/barang/' . $nama_foto;

                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $folder_tujuan)) {
                    $pesan_error = 'Foto gagal diupload, coba lagi ya.';
                    $nama_foto = null;
                }
            }
        }

        // cek kode barang jangan sampai dobel
        if ($pesan_error == '') {
            $stmt = mysqli_prepare($koneksi, "SELECT id FROM barang WHERE kode_barang = ?");
            mysqli_stmt_bind_param($stmt, "s", $kode_barang);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $pesan_error = 'Kode barang sudah dipakai, ganti kode lain.';
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO barang (kode_barang, nama_barang, kategori, satuan, stok, harga, foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssids", $kode_barang, $nama_barang, $kategori, $satuan, $stok, $harga, $nama_foto);

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: barang.php?pesan=tambah");
                    exit;
                } else {
                    $pesan_error = 'Data gagal disimpan, coba lagi ya.';
                }
            }
        }
    }
}

$judul_halaman = 'Tambah Barang';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Tambah Barang</h4>

    <div class="card shadow-sm" style="max-width: 600px;">
        <div class="card-body">
            <?php if ($pesan_error != ''): ?>
                <div class="alert alert-danger"><?= $pesan_error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Foto Barang</label>
                    <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/webp">
                    <div class="form-text">Opsional. Format JPG/PNG/WEBP, maksimal 2MB.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control" placeholder="contoh: BRG006" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="contoh: ATK" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="pcs / box / kg" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="0" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="0" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="barang.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
