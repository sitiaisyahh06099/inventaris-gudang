<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

// ambil data barang yang mau diedit
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$barang) {
    header("Location: barang.php");
    exit;
}

$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = trim($_POST['kode_barang']);
    $nama_barang = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $satuan = trim($_POST['satuan']);
    $stok = (int) $_POST['stok'];
    $harga = (float) $_POST['harga'];
    $nama_foto = $barang['foto']; // default: foto lama tetap dipakai kalau nggak diganti

    if (empty($kode_barang) || empty($nama_barang) || empty($kategori) || empty($satuan)) {
        $pesan_error = 'Semua kolom wajib diisi ya.';
    } elseif ($stok < 0 || $harga < 0) {
        $pesan_error = 'Stok dan harga nggak boleh minus.';
    } else {
        // proses upload foto baru kalau ada file yang dipilih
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
                $foto_baru = 'barang_' . uniqid() . '.' . strtolower($ekstensi);
                $folder_tujuan = '../assets/img/barang/' . $foto_baru;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $folder_tujuan)) {
                    // hapus foto lama biar nggak numpuk file nggak kepakai
                    if (!empty($barang['foto']) && file_exists('../assets/img/barang/' . $barang['foto'])) {
                        unlink('../assets/img/barang/' . $barang['foto']);
                    }
                    $nama_foto = $foto_baru;
                } else {
                    $pesan_error = 'Foto gagal diupload, coba lagi ya.';
                }
            }
        }

        // cek kode barang jangan bentrok sama barang lain
        if ($pesan_error == '') {
            $stmt = mysqli_prepare($koneksi, "SELECT id FROM barang WHERE kode_barang = ? AND id != ?");
            mysqli_stmt_bind_param($stmt, "si", $kode_barang, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $pesan_error = 'Kode barang sudah dipakai barang lain.';
            } else {
                $stmt = mysqli_prepare($koneksi, "UPDATE barang SET kode_barang = ?, nama_barang = ?, kategori = ?, satuan = ?, stok = ?, harga = ?, foto = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssssidsi", $kode_barang, $nama_barang, $kategori, $satuan, $stok, $harga, $nama_foto, $id);

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: barang.php?pesan=edit");
                    exit;
                } else {
                    $pesan_error = 'Data gagal diupdate, coba lagi ya.';
                }
            }
        }
    }
    // biar form tetap nampilin inputan terakhir kalau gagal
    $barang = [
        'kode_barang' => $kode_barang,
        'nama_barang' => $nama_barang,
        'kategori' => $kategori,
        'satuan' => $satuan,
        'stok' => $stok,
        'harga' => $harga,
        'foto' => $nama_foto
    ];
}

$judul_halaman = 'Edit Barang';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="col-md-10 konten">
    <h4 class="mb-4">Edit Barang</h4>

    <div class="card shadow-sm" style="max-width: 600px;">
        <div class="card-body">
            <?php if ($pesan_error != ''): ?>
                <div class="alert alert-danger"><?= $pesan_error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Foto Barang</label>
                    <?php if (!empty($barang['foto'])): ?>
                        <div class="mb-2">
                            <img src="../assets/img/barang/<?= htmlspecialchars($barang['foto']) ?>" alt="Foto barang" style="width:100px;height:100px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/webp">
                    <div class="form-text">Opsional, biarin kosong kalau nggak mau ganti foto. Maksimal 2MB.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($barang['kode_barang']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($barang['nama_barang']) ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($barang['kategori']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" value="<?= htmlspecialchars($barang['satuan']) ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $barang['stok'] ?>" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $barang['harga'] ?>" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="barang.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
