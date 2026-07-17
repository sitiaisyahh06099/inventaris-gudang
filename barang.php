<?php
$role_halaman = 'admin';
include '../includes/cek_login.php';
include '../config/koneksi.php';

$data_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
$daftar_kategori = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM barang ORDER BY kategori ASC");

$judul_halaman = 'Data Barang';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="col-md-9 col-lg-10 konten">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Data Barang</h4>
        <a href="tambah_barang.php" class="btn btn-primary rounded-pill px-3">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php
            if ($_GET['pesan'] == 'tambah') echo 'Barang baru berhasil ditambahkan.';
            if ($_GET['pesan'] == 'edit') echo 'Data barang berhasil diupdate.';
            if ($_GET['pesan'] == 'hapus') echo 'Barang berhasil dihapus.';
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['gagal']) && $_GET['gagal'] == 'hapus'): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            Barang ini nggak bisa dihapus karena sudah punya riwayat transaksi.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex gap-2 mb-3 search-filter-bar flex-wrap">
                <input type="text" id="cariBarang" class="form-control" style="max-width:260px" placeholder="🔍 Search...">
                <select id="filterKategori" class="form-select" style="max-width:180px">
                    <option value="">All Kategori</option>
                    <?php while ($k = mysqli_fetch_assoc($daftar_kategori)): ?>
                        <option value="<?= htmlspecialchars($k['kategori']) ?>"><?= htmlspecialchars($k['kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelBarang">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($brg = mysqli_fetch_assoc($data_barang)): ?>
                        <tr data-kategori="<?= htmlspecialchars($brg['kategori']) ?>">
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if (!empty($brg['foto']) && file_exists('../assets/img/barang/' . $brg['foto'])): ?>
                                    <img src="../assets/img/barang/<?= htmlspecialchars($brg['foto']) ?>" alt="<?= htmlspecialchars($brg['nama_barang']) ?>" class="foto-barang">
                                <?php else: ?>
                                    <div class="foto-barang foto-barang-kosong"><i class="bi bi-image"></i></div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($brg['kode_barang']) ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($brg['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($brg['kategori']) ?></td>
                            <td><?= htmlspecialchars($brg['satuan']) ?></td>
                            <td>
                                <?php if ($brg['stok'] < 10): ?>
                                    <span class="badge-stok"><i class="bi bi-exclamation-triangle-fill"></i> <?= $brg['stok'] ?></span>
                                <?php else: ?>
                                    <?= $brg['stok'] ?>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?= number_format($brg['harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="edit_barang.php?id=<?= $brg['id'] ?>" class="btn btn-icon btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="hapus_barang.php?id=<?= $brg['id'] ?>" class="btn btn-icon btn-danger" title="Hapus"
                                   onclick="return confirm('Yakin mau hapus barang ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
const inputCari = document.getElementById('cariBarang');
const selectKategori = document.getElementById('filterKategori');
const baris = document.querySelectorAll('#tabelBarang tbody tr');

function terapkanFilter() {
    const kata = inputCari.value.toLowerCase();
    const kategori = selectKategori.value;

    baris.forEach(tr => {
        const nama = tr.children[3].textContent.toLowerCase();
        const kategoriBaris = tr.dataset.kategori;
        const cocokKata = nama.includes(kata);
        const cocokKategori = kategori === '' || kategori === kategoriBaris;
        tr.style.display = (cocokKata && cocokKategori) ? '' : 'none';
    });
}

inputCari.addEventListener('keyup', terapkanFilter);
selectKategori.addEventListener('change', terapkanFilter);
</script>

<?php include '../includes/footer.php'; ?>