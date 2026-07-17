<?php $halaman = basename($_SERVER['PHP_SELF']); ?>
<div class="col-md-2 sidebar bg-light p-0">
    <div class="list-group list-group-flush">
        <a href="dashboard.php" class="list-group-item list-group-item-action <?= $halaman == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="barang_masuk.php" class="list-group-item list-group-item-action <?= $halaman == 'barang_masuk.php' ? 'active' : '' ?>">
            <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
        </a>
        <a href="barang_keluar.php" class="list-group-item list-group-item-action <?= $halaman == 'barang_keluar.php' ? 'active' : '' ?>">
            <i class="bi bi-box-arrow-up"></i> Barang Keluar
        </a>
        <a href="riwayat.php" class="list-group-item list-group-item-action <?= $halaman == 'riwayat.php' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Riwayat Saya
        </a>
    </div>
</div>
