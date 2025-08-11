<?php
include '../koneksi.php';

// Hapus semua data dari tabel belanja
mysqli_query($conn, "TRUNCATE TABLE belanja");

// Kembali ke halaman data belanja
header("Location: data-belanja.php?status=reset");
exit();
?>
