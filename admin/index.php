<?php
session_start();
require_once '../config/database.php';

$sql_film = "SELECT COUNT(*) as total_film FROM film";
$result_film = $conn->query($sql_film);
$total_film = $result_film->fetch_assoc()['total_film'];

$sql_user = "SELECT COUNT(*) as total_user FROM users WHERE role = 'user'";
$result_user = $conn->query($sql_user);
$total_user = $result_user->fetch_assoc()['total_user'];

$sql_tiket = "SELECT COALESCE(SUM(jumlah_tiket), 0) as total_tiket FROM pemesanan";
$result_tiket = $conn->query($sql_tiket);
$total_tiket = $result_tiket->fetch_assoc()['total_tiket'];

$sql_pendapatan = "SELECT COALESCE(SUM(total_harga), 0) as total_pendapatan FROM pemesanan WHERE status_pembayaran = 'sudah_bayar'";
$result_pendapatan = $conn->query($sql_pendapatan);
$total_pendapatan = $result_pendapatan->fetch_assoc()['total_pendapatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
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
                    <h2 class="mb-4">Dashboard</h2>
                    
                    <!-- Cards -->
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Film</h5>
                                    <p class="card-text display-6"><?php echo $total_film; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Pengguna</h5>
                                    <p class="card-text display-6"><?php echo $total_user; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Tiket</h5>
                                    <p class="card-text display-6"><?php echo $total_tiket; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Pendapatan</h5>
                                    <p class="card-text display-6">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Aktivitas</th>
                                            <th>Pengguna</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="3" class="text-center">Belum ada aktivitas</td>
                                        </tr>
                                    </tbody>
                                </table>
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