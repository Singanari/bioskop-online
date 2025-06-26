<?php
require_once '../config/database.php';
if (!file_exists('../assets/fpdf/fpdf.php')) {
    echo '<div style="padding:2rem"><b>FPDF library tidak ditemukan!</b><br>Silakan download FPDF dan letakkan di <code>assets/fpdf/</code>.<br><a href="https://www.fpdf.org/">Download FPDF</a></div>';
    exit;
}
require_once '../assets/fpdf/fpdf.php';

// Ambil filter tanggal
$tanggal_mulai = isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : '';
$tanggal_selesai = isset($_GET['tanggal_selesai']) ? $_GET['tanggal_selesai'] : '';

$where = '';
if ($tanggal_mulai && $tanggal_selesai) {
    $where = "WHERE p.tanggal_pemesanan BETWEEN '$tanggal_mulai 00:00:00' AND '$tanggal_selesai 23:59:59'";
}

$query = "SELECT p.tanggal_pemesanan, f.judul, SUM(p.jumlah_tiket) as total_tiket, SUM(p.total_harga) as total_pendapatan
          FROM pemesanan p
          JOIN jadwal j ON p.jadwal_id = j.id
          JOIN film f ON j.film_id = f.id
          $where
          GROUP BY f.judul, DATE(p.tanggal_pemesanan)
          ORDER BY p.tanggal_pemesanan DESC";
$result = $conn->query($query);

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Tiket Bioskop', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
if ($tanggal_mulai && $tanggal_selesai) {
    $pdf->Cell(0, 8, 'Periode: ' . $tanggal_mulai . ' s/d ' . $tanggal_selesai, 0, 1, 'C');
}
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(10, 8, 'No', 1);
$pdf->Cell(35, 8, 'Tanggal', 1);
$pdf->Cell(70, 8, 'Film', 1);
$pdf->Cell(35, 8, 'Jumlah Tiket', 1);
$pdf->Cell(40, 8, 'Total Pendapatan', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 11);
$no = 1;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(10, 8, $no++, 1);
        $pdf->Cell(35, 8, date('d-m-Y', strtotime($row['tanggal_pemesanan'])), 1);
        $pdf->Cell(70, 8, $row['judul'], 1);
        $pdf->Cell(35, 8, $row['total_tiket'], 1);
        $pdf->Cell(40, 8, 'Rp ' . number_format($row['total_pendapatan'], 0, ',', '.'), 1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(190, 8, 'Tidak ada data.', 1, 1, 'C');
}

$pdf->Output('D', 'laporan_tiket.pdf');
exit; 