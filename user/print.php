<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['tiket_id'])) {
    header("Location: index.php");
    exit();
}

$tiket_id = $_POST['tiket_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT t.*, f.judul, j.tanggal, j.waktu_mulai, j.studio, j.harga 
        FROM tiket t 
        JOIN jadwal j ON t.jadwal_id = j.id 
        JOIN film f ON j.film_id = f.id 
        WHERE t.id = ? AND t.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $tiket_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tiket = $result->fetch_assoc();

if (!$tiket) {
    header("Location: tiket-saya.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - <?php echo $tiket['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 20px;
            }
        }
        .tiket {
            border: 2px dashed #000;
            padding: 20px;
            margin: 20px 0;
        }
        .tiket-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .tiket-body {
            margin-bottom: 20px;
        }
        .tiket-footer {
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="tiket">
            <div class="tiket-header">
                <h2>BIOSKOP</h2>
                <h4>TIKET MASUK</h4>
            </div>
            <div class="tiket-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Film:</strong> <?php echo $tiket['judul']; ?></p>
                        <p><strong>Tanggal:</strong> <?php echo date('d/m/Y', strtotime($tiket['tanggal'])); ?></p>
                        <p><strong>Waktu:</strong> <?php echo date('H:i', strtotime($tiket['waktu_mulai'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Studio:</strong> <?php echo $tiket['studio']; ?></p>
                        <p><strong>Kursi:</strong> <?php echo $tiket['nomor_kursi']; ?></p>
                        <p><strong>Harga:</strong> Rp <?php echo number_format($tiket['harga'], 0, ',', '.'); ?></p>
                    </div>
                </div>
            </div>
            <div class="tiket-footer">
                <p>Tiket ini adalah bukti pembayaran yang sah</p>
                <p>Mohon dibawa saat memasuki studio</p>
            </div>
        </div>
        <div class="text-center no-print">
            <button class="btn btn-primary" onclick="window.print()">Cetak</button>
            <a href="tiket-saya.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>
</html> 