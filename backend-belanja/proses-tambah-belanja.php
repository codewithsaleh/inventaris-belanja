<?php
include '../koneksi.php';

// Pastikan semua input tersedia
if (isset($_POST['id_barang'], $_POST['nama_barang'], $_POST['satuan'], $_POST['jumlah_beli'], $_POST['harga_barang'])) {
    $id_barang    = $_POST['id_barang'];
    $nama_barang  = $_POST['nama_barang'];
    $satuan       = $_POST['satuan'];
    $jumlah_beli  = $_POST['jumlah_beli'];
    $harga_barang = $_POST['harga_barang'];

    // Masukkan ke tabel belanja
    $query = "INSERT INTO belanja (id_barang, nama_barang, satuan, jumlah_beli, harga_barang)
              VALUES ('$id_barang', '$nama_barang', '$satuan', '$jumlah_beli', '$harga_barang')";

    if (mysqli_query($conn, $query)) {
        // Berhasil simpan
        header("Location: data-belanja.php?status=success");
        exit();
    } else {
        // Gagal query
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
} else {
    echo "Data tidak lengkap.";
}
?>
