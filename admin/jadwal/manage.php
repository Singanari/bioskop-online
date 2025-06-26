<?php
session_start();
require_once '../../config/database.php';


$edit_mode = false;
$jadwal_data = null;

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM jadwal WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $jadwal_data = $result->fetch_assoc();
        $edit_mode = true;
    }
}

// Ambil data film untuk dropdown
$sql_film = "SELECT id, judul FROM film ORDER BY judul ASC";
$result_film = $conn->query($sql_film);

// Siapkan data untuk form
$film_id = $edit_mode ? $jadwal_data['film_id'] : '';
$tanggal = $edit_mode ? $jadwal_data['tanggal'] : '';
$waktu_mulai = $edit_mode ? $jadwal_data['waktu_mulai'] : '';
$harga_tiket = $edit_mode ? $jadwal_data['harga_tiket'] : '';
$page_title = $edit_mode ? 'Edit' : 'Tambah';
$button_text = $edit_mode ? 'Update' : 'Simpan';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> Jadwal - Admin Panel</title>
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
                    <a href="../index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="../manage_user.php"><i class="fas fa-users me-2"></i> Kelola User</a>
                    <a href="../laporan.php"><i class="fas fa-file-pdf me-2"></i> Laporan Tiket</a>
                    <a href="../film/list.php"><i class="fas fa-film me-2"></i> List Film</a>
                    <a href="../film/manage.php"><i class="fas fa-edit me-2"></i> Manage Film</a>
                    <a href="list.php"><i class="fas fa-calendar me-2"></i> List Jadwal</a>
                    <a href="manage.php"><i class="fas fa-calendar-alt me-2"></i> Manage Jadwal</a>
                    <a href="pesan.php"><i class="fas fa-ticket-alt me-2"></i> Pesan Tiket</a>
                    <a href="../kursi.php"><i class="fas fa-chair me-2"></i> Kelola Kursi</a>
                    <a href="../../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="container-fluid">
                    <h2 class="mb-4"><?php echo $page_title; ?> Jadwal Film</h2>
                    
                    <div class="card">
                        <div class="card-body">
                            <form action="proses_jadwal.php" method="POST">
                                <?php if($edit_mode): ?>
                                <input type="hidden" name="id" value="<?php echo $jadwal_data['id']; ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="film" class="form-label">Film:</label>
                                    <select class="form-select" name="film" id="film" required>
                                        <option value="">Pilih Film</option>
                                        <?php 
                                        if ($result_film && $result_film->num_rows > 0) {
                                            while($film = $result_film->fetch_assoc()): 
                                                $selected = ($film['id'] == $film_id) ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $film['id']; ?>" <?php echo $selected; ?>>
                                                <?php echo $film['judul']; ?>
                                            </option>
                                        <?php 
                                            endwhile;
                                        } else {
                                            echo '<option value="" disabled>Tidak ada film yang tersedia</option>';
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="tanggal" class="form-label">Tanggal:</label>
                                    <input type="date" class="form-control" name="tanggal" id="tanggal" 
                                           value="<?php echo $tanggal; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="jam_mulai" class="form-label">Jam Mulai:</label>
                                    <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" 
                                           value="<?php echo $waktu_mulai; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga Tiket:</label>
                                    <input type="number" class="form-control" name="harga" id="harga" 
                                           value="<?php echo $harga_tiket; ?>" required>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i><?php echo $button_text; ?>
                                    </button>
                                    <a href="list.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>