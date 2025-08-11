<?php
include '../koneksi.php';

// Ambil semua data barang
$query = "SELECT * FROM barang ORDER BY id_barang DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Barang</title>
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
        <a href="laporan-belanja.html" class="nav-link">
            <i class="bi bi-clipboard-data"></i> Laporan Belanja
        </a>
        <a href="kelola-barang.php" class="nav-link active">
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
    <div class="p-4 main-content text-white">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Manage Items</h4>
            <a href="tambah-barang.php" class="btn btn-info btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Barang
            </a>
        </div>

        <p class="text-light">Berikut adalah daftar item pembelanjaan.</p>

        <div class="table-responsive">
            <table class="table table-dark table-striped table-bordered table-hover align-middle"
                style="table-layout: fixed; width: 100%;">
                <thead class="table-secondary text-dark text-center">
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th style="width: 400px;">Nama Barang</th>
                        <th style="width: 120px;">Satuan</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td class="text-center">' . $no++ . '</td>';
                            echo '<td style="white-space: normal; word-wrap: break-word;">' . htmlspecialchars($row['nama_barang']) . '</td>';
                            echo '<td class="text-center">' . htmlspecialchars($row['satuan']) . '</td>';
                            echo '<td class="text-center">
                            <a href="edit-barang.php?id=' . $row['id_barang'] . '" 
                            class="btn btn-sm btn-warning" 
                            data-bs-toggle="tooltip" 
                            data-bs-placement="top" 
                            title="Edit Item">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="hapus-barang.php?id=' . $row['id_barang'] . '" 
                            class="btn btn-sm btn-danger" 
                            data-bs-toggle="tooltip" 
                            data-bs-placement="top" 
                            title="Hapus Item" 
                            onclick="return confirm(\'Yakin ingin menghapus barang ini?\')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4" class="text-center text-warning">Belum ada data barang</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>


</body>

</html>