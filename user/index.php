<?php
require_once '../config/database.php';

// Cache key for film data
$cache_key = 'films_sedang_tayang';
$films_data = SimpleCache::get($cache_key);

if ($films_data === false) {
    // Optimized query - only select needed columns
    $sql = "SELECT id, judul, deskripsi, durasi, genre, poster, rating, tahun_rilis 
            FROM film 
            WHERE status = 'sedang_tayang' 
            ORDER BY id DESC 
            LIMIT 20";
    $result = $conn->query($sql);
    
    $films_data = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $films_data[] = $row;
        }
    }
    
    // Cache for 5 minutes
    SimpleCache::set($cache_key, $films_data);
} else {
    // Convert cached data back to result-like structure
    $result = (object)['num_rows' => count($films_data)];
}

$page_title = 'Beranda';
$meta_description = 'Temukan film-film terbaru yang sedang tayang di bioskop kami. Pesan tiket online dengan mudah dan cepat.';
?>
<?php include '../includes/header.php'; ?>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Montserrat', helvetica, arial, sans-serif;
            font-size: 14px;
            color: #cfd6e1;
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
            color: #ffffff;
        }

        .page-header h1 {
            font-size: 3em;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .page-header p {
            font-size: 1.1em;
            opacity: 0.8;
            font-weight: 300;
        }

        .movie-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
        }

        .movie-card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 15px 35px rgba(0,0,0,0.3);
            background: rgba(255,255,255,0.15);
        }

        .movie-card .card-img-top {
            height: 300px;
            object-fit: cover;
            transition: all 0.4s ease;
        }

        .movie-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .movie-card .card-body {
            background: rgba(0,0,0,0.3);
            color: #ffffff;
            padding: 1.5rem;
        }

        .movie-card .card-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.2em;
            margin-bottom: 1rem;
        }

        .movie-card .card-text {
            color: #e0e0e0;
            margin-bottom: 1.5rem;
        }

        .movie-card .text-muted {
            color: #b0b0b0 !important;
        }

        .btn {
            padding: .6rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            margin: 0.2rem;
        }

        .btn-info {
            background: linear-gradient(45deg, #17a2b8, #20c997);
            border: none;
            color: white;
        }

        .btn-info:hover {
            background: linear-gradient(45deg, #138496, #1ea085);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(23, 162, 184, 0.3);
        }

        .btn-primary {
            background: linear-gradient(45deg, #007bff, #2a9fff);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #1a7bb8);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(0, 123, 255, 0.3);
        }

        .promo-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            color: #ffffff;
            margin-top: 3rem;
        }

        .promo-card .card-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.5em;
            margin-bottom: 1.5rem;
        }

        .alert {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: #ffffff;
            backdrop-filter: blur(10px);
        }

        .alert-info {
            background: rgba(23, 162, 184, 0.2);
            border-color: rgba(23, 162, 184, 0.3);
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border-color: rgba(40, 167, 69, 0.3);
        }

        .alert h5 {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .alert p {
            color: #e0e0e0;
            margin-bottom: 0;
        }

        .no-movies {
            text-align: center;
            color: #ffffff;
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
            
            .movie-card .card-img-top {
                height: 200px;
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
                    <a href="index.php" class="active"><i class="fas fa-home me-2"></i> Beranda</a>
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
                <div class="page-header">
                    <h1>Selamat Datang</h1>
                    <p>Nikmati pengalaman menonton film terbaik di bioskop kami</p>
                </div>
                
                <div class="container-fluid">
                    <h2 class="mb-4 text-white" style="font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">Film yang Sedang Tayang</h2>
                    
                    <!-- Film Cards -->
                    <div class="row">
                        <?php if (!empty($films_data)):
                            foreach($films_data as $film): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card movie-card h-100">
                                    <img data-src="../assets/images/posters/<?php echo $film['poster']; ?>" 
                                         src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='450'%3E%3Crect width='100%25' height='100%25' fill='%23f8f9fa'/%3E%3Ctext x='50%25' y='50%25' text-anchor='middle' dy='.3em' fill='%23666'%3ELoading...%3C/text%3E%3C/svg%3E"
                                         class="card-img-top lazy" alt="<?php echo htmlspecialchars($film['judul']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($film['judul']); ?></h5>
                                        <p class="card-text">
                                            <small class="text-muted">Genre: <?php echo htmlspecialchars($film['genre']); ?></small><br>
                                            <small class="text-muted">Durasi: <?php echo htmlspecialchars($film['durasi']); ?> menit</small>
                                            <?php if (isset($film['rating']) && $film['rating']): ?>
                                            <br><small class="text-warning">★ <?php echo htmlspecialchars($film['rating']); ?></small>
                                            <?php endif; ?>
                                        </p>
                                        <a href="detail.php?id=<?php echo $film['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                        <a href="jadwal.php?film_id=<?php echo $film['id']; ?>" class="btn btn-primary btn-sm">Lihat Jadwal</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <div class="col-12">
                                <div class="no-movies">
                                    <i class="fas fa-film fa-3x mb-3"></i>
                                    <p>Belum ada film yang sedang tayang saat ini.</p>
                                    <p>Silakan cek kembali nanti!</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Promo Section -->
                    <div class="card promo-card">
                        <div class="card-body">
                            <h3 class="card-title"><i class="fas fa-gift me-2"></i>Promo Spesial</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <h5><i class="fas fa-ticket-alt me-2"></i>Paket Hemat</h5>
                                        <p>Dapatkan diskon 20% untuk pembelian minimal 4 tiket!</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-success">
                                        <h5><i class="fas fa-gift me-2"></i>Member Card</h5>
                                        <p>Dapatkan poin reward setiap pembelian tiket!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 