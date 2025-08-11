<?php
include '../koneksi.php';

// Simpan tanggal hari ini
$tanggal_belanja = date('Y-m-d');

// Ambil semua data belanja saat ini
$sql = "SELECT nama_barang, satuan, jumlah_beli, harga_barang FROM belanja";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Tabel belanja masih kosong!'); window.location.href='../backend-belanja/data-belanja.php';</script>";
    exit();
}

// Array untuk menyimpan barang yang duplikat
$duplikat = [];

// Cek duplikat sebelum insert
while ($row = mysqli_fetch_assoc($result)) {
    $nama = mysqli_real_escape_string($conn, $row['nama_barang']);

    $cek_sql = "SELECT 1 FROM laporan 
                WHERE nama_barang = '$nama' 
                  AND tanggal_belanja = '$tanggal_belanja'
                LIMIT 1";
    $cek_result = mysqli_query($conn, $cek_sql);

    if (mysqli_num_rows($cek_result) > 0) {
        $duplikat[] = $nama;
    }
}

// Kalau ada duplikat, beri pesan dan hentikan proses
if (!empty($duplikat)) {
    $pesan = "Data berikut sudah ada di laporan tanggal $tanggal_belanja: " . implode(", ", $duplikat) .
        ". Hapus data duplikat terlebih dahulu sebelum menyimpan.";
    echo "<script>alert('$pesan'); window.location.href='../backend-belanja/data-belanja.php';</script>";
    mysqli_close($conn);
    exit();
}

// Kalau tidak ada duplikat, insert semua data ke laporan
mysqli_data_seek($result, 0); // reset pointer hasil query

while ($row = mysqli_fetch_assoc($result)) {
    $nama = mysqli_real_escape_string($conn, $row['nama_barang']);
    $satuan = mysqli_real_escape_string($conn, $row['satuan']);
    $jumlah = (int) $row['jumlah_beli'];
    $harga = (float) $row['harga_barang'];

    $insert = "INSERT INTO laporan (nama_barang, satuan, jumlah_beli, harga_barang, tanggal_belanja)
               VALUES ('$nama', '$satuan', '$jumlah', '$harga', '$tanggal_belanja')";
    mysqli_query($conn, $insert);
}

mysqli_close($conn);

// Redirect ke laporan
header("Location: ../backend-belanja/data-belanja.php");
exit();
?>