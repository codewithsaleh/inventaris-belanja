<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);

    $query = "INSERT INTO barang (nama_barang, satuan) VALUES ('$nama_barang', '$satuan')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: kelola-barang.php?status=sukses");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
