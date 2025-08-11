<?php
include '../koneksi.php';

$query = "SELECT * FROM barang ORDER BY nama_barang ASC";
$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Belanja</title>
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
        <a href="../pages/laporan-belanja.php" class="nav-link">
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
                <li class="breadcrumb-item active text-light" aria-current="page">Tambah Belanja</li>
            </ol>
        </nav>
        
        <!-- Heading -->
        <h4 class="mb-4">Penginputan Item Belanja</h4>
        
        <!-- Form Input -->
<form action="proses-tambah-belanja.php" method="POST">
    <div class="mb-3">
        <label for="barang" class="form-label">Nama Barang</label>
        <select class="form-select bg-dark text-white border-secondary" id="barang" name="id_barang" required onchange="setSatuanNama(this)">
            <option value="" selected disabled>-- Pilih Barang --</option>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <option value="<?= $row['id_barang'] ?>" data-nama="<?= htmlspecialchars($row['nama_barang']) ?>" data-satuan="<?= htmlspecialchars($row['satuan']) ?>">
                    <?= htmlspecialchars($row['nama_barang']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- Nama Barang dan Satuan Otomatis (readonly) -->
    <div class="mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" id="satuan" name="satuan" class="form-control bg-dark text-white border-secondary" readonly required>
    </div>

    <input type="hidden" id="nama_barang" name="nama_barang" required>

    <div class="mb-3">
        <label for="jumlahBeli" class="form-label">Jumlah Beli</label>
        <input type="number" class="form-control bg-dark text-white border-secondary" id="jumlahBeli" name="jumlah_beli"
            required placeholder="Masukkan jumlah beli">
    </div>

    <div class="mb-3">
        <label for="hargaBarang" class="form-label">Harga Barang</label>
        <input type="number" class="form-control bg-dark text-white border-secondary" id="hargaBarang"
            name="harga_barang" required placeholder="Masukkan harga satuan">
    </div>

    <button type="submit" class="btn btn-warning">
        <i class="bi bi-plus-circle me-1"></i> Tambahkan
    </button>
    </form>


    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
function setSatuanNama(select) {
    const selectedOption = select.options[select.selectedIndex];
    const satuan = selectedOption.getAttribute('data-satuan');
    const nama = selectedOption.getAttribute('data-nama');

    document.getElementById('satuan').value = satuan;
    document.getElementById('nama_barang').value = nama;
}
</script>


    </body>
    
    </html>