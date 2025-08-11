<?php
include '../koneksi.php';

if (isset($_POST['id_belanja'], $_POST['id_barang'], $_POST['jumlah_beli'], $_POST['harga_barang'])) {
    $id_belanja   = $_POST['id_belanja'];
    $id_barang    = $_POST['id_barang'];
    $jumlah_beli  = $_POST['jumlah_beli'];
    $harga_barang = $_POST['harga_barang'];

    // Ambil nama_barang dan satuan dari tabel barang
    $barang_query = mysqli_query($conn, "SELECT nama_barang, satuan FROM barang WHERE id_barang = '$id_barang'");
    if ($barang_data = mysqli_fetch_assoc($barang_query)) {
        $nama_barang = $barang_data['nama_barang'];
        $satuan      = $barang_data['satuan'];

        // Update ke tabel belanja lengkap
        $query = "UPDATE belanja 
                  SET id_barang = '$id_barang',
                      nama_barang = '$nama_barang',
                      satuan = '$satuan',
                      jumlah_beli = '$jumlah_beli',
                      harga_barang = '$harga_barang'
                  WHERE id_belanja = '$id_belanja'";

        if (mysqli_query($conn, $query)) {
            header("Location: data-belanja.php?status=edited");
            exit;
        } else {
            echo "Gagal mengedit data: " . mysqli_error($conn);
        }
    } else {
        echo "Barang tidak ditemukan!";
    }
} else {
    echo "Data tidak lengkap.";
}
