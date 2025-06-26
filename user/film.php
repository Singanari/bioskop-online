<?php
// film.php
// Halaman detail film
// ... existing code ...
// TODO: Tampilkan detail film berdasarkan id yang dipilih user 
require_once '../config/database.php';
$sql = "SELECT * FROM film WHERE status = 'sedang_tayang' ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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

        .movie-card {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            max-width: 800px;
            height: 400px;
            display: block;
            margin: 2vh auto;
            border-radius: 12px;
            box-shadow: 0px 15px 35px 0px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .movie-card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 25px 50px 0px rgba(0,0,0,0.4);
        }

        .movie-card__overlay {
            width: 100%;
            height: 100%;
            border-radius: 12px;
            background: linear-gradient(to right, rgba(42,159,255,.2) 0%,rgba(33,33,32,0.9) 60%,rgba(33,33,32,0.95) 100%);
            background-blend-mode: multiply;
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            left: 0;
        }

        .movie-card__share {
            padding: 1em;
            display: inline-block;
            width: 100%;
            max-width: 130px;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 10;
        }

        .movie-card__icon {
            color: #ffffff;
            mix-blend-mode: lighten;
            opacity: .4;
            background: none;
            border: none;
            padding: 0;
            margin-right: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .movie-card__icon:hover {
            opacity: 1;
            mix-blend-mode: lighten;
            transform: scale(1.1);
        }

        .movie-card__icon i {
            font-size: 1.2em;
        }

        .movie-card__content {
            width: 100%;
            max-width: 370px;
            display: flex;
            align-items: flex-start;
            flex-direction: column;
            position: absolute;
            right: 0;
            top: 0;
            padding: 2em 1.5em 1.5em;
            height: 100%;
            justify-content: center;
        }

        .movie-card__header {
            margin-bottom: 2em;
        }

        .movie-card__title {
            color: #ffffff;
            margin-bottom: .25em;
            opacity: .95;
            font-size: 2.2em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1.1;
        }

        .movie-card__info {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: .9em;
            color: #2a9fff;
            line-height: 1;
            margin: 0;
            font-weight: 700;
            opacity: .8;
        }

        .movie-card__desc {
            font-weight: 300;
            opacity: .84;
            margin-bottom: 2em;
            line-height: 1.6;
            font-size: 0.95em;
        }

        .btn {
            padding: .8rem 2rem;
            background-color: rgba(255,255,255,.1);
            color: rgba(255,255,255,1);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background-color: #2a9fff;
            border-color: #2a9fff;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(42,159,255,0.3);
        }

        .btn::before {
            font-family: 'Material Icons';
            content: '\e037';
            vertical-align: middle;
            font-size: 1.2em;
            padding-right: .5em;
        }

        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            padding: 20px 0;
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

        @media screen and (max-width: 768px) {
            .movie-card {
                height: 500px;
                margin: 1vh auto;
            }
            
            .movie-card__overlay {
                background: linear-gradient(to bottom, rgba(42,159,255,.2) 0%,rgba(33,33,32,0.9) 60%,rgba(33,33,32,0.95) 100%);
            }
            
            .movie-card__content {
                width: 100%;
                max-width: 100%;
                padding: 1.5em 1em;
                text-align: center;
                justify-content: flex-end;
            }
            
            .movie-card__title {
                font-size: 1.8em;
            }
            
            .movie-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .page-header h1 {
                font-size: 2.2em;
            }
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
                <a href="film.php" class="active"><i class="fas fa-film me-2"></i> Film</a>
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
                <h1>Film Terbaru</h1>
                <p>Nikmati pengalaman menonton film terbaik di bioskop kami</p>
            </div>
            
            <div class="movie-grid">
                <?php if ($result && $result->num_rows > 0):
                    while($film = $result->fetch_assoc()): ?>
                    <div class="movie-card" style="background-image: url('../assets/images/posters/<?php echo $film['poster']; ?>')" data-movie="<?php echo htmlspecialchars($film['judul']); ?>">
                        <div class="movie-card__overlay"></div>
                        <div class="movie-card__share">
                            <button class="movie-card__icon">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="movie-card__icon">
                                <i class="fas fa-share"></i>
                            </button>
                            <button class="movie-card__icon">
                                <i class="fas fa-bookmark"></i>
                            </button>
                        </div>
                        <div class="movie-card__content">
                            <div class="movie-card__header">
                                <h1 class="movie-card__title"><?php echo htmlspecialchars($film['judul']); ?></h1>
                                <h4 class="movie-card__info"><?php echo htmlspecialchars($film['genre']); ?> • <?php echo htmlspecialchars($film['durasi']); ?> menit</h4>
                            </div>
                            <p class="movie-card__desc"><?php echo htmlspecialchars(substr($film['deskripsi'], 0, 150)) . (strlen($film['deskripsi']) > 150 ? '...' : ''); ?></p>
                            <a href="detail.php?id=<?php echo $film['id']; ?>" class="btn">Lihat Detail</a>
                        </div>
                    </div>
                <?php endwhile; else: ?>
                    <div class="no-movies">
                        <i class="fas fa-film fa-3x mb-3"></i>
                        <p>Belum ada film yang sedang tayang saat ini.</p>
                        <p>Silakan cek kembali nanti!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Tambahkan efek hover yang lebih smooth
document.querySelectorAll('.movie-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// Tambahkan efek klik untuk tombol share
document.querySelectorAll('.movie-card__icon').forEach(icon => {
    icon.addEventListener('click', function(e) {
        e.stopPropagation();
        // Tambahkan animasi atau fungsi sesuai kebutuhan
        this.style.transform = 'scale(1.2)';
        setTimeout(() => {
            this.style.transform = 'scale(1)';
        }, 200);
    });
});
</script>
</body>
</html> 