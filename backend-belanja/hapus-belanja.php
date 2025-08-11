<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id_belanja = $_GET['id'];

$query = "DELETE FROM belanja WHERE id_belanja = '$id_belanja'";

if (mysqli_query($conn, $query)) {
    header("Location: data-belanja.php?status=deleted");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
