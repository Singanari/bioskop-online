<?php
session_start();
require_once '../../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket - Admin Panel</title>
    <!-- Bootstrap CSS -->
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
        .kursi-layout {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        .kursi {
            width: 40px;
            height: 40px;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .kursi input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .kursi input[type="checkbox"]:checked + label {
            background-color: #007bff;
            color: white;
        }
        .kursi input[type="checkbox"]:disabled + label {
            background-color: #dc3545;
            color: white;
            cursor: not-allowed;
        }
        .kursi label {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            cursor: pointer;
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
                    <h2 class="mb-4">Pesan Tiket</h2>
                    
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="mb-3">
                                            <label for="film" class="form-label">Pilih Film:</label>
                                            <select class="form-select" name="film" id="film" required>
                                                <option value="">Pilih Film</option>
                                                <?php
                                                $query = "SELECT id, judul FROM film WHERE status = 'sedang_tayang' ORDER BY judul ASC";
                                                $result = mysqli_query($conn, $query);
                                                while($row = mysqli_fetch_assoc($result)) {
                                                    echo "<option value='".$row['id']."'>".$row['judul']."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="mb-3">
                                            <label for="tanggal" class="form-label">Pilih Tanggal:</label>
                                            <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary d-block w-100">
                                                <i class="fas fa-search me-2"></i>Cari Jadwal
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Jadwal Tersedia</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Jam</th>
                                            <th>Harga</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if(isset($_GET['film']) && isset($_GET['tanggal'])) {
                                            $film_id = $_GET['film'];
                                            $tanggal = $_GET['tanggal'];
                                            
                                            // Query untuk mengambil jadwal
                                            $query_jadwal = "SELECT j.*, f.judul 
                                                           FROM jadwal j 
                                                           JOIN film f ON j.film_id = f.id 
                                                           WHERE j.film_id = ? AND j.tanggal = ? AND f.status = 'sedang_tayang'
                                                           ORDER BY j.waktu_mulai ASC";
                                            $stmt = $conn->prepare($query_jadwal);
                                            $stmt->bind_param("is", $film_id, $tanggal);
                                            $stmt->execute();
                                            $result_jadwal = $stmt->get_result();
                                            
                                            if($result_jadwal->num_rows > 0) {
                                                while($jadwal = $result_jadwal->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>".date('H:i', strtotime($jadwal['waktu_mulai']))."</td>";
                                                    echo "<td>Rp ".number_format($jadwal['harga_tiket'], 0, ',', '.')."</td>";
                                                    echo "<td>
                                                            <button type='button' class='btn btn-primary btn-sm' 
                                                                    onclick='pilihJadwal(".$jadwal['id'].")'>
                                                                <i class='fas fa-ticket-alt me-1'></i>Pilih
                                                            </button>
                                                          </td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='3' class='text-center'>Tidak ada jadwal tersedia</td></tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='3' class='text-center'>Silakan pilih film dan tanggal terlebih dahulu</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Form Pemesanan</h5>
                            <form action="proses_pemesanan.php" method="POST">
                                <input type="hidden" name="jadwal_id" id="jadwal_id">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama Pemesan:</label>
                                            <input type="text" class="form-control" name="nama" id="nama" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="jumlah_tiket" class="form-label">Jumlah Tiket:</label>
                                    <input type="number" class="form-control" name="jumlah_tiket" id="jumlah_tiket" min="1" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Pilih Kursi:</label>
                                    <div class="kursi-layout">
                                        <?php
                                        // Generate kursi layout
                                        $rows = range('A', 'H');
                                        foreach($rows as $row) {
                                            for($i = 1; $i <= 8; $i++) {
                                                $kursi_id = $row . $i;
                                                $status = isset($kursi_status[$kursi_id]) ? $kursi_status[$kursi_id] : 'tersedia';
                                                $disabled = $status == 'terisi' ? 'disabled' : '';
                                                $checked = isset($_POST['kursi']) && in_array($kursi_id, $_POST['kursi']) ? 'checked' : '';
                                                echo "<div class='form-check kursi'>
                                                    <input type='checkbox' class='form-check-input' name='kursi[]' 
                                                           value='$kursi_id' id='kursi_$kursi_id' $disabled $checked>
                                                    <label class='form-check-label' for='kursi_$kursi_id'>$kursi_id</label>
                                                </div>";
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-ticket-alt me-2"></i>Pesan Tiket
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 