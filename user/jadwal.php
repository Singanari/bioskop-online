<?php


require_once '../config/database.php';
$where = '';
if (isset($_GET['film_id'])) {
    $film_id = intval($_GET['film_id']);
    $where = "WHERE j.film_id = $film_id";
}
$query = "SELECT j.*, f.judul, f.poster FROM jadwal j JOIN film f ON j.film_id = f.id $where ORDER BY j.tanggal DESC, j.waktu_mulai ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Film</title>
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

        .schedule-table {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            overflow: hidden;
            color: #000000;
        }

        .schedule-table .table {
            margin-bottom: 0;
            color: #000000;
        }

        .schedule-table .table thead th {
            background: rgba(42, 159, 255, 0.3);
            border: none;
            color: #000000;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 1.5rem 1rem;
            font-size: 0.9em;
        }

        .schedule-table .table tbody td {
            border: none;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 1.5rem 1rem;
            vertical-align: middle;
        }

        .schedule-table .table tbody tr:hover {
            background: rgba(255,255,255,0.1);
        }

        .movie-poster {
            width: 60px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }

        .movie-title {
            font-weight: 600;
            color: #000000;
            font-size: 1.1em;
        }

        .schedule-date {
            color: #2a9fff;
            font-weight: 600;
            font-size: 0.95em;
        }

        .schedule-time {
            color: #000000;
            font-weight: 500;
            font-size: 1em;
        }

        .ticket-price {
            color: #28a745;
            font-weight: 700;
            font-size: 1.1em;
        }

        .btn {
            padding: .6rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(45deg, #218838, #1ea085);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }

        .no-schedule {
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
            
            .schedule-table .table thead th,
            .schedule-table .table tbody td {
                padding: 1rem 0.5rem;
                font-size: 0.85em;
            }
            
            .movie-poster {
                width: 40px;
                height: 60px;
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
                <a href="jadwal.php" class="active"><i class="fas fa-calendar me-2"></i> Jadwal</a>
                <a href="tiket-saya.php"><i class="fas fa-ticket-alt me-2"></i> Tiket Saya</a>
                <a href="riwayat.php"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a>
                <a href="profil.php"><i class="fas fa-user me-2"></i> Profil</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 content">
            <div class="page-header">
                <h1>Jadwal Film</h1>
                <p>Pilih jadwal yang sesuai dengan waktu luang Anda</p>
            </div>
            
            <div class="container-fluid">
                <?php if ($result && $result->num_rows > 0): ?>
                <div class="schedule-table">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-image me-2"></i>Poster</th>
                                    <th><i class="fas fa-film me-2"></i>Judul Film</th>
                                    <th><i class="fas fa-calendar me-2"></i>Tanggal</th>
                                    <th><i class="fas fa-clock me-2"></i>Waktu Mulai</th>
                                    <th><i class="fas fa-tag me-2"></i>Harga Tiket</th>
                                    <th><i class="fas fa-ticket-alt me-2"></i>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="../assets/images/posters/<?php echo $row['poster']; ?>" class="movie-poster" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                                    </td>
                                    <td>
                                        <div class="movie-title"><?php echo htmlspecialchars($row['judul']); ?></div>
                                    </td>
                                    <td>
                                        <div class="schedule-date"><?php echo date('d F Y', strtotime($row['tanggal'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="schedule-time"><?php echo $row['waktu_mulai']; ?></div>
                                    </td>
                                    <td>
                                        <div class="ticket-price">Rp <?php echo number_format($row['harga_tiket'], 0, ',', '.'); ?></div>
                                    </td>
                                    <td>
                                        <a href="pesan.php?jadwal_id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-shopping-cart me-1"></i>Pesan
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="no-schedule">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                    <p>Tidak ada jadwal tersedia saat ini.</p>
                    <p>Silakan cek kembali nanti!</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 