<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id_belanja = $_GET['id'];

// Ambil data belanja berdasarkan ID
$query = "SELECT * FROM belanja WHERE id_belanja = '$id_belanja'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) !== 1) {
    echo "Data tidak ditemukan!";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Ambil daftar barang
$barang_result = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Belanja</title>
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
        <a href="data-belanja.php" class="nav-link active">
            <i class="bi bi-cart-check"></i> Data Belanja
        </a>
        <a href="laporan-belanja.html" class="nav-link">
            <i class="bi bi-clipboard-data"></i> Laporan Belanja
        </a>
        <a href="../backend-barang/kelola-barang.php" class="nav-link ">
            <i class="bi bi-box-seam"></i> Kelola Barang
        </a>
        <a href="logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <div class="mt-auto text-center small py-3 copyright">
            <i class="bi bi-c-circle"></i> Saleh Harahap <br> All Rights Reserved - 2025
        </div>
    </div>

    <div class="main-content p-4 text-white">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-dark rounded p-2 mb-0">
                <li class="breadcrumb-item"><a href="data-belanja.php" class="text-decoration-none text-warning">Data
                        Belanja</a></li>
                <li class="breadcrumb-item active text-light" aria-current="page">Edit Belanja</li>
            </ol>
        </nav>


        <h3>Edit Data Belanja</h3>

        <form action="proses-edit-belanja.php" method="POST">
            <input type="hidden" name="id_belanja" value="<?= $data['id_belanja'] ?>">

            <!-- Pilihan barang -->
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <select name="id_barang" class="form-select bg-dark text-white" required>
                    <?php
                    $barangQuery = mysqli_query($conn, "SELECT * FROM barang");
                    while ($barang = mysqli_fetch_assoc($barangQuery)):
                        $selected = ($barang['id_barang'] == $data['id_barang']) ? 'selected' : '';
                        echo "<option value='{$barang['id_barang']}' $selected>{$barang['nama_barang']}</option>";
                    endwhile;
                    ?>
                </select>
            </div>

            <!-- Jumlah beli -->
            <div class="mb-3">
                <label class="form-label">Jumlah Beli</label>
                <input type="number" name="jumlah_beli" class="form-control bg-dark text-white"
                    value="<?= $data['jumlah_beli'] ?>" required>
            </div>

            <!-- Harga barang -->
            <div class="mb-3">
                <label class="form-label">Harga Barang</label>
                <input type="number" name="harga_barang" class="form-control bg-dark text-white"
                    value="<?= $data['harga_barang'] ?>" required>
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