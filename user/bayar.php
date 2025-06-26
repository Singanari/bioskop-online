<?php

require_once '../config/database.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
if (!isset($_GET['pemesanan_id'])) {
    echo '<div class="alert alert-danger">Pemesanan tidak ditemukan.</div>';
    exit;
}
$pemesanan_id = intval($_GET['pemesanan_id']);
// Ambil data pemesanan dan jadwal
$q = "SELECT p.*, j.tanggal, j.waktu_mulai, j.harga_tiket, f.judul FROM pemesanan p JOIN jadwal j ON p.jadwal_id = j.id JOIN film f ON j.film_id = f.id WHERE p.id = $pemesanan_id AND p.pengguna_id = " . $_SESSION['user_id'];
$res = $conn->query($q);
if (!$res || $res->num_rows == 0) {
    echo '<div class="alert alert-danger">Pemesanan tidak ditemukan.</div>';
    exit;
}
$pemesanan = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #343a40; }
        .sidebar a { color: #fff; text-decoration: none; padding: 10px 15px; display: block; }
        .sidebar a:hover { background-color: #495057; }
        .content { padding: 20px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0 sidebar">
            <div class="p-3 text-white">
                <h4>User Panel</h4>
            </div>
            <nav>
                <a href="index.php"><i class="fas fa-home me-2"></i> Beranda</a>
                <a href="film.php"><i class="fas fa-film me-2"></i> Film</a>
                <a href="jadwal.php"><i class="fas fa-calendar me-2"></i> Jadwal</a>
                <a href="tiket-saya.php"><i class="fas fa-ticket-alt me-2"></i> Tiket Saya</a>
                <a href="riwayat.php"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a>
                <a href="profil.php"><i class="fas fa-user me-2"></i> Profil</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </nav>
        </div>
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 content">
            <div class="container-fluid">
                <h2>Pembayaran Tiket</h2>
                <p><strong>Film:</strong> <?php echo htmlspecialchars($pemesanan['judul']); ?></p>
                <p><strong>Tanggal:</strong> <?php echo date('d F Y', strtotime($pemesanan['tanggal'])); ?> | <strong>Jam:</strong> <?php echo $pemesanan['waktu_mulai']; ?></p>
                <p><strong>Jumlah Tiket:</strong> <?php echo $pemesanan['jumlah_tiket']; ?></p>
                <p><strong>Total Harga:</strong> Rp <?php echo number_format($pemesanan['total_harga'], 0, ',', '.'); ?></p>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#konfirmasiModal">Konfirmasi Pembayaran</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Konfirmasi Pembayaran -->
<div class="modal fade" id="konfirmasiModal" tabindex="-1" aria-labelledby="konfirmasiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="konfirmasiModalLabel">Konfirmasi Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modal-body-content">
        Apakah Anda yakin ingin melakukan pembayaran tiket ini?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" id="btn-konfirmasi-bayar">Ya, Bayar</button>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('btn-konfirmasi-bayar').onclick = function() {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById('modal-body-content').innerHTML = '<div class="alert alert-success">Pembayaran berhasil! Tiket Anda sudah lunas.<br><a href="tiket-saya.php" class="btn btn-success mt-3">Lihat Tiket Saya</a></div>';
            document.querySelector('#konfirmasiModal .modal-footer').style.display = 'none';
        } else {
            document.getElementById('modal-body-content').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat pembayaran.</div>';
        }
    };
    xhr.send('ajax_bayar=1');
};
</script>
<?php
// AJAX handler
if (isset($_POST['ajax_bayar'])) {
    $conn->query("UPDATE pemesanan SET status_pembayaran = 'sudah_bayar' WHERE id = $pemesanan_id");
    exit;
}
?> 