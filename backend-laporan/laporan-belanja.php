<?php
include '../koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM laporan ORDER BY tanggal_belanja DESC");

// Cek apakah ada filter tanggal
$where = '';
if (isset($_GET['tanggal']) && !empty($_GET['tanggal'])) {
    $tanggal = mysqli_real_escape_string($conn, $_GET['tanggal']);
    $where = "WHERE tanggal_belanja = '$tanggal'";
}

$query = "SELECT * FROM laporan $where ORDER BY tanggal_belanja DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Belanja</title>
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
            <div class="fw-light fs-6">Purchasing Admin</div>
            <small class="text-muted fw-bold">AMRAN SALEH HARAHAP</small>
        </div>

        <!-- Menu Nav -->
        <a href="../pages/dashboard.php" class="nav-link ">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>
        <a href="../backend-belanja/data-belanja.php" class="nav-link ">
            <i class="bi bi-cart-check"></i> Data Belanja
        </a>
        <a href="#" class="nav-link active">
            <i class="bi bi-cart-check"></i> Laporan Belanja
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


        <h4 class="mb-4">Shopping Report</h4>



        <!-- Filter & Search dalam satu baris -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-nowrap gap-2">

            <!-- Filter Tanggal -->
            <form method="GET" class="d-flex align-items-center flex-nowrap gap-2">
                <label for="tanggal" class="mb-0" style="white-space: nowrap;">Select Shopping Date</label>
                <input type="date" name="tanggal" class="form-control" style="max-width: 200px;"
                    value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : '' ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
                <a href="laporan-belanja.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-repeat"></i>
                </a>
            </form>

            <!-- Search -->
            <div class="input-group" style="max-width: 300px;">
                <input type="text" id="search" class="form-control" placeholder="Cari nama barang atau satuan...">
                <!-- Tombol Cari dihapus karena realtime -->
            </div>

        </div>


        <!-- Tabel Laporan Belanja -->
        <div class="table-responsive">
            <table class="table table-dark table-striped table-bordered align-middle text-white text-center"
                style="table-layout: fixed; width: 100%;">
                <thead class="table-secondary text-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 300px;">Nama Barang</th>
                        <th style="width: 120px;">Satuan</th>
                        <th style="width: 120px;">Jumlah Beli</th>
                        <th style="width: 150px;">Harga Barang</th>
                        <th style="width: 150px;">Tanggal Belanja</th>
                    </tr>
                </thead>
                <tbody id="tabelData">
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                <td>{$no}</td>
                <td>{$row['nama_barang']}</td>
                <td>{$row['satuan']}</td>
                <td>{$row['jumlah_beli']}</td>
                <td>Rp " . number_format($row['harga_barang'], 0, ',', '.') . "</td>
                <td>{$row['tanggal_belanja']}</td>
            </tr>";
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            function loadData(keyword = '') {
                $.ajax({
                    url: "cari-laporan.php",
                    type: "GET",
                    data: { search: keyword },
                    success: function (data) {
                        $("#tabelData").html(data);
                    }
                });
            }

            // Load semua data saat pertama kali
            loadData();

            // Event saat tombol cari diklik
            $("#btnSearch").click(function () {
                let keyword = $("#search").val();
                loadData(keyword);
            });

            // Event saat mengetik (live search)
            $("#search").on("keyup", function () {
                let keyword = $(this).val();
                loadData(keyword);
            });
        });

    </script>

</body>

</html>