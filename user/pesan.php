<?php

require_once '../config/database.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
if (!isset($_GET['jadwal_id'])) {
    echo '<div class="alert alert-danger">Jadwal tidak ditemukan.</div>';
    exit;
}
$jadwal_id = intval($_GET['jadwal_id']);
// Ambil data jadwal dan film
$q = "SELECT j.*, f.judul, f.poster, f.durasi, f.genre FROM jadwal j JOIN film f ON j.film_id = f.id WHERE j.id = $jadwal_id";
$res = $conn->query($q);
if (!$res || $res->num_rows == 0) {
    echo '<div class="alert alert-danger">Jadwal tidak ditemukan.</div>';
    exit;
}
$jadwal = $res->fetch_assoc();
// Ambil semua kursi yang sudah ada di database
$kursi_data = [];
$qr = $conn->query("SELECT nomor_kursi, status FROM kursi WHERE jadwal_id = $jadwal_id");
while($row = $qr->fetch_assoc()) {
    $kursi_data[$row['nomor_kursi']] = $row['status'];
}
// Proses pemesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kursi']) && is_array($_POST['kursi'])) {
    $abjad = range('A', 'E');
    $kolom = 8;
    $kursi_dipesan = array_filter($_POST['kursi'], function($k) use ($kursi_data) {
        return !isset($kursi_data[$k]) || $kursi_data[$k] === 'tersedia';
    });
    $jumlah_tiket = count($kursi_dipesan);
    if ($jumlah_tiket > 0) {
        $total_harga = $jumlah_tiket * floatval($jadwal['harga_tiket']);
        $user_id = $_SESSION['user_id'];
        // Insert ke pemesanan
        $stmt = $conn->prepare("INSERT INTO pemesanan (pengguna_id, jadwal_id, jumlah_tiket, total_harga, status_pembayaran) VALUES (?, ?, ?, ?, 'belum_bayar')");
        $stmt->bind_param('iiid', $user_id, $jadwal_id, $jumlah_tiket, $total_harga);
        if ($stmt->execute()) {
            $pemesanan_id = $stmt->insert_id;
            // Insert/update status kursi
            foreach ($kursi_dipesan as $kursi) {
                if (!isset($kursi_data[$kursi])) {
                    $stmt2 = $conn->prepare("INSERT INTO kursi (jadwal_id, nomor_kursi, status) VALUES (?, ?, 'terpesan')");
                    $stmt2->bind_param('is', $jadwal_id, $kursi);
                    $stmt2->execute();
                } else {
                    $conn->query("UPDATE kursi SET status = 'terpesan' WHERE jadwal_id = $jadwal_id AND nomor_kursi = '".$conn->real_escape_string($kursi)."'");
                }
            }
            header("Location: bayar.php?pemesanan_id=$pemesanan_id");
            exit;
        } else {
            echo '<div class="alert alert-danger">Gagal memesan tiket.</div>';
        }
    } else {
        echo '<div class="alert alert-warning">Tidak ada kursi yang dipilih atau kursi sudah terpesan.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Kursi - <?php echo htmlspecialchars($jadwal['judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content { padding: 20px; }
        .kursi-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 10px; margin-top: 20px; }
        .kursi { padding: 10px; text-align: center; border: 1px solid #ddd; border-radius: 5px; }
        .kursi.tersedia { background-color: #28a745; color: white; }
        .kursi.terpesan { background-color: #dc3545; color: white; }
        .screen { background-color: #343a40; color: white; padding: 20px; text-align: center; margin-bottom: 30px; border-radius: 5px; }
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
                <h2>Pilih Kursi untuk <?php echo htmlspecialchars($jadwal['judul']); ?></h2>
                <p><strong>Tanggal:</strong> <?php echo date('d F Y', strtotime($jadwal['tanggal'])); ?> | <strong>Jam:</strong> <?php echo $jadwal['waktu_mulai']; ?></p>
                <div class="screen"><h4>LAYAR</h4></div>
                <form method="post">
                    <div class="kursi-grid">
                        <?php
                        $abjad = range('A', 'E');
                        $kolom = 8;
                        foreach ($abjad as $baris) {
                            for ($i = 1; $i <= $kolom; $i++) {
                                $label = $baris . $i;
                                $status = isset($kursi_data[$label]) ? $kursi_data[$label] : 'tersedia';
                                echo '<div class="kursi ' . $status . '">';
                                echo '<input type="checkbox" name="kursi[]" value="' . $label . '" id="' . $label . '" ' . ($status == 'terpesan' ? 'disabled' : '') . '>'; 
                                echo '<label for="' . $label . '">' . $label . '</label>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-success">Tersedia</span>
                        <span class="badge bg-danger">Terpesan</span>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Pesan Tiket</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 