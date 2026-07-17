<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($judul_halaman) ? $judul_halaman : 'Inventaris Gudang' ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand mb-0 h1"><i class="bi bi-box-seam"></i> Inventaris Gudang</span>
    <span class="text-white">
        Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
        <span class="badge bg-secondary ms-1"><?= $_SESSION['role'] ?></span>
        <a href="../logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
    </span>
</nav>

<div class="container-fluid">
    <div class="row">