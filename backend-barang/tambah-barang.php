<?php 
include '../koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/kelola-barang.css">

</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">

        <!-- Brand -->
        <div class="sidebar-header">
            <i class="bi bi-basket-fill"></i> Kep & Kopi
        </div>

        <!-- Profil User -->
        <div class="text-center text-dark mb-3 p-2 rounded-3 user-profil">
            <i class="bi bi-person-circle text-dark mb-2 icon-user-profil"></i>
            <div class="fw-light fs-6">Admin Pembelanjaan</div>
            <small class="text-muted fw-bold">AMRAN SALEH HARAHAP</small>
        </div>

        <!-- Menu Nav -->
        <a href="../pages/dashboard.php" class="nav-link ">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>
        <a href="../backend-belanja/data-belanja.php" class="nav-link">
            <i class="bi bi-cart-check"></i> Data Belanja
        </a>
        <a href="../backend-laporan/laporan-belanja.php" class="nav-link">
            <i class="bi bi-clipboard-data"></i> Laporan Belanja
        </a>
        <a href="kelola-barang.php" class="nav-link active">
            <i class="bi bi-box-seam"></i> Kelola Barang
        </a>
        <a href="logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

    <div class="p-4 main-content text-white">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-dark py-2 rounded px-4">
                <li class="breadcrumb-item">
                    <a href="kelola-barang.php" class="text-decoration-none text-warning">Kelola Barang</a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page">Tambah Barang</li>
            </ol>
        </nav>
    
        <!-- Judul -->
        <h4 class="mb-4">Penginputan Barang Belanja</h4>
    
        <!-- Form Input Barang -->
        <form action="proses-tambah-barang.php" method="POST">
            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" class="form-control bg-dark text-white border-secondary" id="nama_barang" name="nama_barang"
                    required>
            </div>
    
            <div class="mb-3">
                <label for="satuan" class="form-label">Satuan</label>
                <input type="text" class="form-control bg-dark text-white border-secondary" id="satuan" name="satuan"
                    required>
            </div>
    
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Tambahkan
            </button>
        </form>
    </div>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
    
    </html>

    