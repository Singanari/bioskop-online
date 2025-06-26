<?php
require_once '../config/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data tiket berdasarkan ID pemesanan
if (isset($_GET['pemesanan_id'])) {
    $pemesanan_id = intval($_GET['pemesanan_id']);
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT p.*, f.judul, f.genre, j.tanggal, j.waktu_mulai, j.harga_tiket, u.username 
              FROM pemesanan p 
              JOIN jadwal j ON p.jadwal_id = j.id 
              JOIN film f ON j.film_id = f.id 
              JOIN users u ON p.pengguna_id = u.id 
              WHERE p.id = ? AND p.pengguna_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $pemesanan_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tiket = $result->fetch_assoc();
    
    if (!$tiket) {
        header("Location: tiket-saya.php");
        exit();
    }
} else {
    header("Location: tiket-saya.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Film - <?php echo htmlspecialchars($tiket['judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,700,800" rel="stylesheet">
    <style>
        body {
            background: #f0f0f0;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .cardWrap {
            max-width: 430px;
            margin: 3em auto 1em auto;
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            overflow: visible;
            display: flex;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            border-radius: 10px;
            background: none;
        }

        .cardLeft {
            background: linear-gradient(to bottom, #e84c3d 0%, #e84c3d 26%, #ecedef 26%, #ecedef 100%);
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            padding: 1.5em 1.2em 1.5em 1.5em;
            width: 70%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 220px;
            box-sizing: border-box;
        }

        .cardRight {
            background: #fff;
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            border-left: .18em dashed #e84c3d;
            width: 30%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 220px;
            color: #e84c3d;
            box-sizing: border-box;
        }

        h1 {
            font-size: 1.2em;
            margin: 0 0 0.5em 0;
            color: #fff;
            font-weight: 700;
            letter-spacing: 1px;
        }

        h1 span {
            font-weight: 400;
            font-size: 0.9em;
            color: #f7d9d5;
        }

        .info-row {
            margin-bottom: 0.7em;
        }

        .info-label {
            font-size: 0.8em;
            color: black;
            margin-bottom: 0.1em;
            display: block;
        }

        .info-value {
            font-size: 1.05em;
            color: #222;
            font-weight: 600;
            background: none;
            word-break: break-word;
        }

        .cardRight .number {
            text-align: center;
            margin-bottom: 1em;
        }

        .cardRight .number h3 {
            color: #e84c3d;
            margin: 0 0 0.2em 0;
            font-size: 1.7em;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .cardRight .number span {
            color: #888;
            font-size: 0.8em;
            font-weight: 400;
        }

        .barcode {
            height: 1.5em;
            width: 80px;
            margin: 0 auto;
            background: repeating-linear-gradient(90deg, #343434, #343434 2px, transparent 2px, transparent 6px);
            border-radius: 2px;
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
        }

        .me-2 {
            margin-right: 0.5rem;
        }

        @media print {
            .btn {
                display: none;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                padding: 0;
            }
        }

        @media screen and (max-width: 768px) {
            .cardWrap {
                transform: scale(0.8);
                width: 100%;
                max-width: 27em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cardWrap">
            <div class="cardLeft">
                <h1>Ticket <span></span></h1>
                <div class="info-row">
                    <span class="info-label">Film</span>
                    <span class="info-value"><?php echo htmlspecialchars($tiket['judul']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value"><?php echo htmlspecialchars($tiket['username']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Tiket</span>
                    <span class="info-value"><?php echo htmlspecialchars($tiket['jumlah_tiket']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal</span>
                    <span class="info-value"><?php echo htmlspecialchars($tiket['tanggal']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jam Tayang</span>
                    <span class="info-value"><?php echo htmlspecialchars($tiket['waktu_mulai']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Harga Tiket</span>
                    <span class="info-value"><?php echo htmlspecialchars($tiket['harga_tiket']); ?></span>
                </div>
            </div>
            <div class="cardRight">
                <div class="number">
                    <h3><?php echo htmlspecialchars($tiket['jumlah_tiket']); ?></h3>
                    <span>Jumlah Tiket</span>
                </div>
                <div class="barcode"></div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="fas fa-print"></i> Cetak Tiket
            </button>
            <a href="tiket-saya.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 