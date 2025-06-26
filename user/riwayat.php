<?php
require_once '../config/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data riwayat transaksi
$user_id = $_SESSION['user_id'];
$query = "SELECT p.*, f.judul, j.tanggal, j.waktu_mulai FROM pemesanan p JOIN jadwal j ON p.jadwal_id = j.id JOIN film f ON j.film_id = f.id WHERE p.pengguna_id = $user_id ORDER BY p.tanggal_pemesanan DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Montserrat', helvetica, arial, sans-serif;
            font-size: 14px;
            color: #000000;
            line-height: 1.5;
            font-weight: 400;
            overflow-x: hidden;
            min-height: 100vh;
        }

        * {
            transition: .4s;
        }

        .sidebar {
            min-height: 100vh;
            background-color: rgba(52, 58, 64, 0.9);
            backdrop-filter: blur(10px);
        }
        
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            transition: all 0.3s ease;
        }
        
        .sidebar a:hover {
            background-color: rgba(73, 80, 87, 0.8);
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            background-color: #2a9fff;
            border-left: 4px solid #fff;
        }

        .content { 
            padding: 20px; 
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            color: #000000;
        }

        .page-header h1 {
            color: #000000;
            font-size: 3em;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(255,255,255,0.3);
        }

        .page-header p {
            font-size: 1.1em;
            opacity: 0.8;
            font-weight: 300;
            color: #000000;
        }

        .history-table {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            overflow: hidden;
            color: #000000;
        }

        .history-table .table {
            margin-bottom: 0;
            color: #000000;
        }

        .history-table .table thead th {
            background: rgba(42, 159, 255, 0.3);
            border: none;
            color: #000000;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 1.5rem 1rem;
            font-size: 0.9em;
        }

        .history-table .table tbody td {
            border: none;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 1.5rem 1rem;
            vertical-align: middle;
        }

        .history-table .table tbody tr:hover {
            background: rgba(255,255,255,0.1);
        }

        .movie-title {
            font-weight: 600;
            color: #000000;
            font-size: 1.1em;
        }

        .schedule-info {
            color: #2a9fff;
            font-weight: 600;
            font-size: 0.95em;
        }

        .ticket-count {
            color: #000000;
            font-weight: 500;
            font-size: 1em;
        }

        .total-price {
            color: #28a745;
            font-weight: 700;
            font-size: 1.1em;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85em;
        }

        .status-paid {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
        }

        .status-unpaid {
            background: linear-gradient(45deg, #ffc107, #ff8c00);
            color: white;
        }

        .no-history {
            text-align: center;
            color: #000000;
            font-size: 1.2em;
            padding: 50px 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        @media screen and (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2em;
            }
            
            .history-table .table thead th,
            .history-table .table tbody td {
                padding: 1rem 0.5rem;
                font-size: 0.85em;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3 text-white">
                    <h4><i class="fas fa-film me-2"></i>Bioskop</h4>
                </div>
                <nav>
                    <a href="index.php"><i class="fas fa-home me-2"></i> Beranda</a>
                    <a href="film.php"><i class="fas fa-film me-2"></i> Film</a>
                    <a href="jadwal.php"><i class="fas fa-calendar me-2"></i> Jadwal</a>
                    <a href="tiket-saya.php"><i class="fas fa-ticket-alt me-2"></i> Tiket Saya</a>
                    <a href="riwayat.php" class="active"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a>
                    <a href="profil.php"><i class="fas fa-user me-2"></i> Profil</a>
                    <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="page-header">
                    <h1>Riwayat Transaksi</h1>
                    <p>Lihat semua riwayat pemesanan tiket Anda</p>
                </div>
                
                <div class="container-fluid">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <div class="history-table">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><i class="fas fa-calendar me-2"></i>Tanggal Pemesanan</th>
                                            <th><i class="fas fa-film me-2"></i>Film</th>
                                            <th><i class="fas fa-clock me-2"></i>Jadwal</th>
                                            <th><i class="fas fa-ticket-alt me-2"></i>Jumlah Tiket</th>
                                            <th><i class="fas fa-tag me-2"></i>Total Harga</th>
                                            <th><i class="fas fa-info-circle me-2"></i>Status Pembayaran</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($p = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <div class="schedule-info"><?php echo date('d/m/Y H:i', strtotime($p['tanggal_pemesanan'])); ?></div>
                                                </td>
                                                <td>
                                                    <div class="movie-title"><?php echo htmlspecialchars($p['judul']); ?></div>
                                                </td>
                                                <td>
                                                    <div class="schedule-info"><?php echo date('d/m/Y', strtotime($p['tanggal'])); ?> | <?php echo $p['waktu_mulai']; ?> WIB</div>
                                                </td>
                                                <td>
                                                    <div class="ticket-count"><?php echo $p['jumlah_tiket']; ?> tiket</div>
                                                </td>
                                                <td>
                                                    <div class="total-price">Rp <?php echo number_format($p['total_harga'], 0, ',', '.'); ?></div>
                                                </td>
                                                <td>
                                                    <span class="status-badge <?php echo $p['status_pembayaran'] == 'sudah_bayar' ? 'status-paid' : 'status-unpaid'; ?>">
                                                        <?php echo ucfirst(str_replace('_', ' ', $p['status_pembayaran'])); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="no-history">
                            <i class="fas fa-history fa-3x mb-3"></i>
                            <p>Belum ada riwayat transaksi.</p>
                            <p>Mulai pesan tiket film untuk melihat riwayat di sini!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 