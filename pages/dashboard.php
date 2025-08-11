<?php
include '../koneksi.php';

// Ambil bulan & tahun sekarang
$bulan = date('m');
$tahun = date('Y');

// Hitung total barang dibeli dari tabel laporan
$sql_total_barang = "
    SELECT SUM(jumlah_beli) AS total_item
    FROM laporan
    WHERE MONTH(tanggal_belanja) = '$bulan'
      AND YEAR(tanggal_belanja) = '$tahun'
";
$result_total_barang = mysqli_query($conn, $sql_total_barang);
$data_total_barang = mysqli_fetch_assoc($result_total_barang);

// Kalau null, set ke 0
$total_barang = $data_total_barang['total_item'] ?? 0;

// Hitung total pengeluaran bulan ini
$sql_total_pengeluaran = "
    SELECT SUM(harga_barang ) AS total_rupiah
    FROM laporan
    WHERE MONTH(tanggal_belanja) = '$bulan'
      AND YEAR(tanggal_belanja) = '$tahun'
";
$result_total_pengeluaran = mysqli_query($conn, $sql_total_pengeluaran);
$data_total_pengeluaran = mysqli_fetch_assoc($result_total_pengeluaran);

// Kalau null, set ke 0
$total_pengeluaran = $data_total_pengeluaran['total_rupiah'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../style/dashboard.css">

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
        <a href="#" class="nav-link active">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>
        <a href="../backend-belanja/data-belanja.php" class="nav-link">
            <i class="bi bi-cart-check"></i> Data Belanja
        </a>
        <a href="../backend-laporan/laporan-belanja.php" class="nav-link">
            <i class="bi bi-clipboard-data"></i> Laporan Belanja
        </a>
        </a>
        <a href="../backend-barang/kelola-barang.php" class="nav-link">
            <i class="bi bi-box-seam"></i> Kelola Barang
        </a>
        <a href="logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <div class="mt-auto text-center small py-3 copyright">
            <i class="bi bi-c-circle"></i> Saleh Harahap <br> All Rights Reserved - 2025
        </div>
    </div>

    <!-- Main Content -->
    <main class="p-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="mb-0">Selamat datang, <span class="text-warning">Amran Saleh Harahap</span></h4>
            <div class="text-light" id="realtime-clock"></div>
        </div>
        <p class="text-light">Berikut adalah ringkasan aktivitas pembelanjaan bulan ini.</p>

        <!-- Informasi Card -->
        <!-- Baris 1: 3 Card Utama -->
        <div class="row g-4 mb-4">
            <!-- Total Barang Dibeli -->
            <div class="col-md-4">
                <div class="card bg-dark text-white shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="card-title">Total Barang Dibeli</h6>
                        <h4 class="text-warning mb-0"><?= $total_barang ?> item</h4>
                        <small class="text-muted">Bulan Ini</small>
                    </div>
                </div>
            </div>

            <!-- Total Pengeluaran -->
            <div class="col-md-4">
                <div class="card bg-dark text-white shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="card-title">Total Pengeluaran</h6>
                        <h4 class="text-warning mb-0">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h4>
                        <small class="text-muted">Bulan Ini</small>
                    </div>
                </div>
            </div>

            <!-- Jumlah Transaksi -->
            <div class="col-md-4">
                <div class="card bg-dark text-white shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="card-title">Jumlah Transaksi</h6>
                        <h4 class="text-warning mb-0">0</h4>
                        <small class="text-muted">Bulan Ini</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris 2: Card Belanja Terakhir -->
        <div class="row g-4">
            <div class="col-12">
                <div class="card bg-dark text-white shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="card-title">Belanja Terakhir</h6>
                        <ul class="list-unstyled small mb-0">
                            <li>-</li>
                            <li>-</li>
                            <li>-</li>
                            <li>-</li>
                            <li>-</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script src="../script/dashboard.js"></script>
</body>

</html>