<?php
require_once '../config/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data tiket user
$user_id = $_SESSION['user_id'];
$query = "SELECT p.*, f.judul, j.tanggal, j.waktu_mulai FROM pemesanan p JOIN jadwal j ON p.jadwal_id = j.id JOIN film f ON j.film_id = f.id WHERE p.pengguna_id = $user_id ORDER BY p.tanggal_pemesanan DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - Bioskop</title>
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

        .ticket-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            color: #000000;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .ticket-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #2a9fff, #28a745);
        }

        .ticket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 15px 35px rgba(0,0,0,0.3);
            background: rgba(255,255,255,0.15);
        }

        .ticket-header {
            border-bottom: 2px dashed rgba(255,255,255,0.3);
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .ticket-header h4 {
            color: #000000;
            font-weight: 700;
            font-size: 1.5em;
            margin-bottom: 0.5rem;
        }

        .ticket-header p {
            color: #000000;
            font-size: 1em;
            margin-bottom: 0;
        }

        .ticket-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .info-item {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .info-label {
            color: #333333;
            font-size: 0.9em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .info-value {
            color: #000000;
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

        .btn {
            padding: .8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(45deg, #007bff, #2a9fff);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #1a7bb8);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(0, 123, 255, 0.3);
            color: white;
        }

        .no-tickets {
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
            
            .ticket-card {
                padding: 1.5rem;
            }
            
            .ticket-info {
                grid-template-columns: 1fr;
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
                    <a href="tiket-saya.php" class="active"><i class="fas fa-ticket-alt me-2"></i> Tiket Saya</a>
                    <a href="riwayat.php"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a>
                    <a href="profil.php"><i class="fas fa-user me-2"></i> Profil</a>
                    <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="page-header">
                    <h1>Tiket Saya</h1>
                    <p>Kelola dan unduh tiket film Anda</p>
                </div>
                
                <div class="container-fluid">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($p = $result->fetch_assoc()): ?>
                            <div class="ticket-card">
                                <div class="ticket-header">
                                    <h4><i class="fas fa-film me-2"></i><?php echo htmlspecialchars($p['judul']); ?></h4>
                                    <p>
                                        <i class="fas fa-calendar me-2"></i>
                                        <?php echo date('d F Y', strtotime($p['tanggal'])); ?> | <?php echo $p['waktu_mulai']; ?> WIB
                                    </p>
                                </div>
                                
                                <div class="ticket-info">
                                    <div class="info-item">
                                        <div class="info-label">Jumlah Tiket</div>
                                        <div class="info-value"><?php echo $p['jumlah_tiket']; ?> tiket</div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Total Harga</div>
                                        <div class="info-value">Rp <?php echo number_format($p['total_harga'], 0, ',', '.'); ?></div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Status Pembayaran</div>
                                        <div class="info-value">
                                            <span class="status-badge <?php echo $p['status_pembayaran'] == 'sudah_bayar' ? 'status-paid' : 'status-unpaid'; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $p['status_pembayaran'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="info-item">
                                        <div class="info-label">Tanggal Pemesanan</div>
                                        <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($p['tanggal_pemesanan'])); ?></div>
                                    </div>
                                </div>
                                
                                <?php if ($p['status_pembayaran'] == 'sudah_bayar'): ?>
                                    <a href="tiket.php?pemesanan_id=<?php echo $p['id']; ?>" class="btn btn-primary" target="_blank">
                                        <i class="fas fa-download me-2"></i>Lihat Tiket
                                    </a>
                                <?php else: ?>
                                    <a href="bayar.php?pemesanan_id=<?php echo $p['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-tickets">
                            <i class="fas fa-ticket-alt fa-3x mb-3"></i>
                            <p>Anda belum memiliki tiket aktif.</p>
                            <p>Silakan pesan tiket film terlebih dahulu!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 