<?php
session_start();
require_once '../config/database.php';

// Ambil data jadwal untuk dropdown dengan JOIN ke tabel film
$query_jadwal = "SELECT j.id, j.tanggal, j.waktu_mulai, f.judul, f.poster 
                 FROM jadwal j 
                 JOIN film f ON j.film_id = f.id 
                 WHERE f.status = 'sedang_tayang'
                 ORDER BY j.tanggal DESC, j.waktu_mulai ASC";
$result_jadwal = $conn->query($query_jadwal);

// Jika ada jadwal yang dipilih
$selected_jadwal = isset($_GET['jadwal_id']) ? $_GET['jadwal_id'] : null;
$kursi_data = [];
$selected_film = null;

if($selected_jadwal) {
    // Ambil data kursi
    $query_kursi = "SELECT * FROM kursi WHERE jadwal_id = ? ORDER BY nomor_kursi ASC";
    $stmt = $conn->prepare($query_kursi);
    $stmt->bind_param("i", $selected_jadwal);
    $stmt->execute();
    $result_kursi = $stmt->get_result();
    while($row = $result_kursi->fetch_assoc()) {
        $kursi_data[] = $row;
    }

    // Ambil data film untuk jadwal yang dipilih
    $query_film = "SELECT f.* FROM film f 
                   JOIN jadwal j ON f.id = j.film_id 
                   WHERE j.id = ?";
    $stmt = $conn->prepare($query_film);
    $stmt->bind_param("i", $selected_jadwal);
    $stmt->execute();
    $result_film = $stmt->get_result();
    if($result_film->num_rows > 0) {
        $selected_film = $result_film->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kursi - Admin Panel</title>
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
        .content {
            padding: 20px;
        }
        .kursi-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 10px;
            margin-top: 20px;
        }
        .kursi {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .kursi.available {
            background-color: #28a745;
            color: white;
        }
        .kursi.booked {
            background-color: #dc3545;
            color: white;
        }
        .screen {
            background-color: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .kursi-button {
            width: 100%;
            height: 100%;
            border: none;
            background: none;
            color: inherit;
            cursor: pointer;
        }
        .film-info {
            margin-bottom: 20px;
        }
        .film-poster {
            max-width: 150px;
            height: auto;
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3 text-white">
                    <h4>Admin Panel</h4>
                </div>
                <nav>
                    <a href="index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="manage_user.php"><i class="fas fa-users me-2"></i> Kelola User</a>
                    <a href="laporan.php"><i class="fas fa-file-pdf me-2"></i> Laporan Tiket</a>
                    <a href="film/list.php"><i class="fas fa-film me-2"></i> List Film</a>
                    <a href="film/manage.php"><i class="fas fa-edit me-2"></i> Manage Film</a>
                    <a href="jadwal/list.php"><i class="fas fa-calendar me-2"></i> List Jadwal</a>
                    <a href="jadwal/manage.php"><i class="fas fa-calendar-alt me-2"></i> Manage Jadwal</a>
                    <a href="jadwal/pesan.php"><i class="fas fa-ticket-alt me-2"></i> Pesan Tiket</a>
                    <a href="kursi.php"><i class="fas fa-chair me-2"></i> Kelola Kursi</a>
                    <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="container-fluid">
                    <h2 class="mb-4">Kelola Kursi</h2>

                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php 
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php 
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-6">
                                    <label for="jadwal" class="form-label">Pilih Jadwal:</label>
                                    <select class="form-select" name="jadwal_id" id="jadwal" required>
                                        <option value="">Pilih Jadwal</option>
                                        <?php while($jadwal = $result_jadwal->fetch_assoc()): ?>
                                            <option value="<?php echo $jadwal['id']; ?>" 
                                                    <?php echo ($selected_jadwal == $jadwal['id']) ? 'selected' : ''; ?>>
                                                <?php echo $jadwal['judul'] . ' - ' . date('d F Y', strtotime($jadwal['tanggal'])) . ' ' . $jadwal['waktu_mulai']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Tampilkan Kursi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php if($selected_jadwal && $selected_film): ?>
                    <div class="card">
                        <div class="card-body">
                            <!-- Informasi Film -->
                            <div class="film-info d-flex align-items-center mb-4">
                                <img src="../assets/images/posters/<?php echo $selected_film['poster']; ?>" 
                                     alt="<?php echo $selected_film['judul']; ?>" 
                                     class="film-poster">
                                <div>
                                    <h4><?php echo $selected_film['judul']; ?></h4>
                                    <p class="mb-1">Genre: <?php echo $selected_film['genre']; ?></p>
                                    <p class="mb-1">Durasi: <?php echo $selected_film['durasi']; ?> menit</p>
                                </div>
                            </div>

                            <div class="screen">
                                <h4>LAYAR</h4>
                            </div>
                            
                            <div class="kursi-grid">
                                <?php
                                // Buat 40 kursi (5 baris x 8 kolom)
                                for($i = 1; $i <= 40; $i++) {
                                    $status = 'available';
                                    $kursi_id = null;
                                    
                                    // Cek status kursi
                                    foreach($kursi_data as $kursi) {
                                        if($kursi['nomor_kursi'] == $i) {
                                            $status = $kursi['status'];
                                            $kursi_id = $kursi['id'];
                                            break;
                                        }
                                    }
                                    
                                    // Jika kursi belum ada di database, buat baru
                                    if(!$kursi_id) {
                                        $query = "INSERT INTO kursi (jadwal_id, nomor_kursi, status) VALUES (?, ?, 'available')";
                                        $stmt = $conn->prepare($query);
                                        $stmt->bind_param("ii", $selected_jadwal, $i);
                                        $stmt->execute();
                                        $kursi_id = $conn->insert_id;
                                    }
                                ?>
                                    <div class="kursi <?php echo $status; ?>">
                                        <form action="proses_kursi.php" method="POST" style="margin: 0;">
                                            <input type="hidden" name="kursi_id" value="<?php echo $kursi_id; ?>">
                                            <input type="hidden" name="status" value="<?php echo $status == 'available' ? 'booked' : 'available'; ?>">
                                            <input type="hidden" name="jadwal_id" value="<?php echo $selected_jadwal; ?>">
                                            <button type="submit" class="kursi-button">
                                                <?php echo $i; ?>
                                            </button>
                                        </form>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="mt-4">
                                <div class="d-flex gap-3">
                                    <div>
                                        <span class="badge bg-success p-2">Tersedia</span>
                                    </div>
                                    <div>
                                        <span class="badge bg-danger p-2">Terpesan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 