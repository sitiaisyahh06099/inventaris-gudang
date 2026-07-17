<?php $halaman = basename($_SERVER['PHP_SELF']); ?>
<div class="col-md-2 sidebar bg-light p-0">
    <div class="list-group list-group-flush">
        <a href="dashboard.php" class="list-group-item list-group-item-action <?= $halaman == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-house"></i> Dashboard
        </a>
         <a href="barang.php" class="list-group-item list-group-item-action <?= in_array($halaman, ['barang.php', 'tambah_barang.php', 'edit_barang.php']) ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i> Data Barang
        </a>
        <a href="staff.php" class="list-group-item list-group-item-action <?= in_array($halaman, ['staff.php', 'tambah_staff.php']) ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Akun Staff
        </a>
        <a href="transaksi.php" class="list-group-item list-group-item-action <?= $halaman == 'transaksi.php' ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right"></i> Semua Transaksi
        </a>
    </div>
</div>