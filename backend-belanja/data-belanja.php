<?php
include_once '../koneksi.php';


// Ambil semua data dari tabel belanja JOIN dengan tabel barang untuk jaga-jaga (opsional)
$query = "SELECT b.id_belanja, b.nama_barang, b.satuan, b.jumlah_beli, b.harga_barang
          FROM belanja b
          ORDER BY b.id_belanja DESC";

$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Belanja</title>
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
        <a href="#" class="nav-link active">
            <i class="bi bi-cart-check"></i> Data Belanja
        </a>
        <a href="../backend-laporan/laporan-belanja.php" class="nav-link">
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

    <div class="p-4 main-content text-white">
        <!-- Header dan Filter -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h4 class="mb-4">Manage Shopping</h4>
            <div class="d-flex justify-content-between align-items-center w-100 flex-wrap">
                <!-- Kiri: Label + Input -->
                <div class="d-flex gap-2 align-items-center">
                    <label class="text-white mb-0 small text-nowrap">Select Shopping Date</label>
                    <input type="date" id="tanggal_laporan" class="form-control me-2" style="max-width: 200px;">
                </div>


                <div class="d-flex flex-wrap gap-2">
                    <a href="reset-belanja.php" class="btn btn-outline-light btn-sm text-nowrap px-3"
                        onclick="return confirm('Yakin ingin menghapus semua data belanja?')">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>

                    <button class="btn btn-outline-danger btn-sm text-nowrap px-3" id="btnCetak">
                        <i class="bi bi-printer me-1"></i> Print
                    </button>

                    <button type="button" class="btn btn-outline-success btn-sm text-nowrap px-3" id="btnSimpanLaporan">
                        <i class="bi bi-save me-1"></i> Save
                    </button>

                    <a href="tambah-belanja.php" class="btn btn-outline-info btn-sm text-nowrap px-3">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Belanja
                    </a>
                </div>


            </div>
        </div>

        <!-- Tabel Data Belanja -->
        <div class="table-responsive mb-4">
            <table class="table table-dark table-bordered table-hover align-middle"
                style="table-layout: fixed; width: 100%;">
                <thead class="table-secondary text-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 300px;">Nama Barang</th>
                        <th style="width: 120px;">Satuan</th>
                        <th style="width: 120px;">Jumlah Beli</th>
                        <th style="width: 150px;">Harga Barang</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center" id="tabelBelanja">
                    <?php
                    $no = 1;
                    $total_jumlah = 0;
                    $total_harga = 0;

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>{$no}</td>";
                            echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['satuan']) . "</td>";
                            echo "<td>{$row['jumlah_beli']}</td>";
                            echo "<td>Rp " . number_format($row['harga_barang'], 0, ',', '.') . "</td>";
                            echo "<td>
                    <a href='edit-belanja.php?id={$row['id_belanja']}' class='btn btn-sm btn-light me-1'>
                        <i class='bi bi-pencil-square'></i>
                    </a>
                    <a href='hapus-belanja.php?id={$row['id_belanja']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Yakin ingin menghapus item ini?')\">
                        <i class='bi bi-trash'></i>
                    </a>
                  </td>";
                            echo "</tr>";

                            // Hitung total
                            $total_jumlah += $row['jumlah_beli'];
                            $total_harga += $row['harga_barang'];

                            $no++;
                        }

                        // Baris total
                        echo "<tr class='fw-bold bg-light'>
                <td colspan='3' class='text-center'>Total</td>
                <td>{$total_jumlah}</td>
                <td>Rp " . number_format($total_harga, 0, ',', '.') . "</td>
                <td></td>
              </tr>";

                    } else {
                        echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data belanja.</td></tr>";
                    }
                    ?>
                </tbody>

            </table>
        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById('btnCetak').addEventListener('click', function () {
            let tanggal = document.getElementById('tanggal_laporan').value;

            // Cek tanggal laporan
            if (!tanggal) {
                alert('Silakan pilih tanggal laporan terlebih dahulu!');
                return;
            }

            // Cek tabel tidak kosong
            let tbody = document.getElementById('tabelBelanja');
            let rows = tbody.querySelectorAll('tr');

            if (rows.length === 0 ||
                (rows.length === 1 && rows[0].textContent.includes('Belum ada data belanja'))) {
                alert('Tabel belanja masih kosong. Harap isi data terlebih dahulu!');
                return;
            }

            // Lanjut cetak
            window.location.href = 'cetak-laporan.php?tanggal=' + tanggal;
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.getElementById('btnSimpanLaporan').addEventListener('click', function () {
                let tbody = document.querySelector('#tabelBelanja'); // tanpa spasi
                let rows = tbody.querySelectorAll('tr');

                if (rows.length === 0 ||
                    (rows.length === 1 && rows[0].textContent.includes('Belum ada data belanja'))) {
                    alert('Tabel belanja masih kosong. Harap isi data terlebih dahulu!');
                    return;
                }

                if (!confirm('Apakah Anda yakin ingin menyimpan semua data belanja ini sebagai laporan?')) {
                    return;
                }

                window.location.href = '../backend-laporan/simpan-laporan.php';
            });
        });
    </script>


</body>

</html>