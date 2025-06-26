<?php
session_start();
require_once '../config/database.php';
// Ambil filter tanggal
$tanggal_mulai = isset($_GET['tanggal_mulai']) ? $_GET['tanggal_mulai'] : '';
$tanggal_selesai = isset($_GET['tanggal_selesai']) ? $_GET['tanggal_selesai'] : '';
$where = '';
if ($tanggal_mulai && $tanggal_selesai) {
    $where = "WHERE p.tanggal_pemesanan BETWEEN '$tanggal_mulai 00:00:00' AND '$tanggal_selesai 23:59:59'";
}
$query = "SELECT p.tanggal_pemesanan, f.judul, SUM(p.jumlah_tiket) as total_tiket, SUM(p.total_harga) as total_pendapatan
          FROM pemesanan p
          JOIN jadwal j ON p.jadwal_id = j.id
          JOIN film f ON j.film_id = f.id
          $where
          GROUP BY f.judul, DATE(p.tanggal_pemesanan)
          ORDER BY p.tanggal_pemesanan DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tiket - Admin Panel</title>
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
                    <h2 class="mb-4">Laporan Tiket</h2>
                    
                    <div class="card">
                        <div class="card-body">
                            <form method="GET" class="mb-4">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai:</label>
                                            <input type="date" class="form-control" name="tanggal_mulai" id="tanggal_mulai" value="<?php echo htmlspecialchars($tanggal_mulai); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai:</label>
                                            <input type="date" class="form-control" name="tanggal_selesai" id="tanggal_selesai" value="<?php echo htmlspecialchars($tanggal_selesai); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary d-block">Filter</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Film</th>
                                            <th>Jumlah Tiket</th>
                                            <th>Total Pendapatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<tr>';
                                                echo '<td>' . $no++ . '</td>';
                                                echo '<td>' . date('d-m-Y', strtotime($row['tanggal_pemesanan'])) . '</td>';
                                                echo '<td>' . htmlspecialchars($row['judul']) . '</td>';
                                                echo '<td>' . $row['total_tiket'] . '</td>';
                                                echo '<td>Rp ' . number_format($row['total_pendapatan'], 0, ',', '.') . '</td>';
                                                echo '</tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <a href="export_laporan.php?tanggal_mulai=<?php echo urlencode($tanggal_mulai); ?>&tanggal_selesai=<?php echo urlencode($tanggal_selesai); ?>" class="btn btn-success">
                                    <i class="fas fa-file-pdf me-2"></i>Export ke PDF
                                </a>
                            </div>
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