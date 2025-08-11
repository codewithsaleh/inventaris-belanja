<?php
require_once('tcpdf/tcpdf.php');
include '../koneksi.php';

// Ambil tanggal dari input
$tanggal_laporan = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
if (!$tanggal_laporan) {
    die("Tanggal laporan belum dipilih!");
}

// Waktu cetak real-time
$waktu_cetak = date('d-m-Y H:i:s');

// Query data belanja
$query = "SELECT b.nama_barang, b.satuan, db.jumlah_beli, db.harga_barang
          FROM belanja db
          JOIN barang b ON db.id_barang = b.id_barang
          ORDER BY b.nama_barang ASC";
$result = mysqli_query($conn, $query);

// Inisialisasi TCPDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Aplikasi Belanja');
$pdf->SetTitle('Laporan Belanja');

// Tambah font Nunito (pastikan file ada di folder tcpdf/fonts/Nunito-Regular.ttf & Nunito-Bold.ttf)
$nunito_regular = TCPDF_FONTS::addTTFfont('tcpdf/fonts/Nunito-Regular.ttf', 'TrueTypeUnicode', '', 96);
$nunito_italic = TCPDF_FONTS::addTTFfont('tcpdf/fonts/Nunito-Italic.ttf', 'TrueTypeUnicode', '', 96);
$nunito_bold = TCPDF_FONTS::addTTFfont('tcpdf/fonts/Nunito-Bold.ttf', 'TrueTypeUnicode', '', 96);

$pdf->SetMargins(10, 15, 10);
$pdf->AddPage();

// Judul
$pdf->SetFont($nunito_bold, '', 16);
$pdf->Cell(0, 10, 'Laporan Belanja Kepdan', 0, 1, 'C');
$pdf->Ln(2);

// Info tanggal laporan & waktu cetak
$pdf->SetFont($nunito_regular, '', 11);
$pdf->Cell(0, 6, 'Tanggal Laporan : ' . date('d-m-Y', strtotime($tanggal_laporan)), 0, 1, 'L');
$pdf->Cell(0, 6, 'Dicetak pada    : ' . $waktu_cetak, 0, 1, 'L');
$pdf->Ln(4);

// Header tabel
$html = '
<style>
    th {
        background-color: #FFD700;
        color: #000000;
        font-weight: bold;
        text-align: center;
    }
    td {
        background-color: #FFFFFF;
        color: #000000;
    }
</style>
<table border="1" cellspacing="0" cellpadding="5">
<thead align="center">
<tr>
    <th width="30">No</th>
    <th width="250">Nama Barang</th>
    <th width="90">Satuan</th>
    <th width="70">Jumlah</th>
    <th width="100">Harga</th>
</tr>
</thead>
<tbody>
';

$no = 1;
$total_jumlah = 0;
$total_harga  = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $html .= '
    <tr>
        <td width="30" align="center">'.$no.'</td>
        <td width="250">'.$row['nama_barang'].'</td>
        <td width="90" align="center">'.$row['satuan'].'</td>
        <td width="70" align="center">'.$row['jumlah_beli'].'</td>
        <td width="100" align="center">Rp '.number_format($row['harga_barang'], 0, ',', '.').'</td>
    </tr>';
    $total_jumlah += $row['jumlah_beli'];
    $total_harga  += $row['harga_barang'];
    $no++;
}

// Baris total
$html .= '
<tr style="font-weight:bold; ">
    <td colspan="3" align="center">Total</td>
    <td align="center">'.$total_jumlah.'</td>
    <td align="center">Rp '.number_format($total_harga, 0, ',', '.').'</td>
</tr>
';

$html .= '</tbody></table>';

// Cetak tabel ke PDF
$pdf->writeHTML($html, true, false, false, false, '');

// Output PDF
$pdf->Output('laporan-belanja.pdf', 'I');
