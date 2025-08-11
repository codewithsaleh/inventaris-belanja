<?php
include '../koneksi.php';

$keyword = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

$sql = "SELECT * FROM laporan WHERE LOWER(nama_barang) LIKE '%$keyword%' OR LOWER(satuan) LIKE '%$keyword%' ORDER BY tanggal_belanja DESC";
$result = $conn->query($sql);

$no = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr class='text-center'>
                <td>{$no}</td>
                <td>{$row['nama_barang']}</td>
                <td>{$row['satuan']}</td>
                <td>{$row['jumlah_beli']}</td>
                <td>Rp " . number_format($row['harga_barang'], 0, ',', '.') . "</td>
                <td>{$row['tanggal_belanja']}</td>
            </tr>";
        $no++;
    }
} else {
    echo "<tr><td colspan='6' class='text-center text-muted'>Data tidak ditemukan</td></tr>";
}
?>