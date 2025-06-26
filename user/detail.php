<?php
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header('Location: film.php');
    exit();
}

$film_id = intval($_GET['id']);
$query = "SELECT * FROM film WHERE id = $film_id";
$result = $conn->query($query);

if (!$result || $result->num_rows == 0) {
    header('Location: film.php');
    exit();
}

$film = $result->fetch_assoc();

// Ambil jadwal untuk film ini
$jadwal_query = "SELECT * FROM jadwal WHERE film_id = $film_id ORDER BY tanggal ASC, waktu_mulai ASC";
$jadwal_result = $conn->query($jadwal_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($film['judul']); ?> - Detail Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Inter, sans-serif;
        }

        body {
            background: #f5f5f5;
            min-height: 100vh;
        }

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

        .movie-detail {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .movie-header {
            position: relative;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            padding: 40px;
            color: white;
        }

        .movie-poster {
            width: 200px;
            height: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            margin-right: 30px;
        }

        .movie-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .movie-info {
            flex: 1;
        }

        .movie-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .movie-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .movie-description {
            font-size: 1.1rem;
            line-height: 1.6;
            opacity: 0.9;
        }

        .movie-content {
            padding: 40px;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .schedule-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            border-left: 4px solid #007bff;
            transition: transform 0.3s;
        }

        .schedule-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .schedule-date {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .schedule-time {
            font-size: 1.1rem;
            color: #007bff;
            margin-bottom: 15px;
        }

        .schedule-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #28a745;
            margin-bottom: 15px;
        }

        .btn-pesan {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn-pesan:hover {
            background: #218838;
            color: white;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            background: #5a6268;
            color: white;
        }

        .no-schedule {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .movie-header {
                flex-direction: column;
                text-align: center;
                height: auto;
                padding: 20px;
            }

            .movie-poster {
                margin-right: 0;
                margin-bottom: 20px;
                width: 150px;
                height: 225px;
            }

            .movie-title {
                font-size: 2rem;
            }

            .movie-meta {
                flex-direction: column;
                gap: 10px;
            }

            .schedule-grid {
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
                <a href="film.php" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Film
                </a>
                
                <div class="movie-detail">
                    <div class="movie-header">
                        <div class="movie-poster">
                            <img src="../assets/images/posters/<?php echo htmlspecialchars($film['poster']); ?>" alt="<?php echo htmlspecialchars($film['judul']); ?>">
                        </div>
                        <div class="movie-info">
                            <h1 class="movie-title"><?php echo htmlspecialchars($film['judul']); ?></h1>
                            <div class="movie-meta">
                                <span><i class="fas fa-clock me-2"></i>Durasi: <?php echo htmlspecialchars($film['durasi']); ?> menit</span>
                                <span><i class="fas fa-star me-2"></i>Rating: <?php echo isset($film['rating']) ? htmlspecialchars($film['rating']) : 'N/A'; ?></span>
                                <span><i class="fas fa-calendar me-2"></i>Tahun: <?php echo isset($film['tahun']) ? htmlspecialchars($film['tahun']) : 'N/A'; ?></span>
                            </div>
                            <p class="movie-description"><?php echo htmlspecialchars($film['deskripsi']); ?></p>
                        </div>
                    </div>
                    
                    <div class="movie-content">
                        <h2 class="section-title">Jadwal Tayang</h2>
                        
                        <?php if ($jadwal_result && $jadwal_result->num_rows > 0): ?>
                            <div class="schedule-grid">
                                <?php while($jadwal = $jadwal_result->fetch_assoc()): ?>
                                    <div class="schedule-card">
                                        <div class="schedule-date">
                                            <?php echo date('l, d F Y', strtotime($jadwal['tanggal'])); ?>
                                        </div>
                                        <div class="schedule-time">
                                            <i class="fas fa-clock me-2"></i><?php echo $jadwal['waktu_mulai']; ?>
                                        </div>
                                        <div class="schedule-price">
                                            Rp <?php echo number_format($jadwal['harga_tiket'], 0, ',', '.'); ?>
                                        </div>
                                        <a href="pesan.php?jadwal_id=<?php echo $jadwal['id']; ?>" class="btn-pesan">
                                            <i class="fas fa-ticket-alt me-2"></i>Pesan Tiket
                                        </a>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="no-schedule">
                                <i class="fas fa-calendar-times fa-3x mb-3 text-muted"></i>
                                <p>Belum ada jadwal tayang untuk film ini.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
