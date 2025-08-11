<?php
include '../koneksi.php';

// Ambil data barang berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM barang WHERE id_barang = $id";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $nama_barang = $row['nama_barang'];
        $satuan = $row['satuan'];
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}

// Proses update barang
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];

    $update = "UPDATE barang SET nama_barang = '$nama_barang', satuan = '$satuan' WHERE id_barang = $id";
    if (mysqli_query($conn, $update)) {
        header("Location: kelola-barang.php");
        exit;
    } else {
        echo "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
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

<!-- Form Edit -->
<div class="p-4 main-content text-white">

<!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-dark py-2 rounded px-4">
                <li class="breadcrumb-item">
                    <a href="kelola-barang.php" class="text-decoration-none text-warning">Kelola Barang</a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page">Edit Barang</li>
            </ol>
        </nav>

    <h4>Edit Barang</h4>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= htmlspecialchars($nama_barang) ?>" required
                class="form-control bg-dark text-white border-secondary">
        </div>

        <div class="mb-3">
            <label class="form-label">Satuan</label>
            <input type="text" name="satuan" value="<?= htmlspecialchars($satuan) ?>" required
                class="form-control bg-dark text-white border-secondary">
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Simpan Perubahan
        </button>
    </form>
</div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
    
    </html>
