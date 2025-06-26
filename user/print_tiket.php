<?php
require_once '../config/database.php';
require_once '../assets/fpdf/fpdf.php';

if (!isset($_GET['pemesanan_id'])) {
    die('ID pemesanan tidak ditemukan.');
}
$pemesanan_id = intval($_GET['pemesanan_id']);
// Ambil data pemesanan, film, jadwal, dan user
$q = "SELECT p.*, f.judul, j.tanggal, j.waktu_mulai, u.username FROM pemesanan p JOIN jadwal j ON p.jadwal_id = j.id JOIN film f ON j.film_id = f.id JOIN users u ON p.pengguna_id = u.id WHERE p.id = $pemesanan_id AND p.pengguna_id = " . $_SESSION['user_id'];
$res = $conn->query($q);
if (!$res || $res->num_rows == 0) {
    die('Tiket tidak ditemukan.');
}
$p = $res->fetch_assoc();

$pdf = new FPDF('P', 'mm', array(80, 120));
$pdf->AddPage();

// Blok merah di atas
$pdf->SetFillColor(232, 76, 61); // #e84c3d
$pdf->Rect(0, 0, 80, 25, 'F');
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(255,255,255);
$pdf->SetXY(0, 7);
$pdf->Cell(80, 8, 'BIOSKOP CINEMA', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(80, 6, 'TIKET MASUK', 0, 1, 'C');

// Blok putih bawah
$pdf->SetY(27);
$pdf->SetTextColor(40,40,40);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, $p['judul'], 0, 1, 'L');
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 5, 'Nama: ' . $p['username'], 0, 1, 'L');
$pdf->Cell(0, 5, 'Tanggal: ' . date('d-m-Y', strtotime($p['tanggal'])), 0, 1, 'L');
$pdf->Cell(0, 5, 'Jam: ' . $p['waktu_mulai'] . ' WIB', 0, 1, 'L');
$pdf->Cell(0, 5, 'Jumlah Tiket: ' . $p['jumlah_tiket'], 0, 1, 'L');
$pdf->Cell(0, 5, 'Total: Rp ' . number_format($p['total_harga'], 0, ',', '.'), 0, 1, 'L');

// Garis putus-putus vertikal (simulasi dua kolom)
$pdf->SetDrawColor(232, 76, 61);
for ($y = 27; $y < 100; $y += 3) {
    $pdf->Line(55, $y, 55, $y+1);
}

// Kolom kanan: ID Tiket
$pdf->SetXY(57, 30);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(232, 76, 61);
$pdf->Cell(20, 8, 'ID', 0, 2, 'C');
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(20, 10, $p['id'], 0, 2, 'C');
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(120,120,120);
$pdf->Cell(20, 6, 'Tunjukkan tiket ini', 0, 2, 'C');
$pdf->Cell(20, 4, 'di pintu masuk.', 0, 2, 'C');

// Barcode dummy (garis-garis)
$pdf->SetDrawColor(52,52,52);
$startX = 60; $startY = 90;
for ($i = 0; $i < 16; $i++) {
    $pdf->Line($startX + $i*1.1, $startY, $startX + $i*1.1, $startY+12);
    if ($i % 3 == 0) $pdf->Line($startX + $i*1.1, $startY, $startX + $i*1.1, $startY+16);
}

$pdf->Output('I', 'tiket_bioskop.pdf');
exit; 